<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Exception;

class PrologFirstAidService
{
    /**
     * Path to the Prolog knowledge base file
     */
    private string $prologFilePath;

    /**
     * Path to SWI-Prolog executable
     */
    private string $swiplPath;

    public function __construct()
    {
        // Get the base path of the Laravel application
        $basePath = base_path();
        
        // Set the Prolog file path (in project root)
        $this->prologFilePath = $basePath . DIRECTORY_SEPARATOR . 'internal_first_aid.pl';
        
        // Try to detect SWI-Prolog executable path
        // Common locations: swipl (Linux/Mac), swipl.exe (Windows)
        $this->swiplPath = $this->detectSwiplPath();
    }

    /**
     * Detect SWI-Prolog executable path
     *
     * @return string
     */
    private function detectSwiplPath(): string
    {
        // Check if custom path is set in config
        $customPath = config('services.prolog.executable_path');
        if ($customPath && file_exists($customPath)) {
            return $customPath;
        }

        // Try common executable names
        $executables = ['swipl', 'swipl.exe'];
        
        // On Windows, try common installation paths first (most reliable)
        if (PHP_OS_FAMILY === 'Windows') {
            $commonPaths = [
                'C:\\Program Files\\swipl\\bin\\swipl.exe',
                'C:\\Program Files (x86)\\swipl\\bin\\swipl.exe',
            ];
            
            // Try environment variables
            $programFiles = getenv('ProgramFiles');
            if ($programFiles) {
                $commonPaths[] = $programFiles . '\\swipl\\bin\\swipl.exe';
            }
            $programFilesX86 = getenv('ProgramFiles(x86)');
            if ($programFilesX86) {
                $commonPaths[] = $programFilesX86 . '\\swipl\\bin\\swipl.exe';
            }
            
            foreach ($commonPaths as $commonPath) {
                if (file_exists($commonPath) && is_file($commonPath)) {
                    return $commonPath;
                }
            }
            
            // Try where command
            foreach ($executables as $executable) {
                $output = [];
                $returnVar = 0;
                exec("where {$executable} 2>&1", $output, $returnVar);
                if ($returnVar === 0 && !empty($output)) {
                    $path = trim($output[0]);
                    // If where returns a directory, append the executable name
                    if (is_dir($path)) {
                        $path = rtrim($path, '\\/') . '\\' . $executable;
                    }
                    // Verify it's actually a file
                    if (file_exists($path) && is_file($path)) {
                        return $path;
                    }
                }
            }
        } else {
            // Linux/Mac: use which command
            foreach ($executables as $executable) {
                $output = [];
                $returnVar = 0;
                exec("which {$executable} 2>&1", $output, $returnVar);
                if ($returnVar === 0 && !empty($output)) {
                    $path = trim($output[0]);
                    if (file_exists($path) && is_file($path)) {
                        return $path;
                    }
                }
            }
        }

        // Default fallback
        return 'swipl';
    }

    /**
     * Get diagnosis and first aid advice based on symptoms
     *
     * @param array $symptoms Array of symptom strings
     * @return array
     * @throws Exception
     */
    public function getDiagnosisAndAdvice(array $symptoms): array
    {
        // Validate symptoms
        $validatedSymptoms = $this->validateSymptoms($symptoms);
        
        if (empty($validatedSymptoms)) {
            throw new Exception('No valid symptoms provided');
        }

        // Check if Prolog file exists
        if (!file_exists($this->prologFilePath)) {
            throw new Exception("Prolog knowledge base file not found at: {$this->prologFilePath}");
        }

        // Build Prolog query
        $prologQuery = $this->buildPrologQuery($validatedSymptoms);

        // Execute Prolog query
        $result = $this->executePrologQuery($prologQuery);

        // Parse and return result
        return $this->parsePrologResult($result, $validatedSymptoms);
    }

    /**
     * Validate and normalize symptoms
     *
     * @param array $symptoms
     * @return array
     */
    private function validateSymptoms(array $symptoms): array
    {
        // Remove empty values and normalize
        $validated = array_filter(
            array_map('trim', $symptoms),
            fn($symptom) => !empty($symptom)
        );

        // Convert to lowercase and replace spaces with underscores
        return array_map(
            fn($symptom) => strtolower(str_replace(' ', '_', $symptom)),
            $validated
        );
    }

    /**
     * Build Prolog query from symptoms
     *
     * @param array $symptoms
     * @return string
     */
    private function buildPrologQuery(array $symptoms): string
    {
        // Format symptoms as Prolog list
        $symptomsList = '[' . implode(',', $symptoms) . ']';
        
        // Build the query using write_result helper for better output parsing
        $query = "write_result({$symptomsList}).";
        
        return $query;
    }

    /**
     * Execute Prolog query via shell
     *
     * @param string $query
     * @return string
     * @throws Exception
     */
    private function executePrologQuery(string $query): string
    {
        // Escape the Prolog file path for use in Prolog
        // Convert Windows backslashes to forward slashes
        $prologFileEscaped = str_replace('\\', '/', $this->prologFilePath);
        // Escape single quotes in the path by doubling them (Prolog style)
        $prologFileEscaped = str_replace("'", "''", $prologFileEscaped);
        
        // Build the goal: consult the knowledge base file, then execute the query
        // Use single quotes for the file path (Prolog atom syntax)
        $goal = sprintf(
            "consult('%s'), %s",
            $prologFileEscaped,
            $query
        );
        
        // Build the command
        // -q: quiet mode (suppress banner)
        // -g: goal to execute (load file and run query)
        // -t: halt after goal
        $command = sprintf(
            '%s -q -g "%s" -t halt. 2>&1',
            escapeshellarg($this->swiplPath),
            $goal
        );

        Log::info('Executing Prolog query', [
            'command' => $command,
            'query' => $query,
            'goal' => $goal,
        ]);

        // Execute command
        $output = [];
        $returnVar = 0;
        exec($command, $output, $returnVar);

        $result = implode("\n", $output);

        // Check for errors
        if ($returnVar !== 0) {
            Log::error('Prolog execution failed', [
                'return_code' => $returnVar,
                'output' => $result,
                'command' => $command,
            ]);
            
            throw new Exception("Prolog execution failed: {$result}");
        }
        
        // Also check output for Prolog errors
        if (stripos($result, 'error') !== false || 
            stripos($result, 'undefined procedure') !== false ||
            stripos($result, 'existence_error') !== false ||
            stripos($result, 'Syntax error') !== false) {
            Log::error('Prolog query error detected', [
                'output' => $result,
            ]);
            
            throw new Exception("Prolog query error: {$result}");
        }

        return $result;
    }

    /**
     * Parse Prolog result into structured array
     *
     * @param string $result
     * @param array $symptoms
     * @return array
     */
    private function parsePrologResult(string $result, array $symptoms): array
    {
        // Try to extract the result from Prolog output
        // Output format from write_result:
        // Disease=value
        // IsEmergency=true/false
        // FirstAidList=[item1,item2,item3]
        
        $disease = 'unknown';
        $firstAid = [];
        $emergency = false;

        // Extract disease (format: Disease=flu)
        if (preg_match('/Disease\s*=\s*(\w+)/', $result, $matches)) {
            $disease = $matches[1];
        }

        // Extract emergency flag (format: IsEmergency=true)
        if (preg_match('/IsEmergency\s*=\s*(true|false)/', $result, $matches)) {
            $emergency = $matches[1] === 'true';
        }

        // Extract first aid list (format: FirstAidList=[item1,item2,item3])
        if (preg_match('/FirstAidList\s*=\s*\[(.*?)\]/s', $result, $matches)) {
            $firstAidString = $matches[1];
            if (!empty(trim($firstAidString))) {
                // Split by comma and clean up
                $firstAidItems = array_map('trim', explode(',', $firstAidString));
                $firstAid = array_filter($firstAidItems, fn($item) => !empty($item));
            }
        }

        // If parsing failed, try alternative method
        if (empty($firstAid) && $disease === 'unknown') {
            return $this->parsePrologResultAlternative($result, $symptoms);
        }

        // Convert first aid items to readable format
        $firstAid = array_map(
            fn($item) => str_replace('_', ' ', trim($item)),
            $firstAid
        );

        return [
            'disease' => str_replace('_', ' ', $disease),
            'first_aid' => array_values($firstAid),
            'emergency' => $emergency,
            'symptoms' => $symptoms,
        ];
    }

    /**
     * Alternative parsing method if main parsing fails
     *
     * @param string $result
     * @param array $symptoms
     * @return array
     */
    private function parsePrologResultAlternative(string $result, array $symptoms): array
    {
        // Fallback: try to execute separate queries
        try {
            // Query for disease
            $diseaseQuery = sprintf(
                'diagnose([%s], Disease).',
                implode(',', $symptoms)
            );
            
            $diseaseResult = $this->executePrologQuery($diseaseQuery);
            
            if (preg_match('/Disease\s*=\s*(\w+)/', $diseaseResult, $matches)) {
                $disease = $matches[1];
            } else {
                $disease = 'unknown';
            }

            // Query for emergency
            $emergencyQuery = sprintf(
                'is_emergency([%s]).',
                implode(',', $symptoms)
            );
            
            $emergencyResult = $this->executePrologQuery($emergencyQuery);
            $emergency = strpos($emergencyResult, 'true') !== false;

            // Query for first aid if disease is known
            $firstAid = [];
            if ($disease !== 'unknown') {
                $adviceQuery = sprintf(
                    'advice([%s], %s, Advice).',
                    implode(',', $symptoms),
                    $disease
                );
                
                $adviceResult = $this->executePrologQuery($adviceQuery);
                
                // Extract all advice items
                preg_match_all('/Advice\s*=\s*(\w+)/', $adviceResult, $matches);
                if (!empty($matches[1])) {
                    $firstAid = array_unique($matches[1]);
                }
            }

            if (empty($firstAid)) {
                $firstAid = ['seek medical attention', 'monitor symptoms'];
            }

            return [
                'disease' => str_replace('_', ' ', $disease),
                'first_aid' => array_map(fn($item) => str_replace('_', ' ', $item), $firstAid),
                'emergency' => $emergency,
                'symptoms' => $symptoms,
            ];
        } catch (Exception $e) {
            Log::warning('Alternative parsing failed', [
                'error' => $e->getMessage(),
            ]);

            // Return safe default
            return [
                'disease' => 'unknown',
                'first_aid' => ['seek medical attention', 'monitor symptoms', 'rest'],
                'emergency' => false,
                'symptoms' => $symptoms,
            ];
        }
    }

    /**
     * Check if SWI-Prolog is available
     *
     * @return bool
     */
    public function isPrologAvailable(): bool
    {
        try {
            // First check if the path exists and is a file
            if (!file_exists($this->swiplPath) || !is_file($this->swiplPath)) {
                // If it's a directory, try appending swipl.exe (Windows) or swipl (Linux/Mac)
                if (is_dir($this->swiplPath)) {
                    $executable = PHP_OS_FAMILY === 'Windows' ? 'swipl.exe' : 'swipl';
                    $potentialPath = rtrim($this->swiplPath, '\\/') . DIRECTORY_SEPARATOR . $executable;
                    if (file_exists($potentialPath) && is_file($potentialPath)) {
                        $this->swiplPath = $potentialPath;
                    } else {
                        return false;
                    }
                } else {
                    return false;
                }
            }
            
            // Try to execute swipl --version
            $output = [];
            $returnVar = 0;
            exec(escapeshellarg($this->swiplPath) . ' --version 2>&1', $output, $returnVar);
            return $returnVar === 0;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Get the Prolog file path
     *
     * @return string
     */
    public function getPrologFilePath(): string
    {
        return $this->prologFilePath;
    }

    /**
     * Get the SWI-Prolog executable path
     *
     * @return string
     */
    public function getSwiplPath(): string
    {
        return $this->swiplPath;
    }
}
