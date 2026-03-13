# Internal First Aid API - Request/Response Examples

## Base URL

```
http://localhost/api/internal-first-aid
```

## Health Check Endpoint

### GET `/api/internal-first-aid/health`

**Request:**
```bash
curl http://localhost/api/internal-first-aid/health
```

**Response (200 OK):**
```json
{
  "success": true,
  "prolog_available": true,
  "prolog_file_exists": true,
  "swipl_path": "/usr/bin/swipl",
  "prolog_file_path": "/var/www/firstaid/internal_first_aid.pl"
}
```

**Response (503 Service Unavailable - Prolog not found):**
```json
{
  "success": true,
  "prolog_available": false,
  "prolog_file_exists": true,
  "swipl_path": "swipl",
  "prolog_file_path": "/var/www/firstaid/internal_first_aid.pl"
}
```

---

## Diagnosis Endpoint

### POST `/api/internal-first-aid`

### Example 1: Flu Diagnosis

**Request:**
```bash
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "symptoms": [
      "fever",
      "headache",
      "body_aches",
      "cough",
      "fatigue",
      "chills"
    ]
  }'
```

**Response (200 OK):**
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
      "fatigue",
      "chills"
    ]
  }
}
```

---

### Example 2: Heart Attack (Emergency)

**Request:**
```bash
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{
    "symptoms": [
      "chest_pain",
      "shortness_of_breath",
      "rapid_heartbeat",
      "dizziness",
      "nausea"
    ]
  }'
```

**Response (200 OK):**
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
      "rapid_heartbeat",
      "dizziness",
      "nausea"
    ]
  }
}
```

**⚠️ Flutter Action Required:**
When `emergency: true`, show an alert dialog:
```
Title: "⚠️ EMERGENCY DETECTED"
Message: "Seek immediate medical attention"
```

---

### Example 3: Severe Bleeding (Emergency)

**Request:**
```bash
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{
    "symptoms": [
      "severe_bleeding",
      "pain"
    ]
  }'
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "disease": "severe wound",
    "first_aid": [
      "call emergency immediately",
      "apply direct pressure",
      "elevate injured area",
      "do not remove embedded objects",
      "keep person calm",
      "cover with clean dressing"
    ],
    "emergency": true,
    "symptoms": [
      "severe_bleeding",
      "pain"
    ]
  }
}
```

---

### Example 4: Migraine

**Request:**
```bash
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{
    "symptoms": [
      "headache",
      "nausea",
      "dizziness"
    ]
  }'
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "disease": "migraine",
    "first_aid": [
      "rest in dark quiet room",
      "apply cold compress",
      "take pain reliever",
      "stay hydrated",
      "avoid triggers"
    ],
    "emergency": false,
    "symptoms": [
      "headache",
      "nausea",
      "dizziness"
    ]
  }
}
```

---

### Example 5: Unknown Condition

**Request:**
```bash
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{
    "symptoms": [
      "toothache",
      "ear_pain"
    ]
  }'
```

**Response (200 OK):**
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
    "symptoms": [
      "toothache",
      "ear_pain"
    ]
  }
}
```

---

### Example 6: Food Poisoning

**Request:**
```bash
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{
    "symptoms": [
      "nausea",
      "vomiting",
      "diarrhea",
      "abdominal_pain",
      "fever"
    ]
  }'
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "disease": "food poisoning",
    "first_aid": [
      "rest",
      "stay hydrated",
      "avoid solid foods initially",
      "eat bland foods when ready",
      "seek medical help if severe"
    ],
    "emergency": false,
    "symptoms": [
      "nausea",
      "vomiting",
      "diarrhea",
      "abdominal_pain",
      "fever"
    ]
  }
}
```

---

### Example 7: Burn

**Request:**
```bash
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{
    "symptoms": [
      "burn_pain",
      "redness",
      "swelling"
    ]
  }'
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "disease": "burn",
    "first_aid": [
      "cool burn with cool water",
      "cover with sterile dressing",
      "do not apply ice",
      "do not pop blisters",
      "take pain reliever",
      "seek medical help for severe burns"
    ],
    "emergency": false,
    "symptoms": [
      "burn_pain",
      "redness",
      "swelling"
    ]
  }
}
```

---

## Error Responses

### 422 Validation Error

**Request:**
```bash
curl -X POST http://localhost/api/internal-first-aid \
  -H "Content-Type: application/json" \
  -d '{}'
```

**Response (422 Unprocessable Entity):**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "symptoms": [
      "The symptoms field is required."
    ]
  }
}
```

---

### 503 Service Unavailable (Prolog Not Available)

**Response (503 Service Unavailable):**
```json
{
  "success": false,
  "message": "Prolog expert system is not available. Please ensure SWI-Prolog is installed and configured.",
  "error": "SWI-Prolog executable not found"
}
```

---

### 500 Internal Server Error

**Response (500 Internal Server Error):**
```json
{
  "success": false,
  "message": "An error occurred while processing your request.",
  "error": "Prolog execution failed: ..."
}
```

*(Error details only shown if `APP_DEBUG=true` in `.env`)*

---

## Flutter Integration Example

```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class FirstAidService {
  final String baseUrl = 'http://your-api-url/api';
  
  Future<Map<String, dynamic>> getInternalAdvice(List<String> symptoms) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/internal-first-aid'),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'symptoms': symptoms,
        }),
      );
      
      final data = jsonDecode(response.body);
      
      if (response.statusCode == 200 && data['success'] == true) {
        return data['data'];
      } else {
        throw Exception(data['message'] ?? 'Failed to get advice');
      }
    } catch (e) {
      throw Exception('Network error: $e');
    }
  }
  
  void showEmergencyDialog(BuildContext context, Map<String, dynamic> result) {
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (context) => AlertDialog(
        title: Row(
          children: [
            Icon(Icons.warning, color: Colors.red, size: 32),
            SizedBox(width: 8),
            Text('EMERGENCY DETECTED'),
          ],
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Seek immediate medical attention',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            SizedBox(height: 16),
            Text('Diagnosis: ${result['disease']}'),
            SizedBox(height: 8),
            Text('First Aid Steps:'),
            ...result['first_aid'].map<Widget>((step) => 
              Padding(
                padding: EdgeInsets.only(left: 16, top: 4),
                child: Text('• $step'),
              )
            ).toList(),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () {
              // Call emergency services
              launch('tel:911');
            },
            child: Text('CALL 911'),
          ),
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

---

## Symptom Format Guidelines

- Use **lowercase** letters
- Replace spaces with **underscores** (`_`)
- Examples:
  - ✅ `"chest_pain"` (correct)
  - ❌ `"Chest Pain"` (wrong)
  - ❌ `"chest pain"` (wrong)
  - ✅ `"shortness_of_breath"` (correct)
  - ❌ `"shortness of breath"` (wrong)

The system automatically normalizes symptoms, but using the correct format ensures better matching.

---

## Testing Checklist

- [ ] Health check endpoint returns `prolog_available: true`
- [ ] Flu symptoms return flu diagnosis
- [ ] Emergency symptoms return `emergency: true`
- [ ] Unknown symptoms return `disease: "unknown"`
- [ ] Validation errors return 422 status
- [ ] Prolog unavailable returns 503 status
- [ ] Flutter shows emergency dialog when `emergency: true`
