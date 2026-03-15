# Mobile API Documentation - Health Accident Reporting

## Overview

This guide provides comprehensive documentation for mobile app developers to integrate with the First Aid and Health Accident Reporting System API. The API allows mobile applications to submit accident reports, receive first aid guidance, and track emergency responses.

## Base URL

```
Production: https://your-domain.com/api
Development: http://localhost:8000/api
```

## Authentication

The API uses Laravel Sanctum for authentication. You need to obtain an authentication token before making requests.

### Registration Endpoint

**Endpoint:** `POST /api/register`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "user@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "Registration successful.",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "user@example.com",
      "roles": ["reporter"],
      "permissions": ["view_dashboard", "view_own_accident_reports", "create_accident_reports", "view_notifications"]
    },
    "token": "1|abcdef1234567890...",
    "token_type": "Bearer"
  }
}
```

**Error Response (422):**
```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "name": ["The name field is required."],
    "email": ["The email has already been taken."],
    "password": ["The password confirmation does not match."]
  }
}
```

**Note:** New users are automatically assigned the "reporter" role and receive a bearer token upon successful registration, so they can immediately start using the API.

### Example: Registration with cURL

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Login Endpoint

**Endpoint:** `POST /api/login`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "password"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Login successful.",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "user@example.com",
      "roles": ["reporter"],
      "permissions": ["report accidents"]
    },
    "token": "1|abcdef1234567890...",
    "token_type": "Bearer"
  }
}
```

**Error Response (401):**
```json
{
  "success": false,
  "message": "Invalid credentials."
}
```

**Error Response (422):**
```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password field is required."]
  }
}
```

### Using the Token

After successful login, include the token in the `Authorization` header for all protected API requests:

**Header Format:**
```
Authorization: Bearer {your-token-here}
```

### Logout Endpoint

**Endpoint:** `POST /api/logout`

**Request Headers:**
```
Authorization: Bearer {your-token-here}
Accept: application/json
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Logged out successfully."
}
```

### Get Authenticated User

**Endpoint:** `GET /api/user`

**Request Headers:**
```
Authorization: Bearer {your-token-here}
Accept: application/json
```

**Success Response (200):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "user@example.com",
      "roles": ["reporter"],
      "permissions": ["report accidents"]
    }
  }
}
```

### Example: Login with cURL

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password"
  }'
```



---

## Get First Aid Guidance

### Endpoint

```
POST /api/first-aid/guidance
```

### Authentication Required

✅ Yes - Requires `auth:sanctum` middleware

### Request Headers

```
Content-Type: multipart/form-data
Authorization: Bearer {your-token-here}
Accept: application/json
```

### Request Parameters

| Parameter | Type | Required | Description | Example |
|-----------|------|----------|-------------|---------|
| `accident_type` | string | ✅ Yes | Type of accident | `"road_accident"`, `"burns"`, `"bleeding"`, `"electric_shock"`, `"fracture"`, `"drowning"` |
| `photo` | file | ❌ No | Photo of the accident (JPEG, PNG, WebP) | Max 10MB |
| `symptoms` | array | ❌ No | Array of symptoms (optional) | `["bleeding", "pain", "dizziness"]` |

### Success Response (200)

**With Photo (AI Analysis):**
```json
{
  "success": true,
  "message": "First aid guidance retrieved successfully.",
  "data": {
    "first_aid_guidance": {
      "severity": "high",
      "first_aid_steps": [
        {
          "step_number": 1,
          "title": "Ensure Scene Safety",
          "description": "Make sure the area is safe before approaching.",
          "important_notes": "Do not put yourself in danger"
        },
        {
          "step_number": 2,
          "title": "Call Emergency Services",
          "description": "Immediately call emergency services (911 or local emergency number).",
          "important_notes": "Provide clear location and situation details"
        }
      ],
      "notes": "This is a high-severity incident requiring immediate medical attention.",
      "recommendation": "Seek professional medical help immediately. Do not delay."
    },
    "image_path": "http://your-domain.com/storage/accidents/uuid-photo.jpg"
  }
}
```

**Without Photo (Basic Guidance):**
```json
{
  "success": true,
  "message": "First aid guidance retrieved successfully.",
  "data": {
    "first_aid_guidance": {
      "severity": "high",
      "first_aid_steps": [
        {
          "step_number": 1,
          "title": "Ensure Scene Safety",
          "description": "Make sure the area is safe before approaching. Turn off vehicle engines, turn on hazard lights, and set up warning triangles if available.",
          "important_notes": "Do not put yourself in danger"
        },
        {
          "step_number": 2,
          "title": "Call Emergency Services",
          "description": "Immediately call emergency services (911 or local emergency number). Provide clear location and situation details.",
          "important_notes": "Stay on the line until help arrives"
        }
      ],
      "notes": "Do not remove anyone from a vehicle unless there is immediate danger (fire, explosion, etc.).",
      "recommendation": "Seek professional medical help immediately. Do not delay."
    },
    "image_path": null
  }
}
```

### Error Responses

**422 Validation Error:**
```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "accident_type": ["The accident type field is required."],
    "photo": ["The photo may not be greater than 10MB."]
  }
}
```

**422 Image Validation Error:**
```json
{
  "success": false,
  "message": "The uploaded image does not appear to be an accident or medical situation. Please upload an image showing an injury, wound, or medical condition."
}
```

### Example: Get First Aid Guidance with cURL

```bash
curl -X POST http://localhost:8000/api/first-aid/guidance \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json" \
  -F "accident_type=road_accident" \
  -F "photo=@/path/to/image.jpg" \
  -F "symptoms[]=bleeding" \
  -F "symptoms[]=pain"
```

### Example: Get First Aid Guidance without Photo

```bash
curl -X POST http://localhost:8000/api/first-aid/guidance \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json" \
  -F "accident_type=burns"
```

**Note:** When a photo is provided, the API uses AI (Google Gemini) to analyze the image and provide personalized first aid guidance. Without a photo, basic first aid guidance based on the accident type is returned.

---

## Report Health Accident

### Endpoint

```
POST /api/accidents
```

### Authentication Required

✅ Yes - Requires `auth:sanctum` middleware

### Request Headers

```
Content-Type: multipart/form-data
Authorization: Bearer {your-token-here}
Accept: application/json
```

### Request Parameters

| Parameter | Type | Required | Description | Example |
|-----------|------|----------|-------------|---------|
| `accident_type` | string | ✅ Yes | Type of accident | `"road_accident"`, `"burns"`, `"bleeding"`, `"electric_shock"`, `"fracture"`, `"drowning"` |
| `description` | string | ✅ Yes | Detailed description of the accident | `"Car accident on Highway 1. Multiple vehicles involved."` |
| `severity_level` | string | ✅ Yes | Severity of the accident | `"low"`, `"medium"`, `"high"`, `"critical"` |
| `accident_date_time` | datetime | ✅ Yes | Date and time of the accident | `"2024-03-15 14:30:00"` or `"2024-03-15T14:30:00"` |
| `photo` | file | ❌ No | Photo of the accident (JPEG, PNG, WebP) | Max 10MB |
| `video` | file | ❌ No | Video of the accident (MP4, AVI, MOV, WebM) | Max 50MB |
| `latitude` | float | ❌ No | GPS latitude coordinate | `7.6667` |
| `longitude` | float | ❌ No | GPS longitude coordinate | `36.8333` |
| `location_text` | string | ❌ No | Human-readable location description | `"Highway 1, near Jimma City Center"` |
| `symptoms` | array | ❌ No | Array of symptoms (optional) | `["bleeding", "pain", "dizziness"]` |

### Accident Types

- `road_accident` - Road traffic accidents
- `burns` - Burn injuries
- `bleeding` - Bleeding wounds
- `electric_shock` - Electrical injuries
- `fracture` - Bone fractures
- `drowning` - Drowning incidents

### Severity Levels

- `low` - Minor injuries, non-urgent
- `medium` - Moderate injuries, requires attention
- `high` - Serious injuries, urgent care needed
- `critical` - Life-threatening, immediate emergency response required

---

## Request Examples

### Example 1: Basic Accident Report (No Media)

**cURL:**
```bash
curl -X POST https://your-domain.com/api/accidents \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json" \
  -F "accident_type=road_accident" \
  -F "description=Car accident on Highway 1. Driver appears injured with visible bleeding." \
  -F "severity_level=high" \
  -F "accident_date_time=2024-03-15T14:30:00" \
  -F "latitude=7.6667" \
  -F "longitude=36.8333" \
  -F "location_text=Highway 1, near Jimma City Center"
```

## Success Response

**Status Code:** `201 Created`

**Response Body:**
```json
{
  "success": true,
  "message": "Accident report submitted successfully.",
  "data": {
    "accident_report": {
      "id": 1,
      "reporter_id": 5,
      "accident_type": "road_accident",
      "description": "Car accident on Highway 1. Driver appears injured.",
      "severity_level": "high",
      "accident_date_time": "2024-03-15T14:30:00.000000Z",
      "latitude": "7.66670000",
      "longitude": "36.83330000",
      "location_text": "Highway 1, near Jimma City Center",
      "photo_path": "accidents/uuid-photo.jpg",
      "video_path": null,
      "status": "pending",
      "created_at": "2024-03-15T14:35:00.000000Z",
      "updated_at": "2024-03-15T14:35:00.000000Z",
      "reporter": {
        "id": 5,
        "name": "John Reporter",
        "email": "john@example.com"
      }
    },
    "image_path": "http://your-domain.com/storage/accidents/uuid-photo.jpg",
    "video_path": null
  }
}
```

**Note:** This endpoint only creates the accident report. To get first aid guidance, use the separate `/api/first-aid/guidance` endpoint before or after reporting the accident.

---

## Error Responses

### 401 Unauthorized

**Response:**
```json
{
  "success": false,
  "message": "Authentication required."
}
```

**Solution:** Ensure you're including a valid Bearer token in the Authorization header.

---

### 422 Validation Error

**Response:**
```json
{
  "success": false,
  "message": "The given data was invalid.",
  "errors": {
    "accident_type": [
      "The accident type field is required."
    ],
    "severity_level": [
      "The severity level must be one of: low, medium, high, critical."
    ],
    "photo": [
      "The photo may not be greater than 10MB."
    ]
  }
}
```

**Common Validation Errors:**
- Missing required fields
- Invalid accident type or severity level
- File size exceeds limits (photo: 10MB, video: 50MB)
- Invalid file format
- Invalid date format
- Invalid latitude/longitude values

---

### 422 Image Validation Error

**Response:**
```json
{
  "success": false,
  "message": "The uploaded image does not appear to be an accident or medical situation. Please upload an image showing an injury, wound, or medical condition."
}
```

**Solution:** The AI validation detected that the uploaded image doesn't show a medical situation. Upload a relevant medical/accident image.

---

### 500 Internal Server Error

**Response:**
```json
{
  "success": false,
  "message": "An error occurred while processing your request.",
  "error": "Detailed error message (only in debug mode)"
}
```

**Solution:** This is a server-side error. Contact support or try again later.

---

## Best Practices for Mobile Apps

### 1. Location Services

Always request location permissions and include GPS coordinates when available:


### 2. Image Compression

Compress images before uploading to reduce upload time and data usage:



### 3. Offline Support

Consider implementing offline queue for accident reports:


### 4. Progress Indicators

Show upload progress for large files:


### 5. Error Handling

Implement comprehensive error handling:


### 6. User Experience Tips

- **Auto-fill location:** Use device GPS to automatically fill location fields
- **Quick report button:** Provide a quick report option for critical emergencies
- **Photo preview:** Show preview before uploading
- **Confirmation screen:** Show summary before final submission
- **Report history:** Allow users to view their submitted reports
- **Notifications:** Show notifications when report status changes

---

## View Accident Reports

### Get All Reports

**Endpoint:** `GET /api/accidents`

**Query Parameters:**
- `status` - Filter by status (pending, under_review, dispatched, resolved)
- `accident_type` - Filter by accident type
- `severity_level` - Filter by severity
- `per_page` - Results per page (default: 15)

**Example:**
```bash
GET /api/accidents?status=pending&severity_level=high&per_page=20
```

### Get Single Report

**Endpoint:** `GET /api/accidents/{id}`

**Authentication Required**

✅ Yes - Requires `auth:sanctum` middleware

**Request Headers:**
```
Authorization: Bearer {your-token-here}
Accept: application/json
```

**URL Parameters:**
- `id` - The ID of the accident report to retrieve

**Success Response (200):**
```json
{
  "success": true,
  "message": "Accident report retrieved successfully.",
  "data": {
    "accident_report": {
      "id": 1,
      "reporter_id": 5,
      "accident_type": "road_accident",
      "description": "Car accident on Highway 1. Driver appears injured with visible bleeding.",
      "severity_level": "high",
      "accident_date_time": "2024-03-15T14:30:00.000000Z",
      "latitude": "7.66670000",
      "longitude": "36.83330000",
      "location_text": "Highway 1, near Jimma City Center",
      "photo_path": "accidents/uuid-photo.jpg",
      "video_path": null,
      "status": "pending",
      "created_at": "2024-03-15T14:35:00.000000Z",
      "updated_at": "2024-03-15T14:35:00.000000Z",
      "deleted_at": null,
      "reporter": {
        "id": 5,
        "name": "John Reporter",
        "email": "john@example.com"
      },
      "clinical_review": {
        "id": 1,
        "accident_report_id": 1,
        "healthcare_professional_id": 3,
        "clinical_statement": "Patient shows signs of moderate bleeding. Requires immediate medical attention.",
        "medical_guidance": "Apply pressure to wound, elevate affected area, monitor for signs of shock.",
        "created_at": "2024-03-15T15:00:00.000000Z",
        "updated_at": "2024-03-15T15:00:00.000000Z",
        "healthcare_professional": {
          "id": 3,
          "name": "Dr. Jane Smith",
          "email": "jane.smith@hospital.com"
        }
      },
      "emergency_dispatch": {
        "id": 1,
        "accident_report_id": 1,
        "dispatched_by": 4,
        "assigned_team_member_id": 6,
        "status": "on_the_way",
        "dispatched_at": "2024-03-15T14:40:00.000000Z",
        "arrived_at": null,
        "resolved_at": null,
        "notes": "Ambulance dispatched to location",
        "created_at": "2024-03-15T14:40:00.000000Z",
        "updated_at": "2024-03-15T14:45:00.000000Z",
        "dispatcher": {
          "id": 4,
          "name": "Emergency Coordinator",
          "email": "coordinator@emergency.com"
        },
        "assigned_team_member": {
          "id": 6,
          "name": "Paramedic Team A",
          "email": "paramedic@emergency.com"
        }
      }
    },
    "image_url": "http://your-domain.com/storage/accidents/uuid-photo.jpg",
    "video_url": null
  }
}
```

**Error Responses:**

**403 Forbidden (Unauthorized):**
```json
{
  "success": false,
  "message": "Unauthorized access."
}
```

**404 Not Found:**
```json
{
  "success": false,
  "message": "No query results for model [App\\Models\\AccidentReport] {id}"
}
```

**401 Unauthorized:**
```json
{
  "success": false,
  "message": "Authentication required."
}
```

**Authorization Rules:**
- **Admins** can view all accident reports
- **Healthcare Professionals** can view all accident reports
- **Emergency Team Members** can view all accident reports
- **Regular Users (Reporters)** can only view their own accident reports

**Example: Get Single Report with cURL**

```bash
curl -X GET http://localhost:8000/api/accidents/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

**Example: Get Single Report with Flutter/Dart**

```dart
Future<Map<String, dynamic>> getAccidentReport(int reportId, String token) async {
  final response = await http.get(
    Uri.parse('https://your-domain.com/api/accidents/$reportId'),
    headers: {
      'Authorization': 'Bearer $token',
      'Accept': 'application/json',
    },
  );

  if (response.statusCode == 200) {
    return jsonDecode(response.body);
  } else {
    throw Exception('Failed to load accident report: ${response.body}');
  }
}
```

---

## Notifications

### Get Notifications

**Endpoint:** `GET /api/notifications`

**Query Parameters:**
- `read` - Filter by read status (true/false)
- `type` - Filter by notification type
- `per_page` - Results per page (default: 20)

### Get Unread Count

**Endpoint:** `GET /api/notifications/unread-count`

**Response:**
```json
{
  "success": true,
  "data": {
    "unread_count": 5
  }
}
```

### Mark as Read

**Endpoint:** `PUT /api/notifications/{id}/read`

### Mark All as Read

**Endpoint:** `PUT /api/notifications/mark-all-read`

---

