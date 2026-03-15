# SWI-Prolog Integration Setup Guide

This guide explains how to set up and use the Prolog-based internal symptom checker for the First Aid Advisory System.

## Overview

The system integrates SWI-Prolog as a rule-based medical expert system that provides:
- Symptom-based diagnosis
- First aid advice based on diagnosis
- Emergency detection (chest pain, severe bleeding, unconscious)

## Architecture

```
Flutter (questionnaire) → Laravel API → SWI-Prolog → Laravel → Flutter (diagnosis + first aid)
```

## Prerequisites

1. **SWI-Prolog** must be installed on your system
2. **Laravel** application (already set up)
3. **PHP** with `exec()` function enabled

## Installation Steps

### 1. Install SWI-Prolog

#### Windows

1. Download SWI-Prolog from: https://www.swi-prolog.org/download/stable
2. Run the installer
3. During installation, select "Add SWI-Prolog to PATH"
4. Verify installation:
   ```powershell
   swipl --version
   ```

#### Linux (Ubuntu/Debian)

```bash
sudo apt-get update
sudo apt-get install swi-prolog
```

Verify installation:
```bash
swipl --version
```

#### macOS

```bash
brew install swi-prolog
```

Verify installation:
```bash
swipl --version
```

### 2. Configure Laravel

#### Option A: Automatic Detection (Recommended)

The system will automatically detect SWI-Prolog if it's in your system PATH. No configuration needed!

#### Option B: Manual Configuration

If SWI-Prolog is installed in a custom location, add to your `.env` file:

```env
SWIPL_PATH=C:\Program Files\swipl\bin\swipl.exe
```

Or on Linux/Mac:
```env
SWIPL_PATH=/usr/local/bin/swipl
```

### 3. Verify Installation

Test the Prolog integration using the health check endpoint:

```bash
curl http://localhost/api/internal-first-aid/health
```

Expected response:
```json
{
  "success": true,
  "prolog_available": true,
  "prolog_file_exists": true,
  "swipl_path": "/usr/bin/swipl",
  "prolog_file_path": "/path/to/project/internal_first_aid.pl"
}
```

## API Usage

### Endpoint: POST `/api/internal-first-aid`

Get diagnosis and first aid advice based on symptoms.

#### Request

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Body:**
```json
{
  "symptoms": [
    "fever",
    "headache",
    "body_aches",
    "cough",
    "fatigue"
  ]
}
```

#### Response

**Success (200):**
```json
{
  "success": true,
  "data": {
    "disease": "flu",
    "first_aid": [
      "rest",
      "drink fluids",
      "take paracetamol",
      "stay warm",
      "get plenty of sleep"
    ],
    "emergency": false,
    "symptoms": [
      "fever",
      "headache",
      "body_aches",
      "cough",
      "fatigue"
    ]
  }
}
```

**Emergency Case (200):**
```json
{
  "success": true,
  "data": {
    "disease": "heart attack",
    "first_aid": [
      "call emergency immediately",
      "stay calm",
      "sit or lie down",
      "take aspirin if available",
      "do not drive yourself"
    ],
    "emergency": true,
    "symptoms": [
      "chest_pain",
      "shortness_of_breath",
      "rapid_heartbeat"
    ]
  }
}
```

**No Diagnosis (200):**
```json
{
  "success": true,
  "data": {
    "disease": "unknown",
    "first_aid": [
      "seek medical attention",
      "monitor symptoms"
    ],
    "emergency": false,
    "symptoms": ["symptom1", "symptom2"]
  }
}
```

**Error (422 - Validation):**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "symptoms": ["The symptoms field is required."]
  }
}
```

**Error (503 - Prolog Not Available):**
```json
{
  "success": false,
  "message": "Prolog expert system is not available. Please ensure SWI-Prolog is installed and configured.",
  "error": "SWI-Prolog executable not found"
}
```

## Available Symptoms

The system recognizes the following symptoms (use lowercase with underscores):

- `fever`
- `headache`
- `cough`
- `sore_throat`
- `runny_nose`
- `body_aches`
- `nausea`
- `vomiting`
- `diarrhea`
- `fatigue`
- `dizziness`
- `shortness_of_breath`
- `chest_pain` ⚠️ (Emergency indicator)
- `rapid_heartbeat`
- `severe_bleeding` ⚠️ (Emergency indicator)
- `unconscious` ⚠️ (Emergency indicator)
- `burn_pain`
- `redness`
- `swelling`
- `bruising`
- `joint_pain`
- `stiff_neck`
- `abdominal_pain`
- `difficulty_swallowing`
- `rashes`
- `itching`
- `chills`
- `sweating`
- `confusion`
- `seizure`
- `back_pain`
- `eye_pain`
- `ear_pain`
- `nosebleed`
- `toothache`

## Supported Diseases/Conditions

The system can diagnose:

1. **flu** - Requires: fever, headache, body_aches, fatigue, cough
2. **common_cold** - Requires: runny_nose, cough, sore_throat
3. **migraine** - Requires: headache, nausea, dizziness
4. **bronchitis** - Requires: cough, shortness_of_breath, fatigue
5. **pneumonia** - Requires: fever, cough, shortness_of_breath
6. **heart_attack** ⚠️ - Requires: chest_pain, shortness_of_breath (EMERGENCY)
7. **anaphylaxis** ⚠️ - Requires: difficulty_swallowing, shortness_of_breath (EMERGENCY)
8. **heat_stroke** ⚠️ - Requires: fever, confusion, unconscious (EMERGENCY)
9. **food_poisoning** - Requires: nausea, vomiting, diarrhea
10. **burn** - Requires: burn_pain, redness, swelling
11. **sprain** - Requires: joint_pain, swelling, bruising
12. **fracture** - Requires: severe_pain, swelling, deformity
13. **concussion** - Requires: headache, dizziness, confusion
14. **severe_allergic_reaction** - Requires: rashes, itching, swelling
15. **appendicitis** - Requires: abdominal_pain, nausea, fever
16. **hypertension_crisis** ⚠️ - Requires: severe_headache, chest_pain (EMERGENCY)
17. **severe_wound** ⚠️ - Requires: severe_bleeding (EMERGENCY)

## Emergency Detection

The system automatically detects emergencies when these symptoms are present:
- `chest_pain` + `shortness_of_breath`
- `severe_bleeding`
- `unconscious`
- `difficulty_swallowing` + `shortness_of_breath`
- `confusion` + `fever` + `unconscious`

When `emergency: true` is returned, **Flutter should display an alert dialog**:
```
"⚠️ EMERGENCY DETECTED
Seek immediate medical attention"
```

## Flutter Integration Example

### Questionnaire UI Structure

```dart
// Example: Dynamic symptom questionnaire
class SymptomCheckerScreen extends StatefulWidget {
  @override
  _SymptomCheckerScreenState createState() => _SymptomCheckerScreenState();
}

class _SymptomCheckerScreenState extends State<SymptomCheckerScreen> {
  List<String> selectedSymptoms = [];
  
  final List<String> availableSymptoms = [
    'fever',
    'headache',
    'cough',
    'sore_throat',
    'body_aches',
    'nausea',
    // ... more symptoms
  ];
  
  Future<void> submitSymptoms() async {
    final response = await http.post(
      Uri.parse('http://your-api-url/api/internal-first-aid'),
      headers: {'Content-Type': 'application/json'},
      body: jsonEncode({'symptoms': selectedSymptoms}),
    );
    
    final data = jsonDecode(response.body);
    
    if (data['success']) {
      final result = data['data'];
      
      // Check for emergency
      if (result['emergency'] == true) {
        showEmergencyDialog(result);
      } else {
        showDiagnosisResult(result);
      }
    }
  }
  
  void showEmergencyDialog(Map<String, dynamic> result) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('⚠️ EMERGENCY DETECTED'),
        content: Text('Seek immediate medical attention'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text('OK'),
          ),
        ],
      ),
    );
  }
}
```

## Troubleshooting

### Issue: "SWI-Prolog executable not found"

**Solution:**
1. Verify SWI-Prolog is installed: `swipl --version`
2. Check if it's in PATH: `which swipl` (Linux/Mac) or `where swipl` (Windows)
3. If not in PATH, set `SWIPL_PATH` in `.env`

### Issue: "Prolog execution failed"

**Solution:**
1. Check file permissions on `internal_first_aid.pl`
2. Verify the file exists in project root
3. Check Laravel logs: `storage/logs/laravel.log`
4. Test Prolog file manually:
   ```bash
   swipl -q -g "consult('internal_first_aid.pl'), write_result([fever, headache, cough])." -t halt.
   ```

### Issue: "No diagnosis returned"

**Solution:**
1. Ensure at least 3 matching symptoms are provided
2. Check symptom names match exactly (lowercase, underscores)
3. Review available symptoms list above

### Issue: PHP exec() disabled

**Solution:**
1. Enable `exec()` in `php.ini`:
   ```ini
   disable_functions = ; remove exec from this list
   ```
2. Restart PHP-FPM/web server

## File Structure

```
firstaid/
├── internal_first_aid.pl          # Prolog knowledge base
├── app/
│   ├── Services/
│   │   └── PrologFirstAidService.php
│   └── Http/
│       └── Controllers/
│           └── FirstAidController.php
├── routes/
│   └── api.php                    # API routes
└── config/
    └── services.php               # Prolog configuration
```

## Testing

### Test with cURL

```bash
# Health check
curl http://localhost/api/internal-first-aid/health

# Test diagnosis
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{"symptoms": ["fever", "headache", "body_aches", "cough", "fatigue"]}'

# Test emergency
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{"symptoms": ["chest_pain", "shortness_of_breath", "rapid_heartbeat"]}'
```

### Test Prolog Directly

```bash
swipl -q -g "consult('internal_first_aid.pl'), get_diagnosis_and_advice([fever, headache, cough], D, A, E), write('Disease='), write(D), nl, write('Emergency='), write(E), nl." -t halt.
```

## Security Considerations

1. **Input Validation**: All symptoms are validated and normalized
2. **Error Handling**: Graceful fallbacks for unknown conditions
3. **Logging**: All Prolog executions are logged for debugging
4. **No Code Injection**: Symptoms are properly escaped before Prolog execution

## Performance Notes

- Prolog queries typically execute in < 100ms
- Consider caching common symptom combinations if needed
- The system is stateless and can handle concurrent requests

## Extending the Knowledge Base

To add new diseases or symptoms:

1. Edit `internal_first_aid.pl`
2. Add symptom definitions: `symptom(new_symptom).`
3. Add disease definitions: `disease(new_disease).`
4. Add relationships: `has_symptom(new_disease, symptom1).`
5. Add advice rules: `advice(_, new_disease, advice_text).`
6. Test with health check endpoint

## Support

For issues or questions:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Test Prolog directly using commands above
3. Verify SWI-Prolog installation and PATH configuration
