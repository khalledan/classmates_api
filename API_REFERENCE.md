# API Reference Documentation

## Base URL
```
http://localhost/classmates_api/index.php
```

---

## Endpoints

### 1. Get All Classmates

**Endpoint:** `GET /classmates`

**Description:** Retrieves a list of all classmates

**Request:**
```http
GET /classmates HTTP/1.1
Host: localhost
Content-Type: application/json
```

**Response: 200 OK**
```json
[
  {
    "id": "1",
    "nom": "KHALID",
    "prenom": "ANAÏBA",
    "age": 20,
    "email": "anaÏba_khalid@offpt.mixte",
    "finale_note": "13.60",
    "photo_url": "https://ui-avatars.com/api/?name=ANAÏBA+KHALID&background=random&size=200"
  },
  {
    "id": "2",
    "nom": "AYMANE",
    "prenom": "BASRAOUI",
    "age": 19,
    "email": "basraoui_aymane@offpt.mixte",
    "finale_note": "12.60",
    "photo_url": "https://ui-avatars.com/api/?name=BASRAOUI+AYMANE&background=random&size=200"
  }
]
```

**Using curl:**
```bash
curl -X GET http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json"
```

---

### 2. Get Single Classmate

**Endpoint:** `GET /classmates/{id}`

**Description:** Retrieves a specific classmate by ID

**Parameters:**
- `id` (URL parameter, required): Classmate ID

**Request:**
```http
GET /classmates/1 HTTP/1.1
Host: localhost
Content-Type: application/json
```

**Response: 200 OK**
```json
{
  "id": "1",
  "nom": "KHALID",
  "prenom": "ANAÏBA",
  "age": 20,
  "email": "anaÏba_khalid@offpt.mixte",
  "finale_note": "13.60",
  "photo_url": "https://ui-avatars.com/api/?name=ANAÏBA+KHALID&background=random&size=200"
}
```

**Error Response: 404 Not Found**
```json
{
  "error": "Classmate not found"
}
```

**Using curl:**
```bash
curl -X GET http://localhost/classmates_api/index.php/classmates/1 \
  -H "Content-Type: application/json"
```

---

### 3. Create New Classmate

**Endpoint:** `POST /classmates`

**Description:** Creates a new classmate record

**Request Body:**
```json
{
  "nom": "Bernard",
  "prenom": "Pierre",
  "age": 21,
  "email": "pierre.bernard@school.com",
  "finale_note": 14.5
}
```

**Request:**
```http
POST /classmates HTTP/1.1
Host: localhost
Content-Type: application/json

{
  "nom": "Bernard",
  "prenom": "Pierre",
  "age": 21,
  "email": "pierre.bernard@school.com",
  "finale_note": 14.5
}
```

**Response: 201 Created**
```json
{
  "id": "3",
  "nom": "Bernard",
  "prenom": "Pierre",
  "age": 21,
  "email": "pierre.bernard@school.com",
  "finale_note": 14.5,
  "message": "Classmate added successfully"
}
```

**Error Response: 400 Bad Request** (invalid data)
```json
{
  "error": "Age must be a number between 15 and 40"
}
```

**Using curl:**
```bash
curl -X POST http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Bernard",
    "prenom": "Pierre",
    "age": 21,
    "email": "pierre.bernard@school.com",
    "finale_note": 14.5
  }'
```

---

### 4. Update Classmate

**Endpoint:** `PUT /classmates/{id}`

**Description:** Updates an existing classmate record

**Parameters:**
- `id` (URL parameter, required): Classmate ID to update

**Request Body:** (all fields required)
```json
{
  "nom": "Bernard",
  "prenom": "Pierre",
  "age": 22,
  "email": "pierre.bernard.updated@school.com",
  "finale_note": 15.5
}
```

**Request:**
```http
PUT /classmates/3 HTTP/1.1
Host: localhost
Content-Type: application/json

{
  "nom": "Bernard",
  "prenom": "Pierre",
  "age": 22,
  "email": "pierre.bernard.updated@school.com",
  "finale_note": 15.5
}
```

**Response: 200 OK**
```json
{
  "id": "3",
  "nom": "Bernard",
  "prenom": "Pierre",
  "age": 22,
  "email": "pierre.bernard.updated@school.com",
  "finale_note": 15.5,
  "message": "Classmate updated successfully"
}
```

**Error Response: 400 Bad Request** (missing ID)
```json
{
  "error": "ID required for update"
}
```

**Error Response: 404 Not Found** (ID doesn't exist)
```json
{
  "error": "Classmate not found"
}
```

**Using curl:**
```bash
curl -X PUT http://localhost/classmates_api/index.php/classmates/3 \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Bernard",
    "prenom": "Pierre",
    "age": 22,
    "email": "pierre.bernard.updated@school.com",
    "finale_note": 15.5
  }'
```

---

### 5. Delete Classmate

**Endpoint:** `DELETE /classmates/{id}`

**Description:** Deletes a classmate record

**Parameters:**
- `id` (URL parameter, required): Classmate ID to delete

**Request:**
```http
DELETE /classmates/3 HTTP/1.1
Host: localhost
Content-Type: application/json
```

**Response: 200 OK**
```json
{
  "id": "3",
  "message": "Classmate deleted successfully"
}
```

**Error Response: 400 Bad Request** (missing ID)
```json
{
  "error": "ID required for delete"
}
```

**Error Response: 404 Not Found** (ID doesn't exist)
```json
{
  "error": "Classmate not found"
}
```

**Using curl:**
```bash
curl -X DELETE http://localhost/classmates_api/index.php/classmates/3 \
  -H "Content-Type: application/json"
```

---

## Field Specifications

### Classmate Object

| Field | Type | Constraints | Example |
|-------|------|-------------|---------|
| **id** | Integer | Auto-generated, unique | 1 |
| **nom** | String | Required, max 100 chars | "Dupont" |
| **prenom** | String | Required, max 100 chars | "Jean" |
| **age** | Integer | Required, 15-40 | 20 |
| **email** | String | Required, valid email, unique | "jean@school.com" |
| **finale_note** | Decimal | Required, 0-20 (1 decimal) | 16.5 |
| **photo_url** | String | Optional, valid URL | "https://ui-avatars.com/api/..." |

---

## HTTP Status Codes

| Code | Reason | Description |
|------|--------|-------------|
| **200** | OK | Request successful, data returned |
| **201** | Created | New resource successfully created |
| **400** | Bad Request | Invalid input or missing parameters |
| **404** | Not Found | Requested resource doesn't exist |
| **405** | Method Not Allowed | HTTP method not supported for endpoint |
| **500** | Internal Server Error | Database or server error |

---

## Error Responses

All errors follow this format:

```json
{
  "error": "Description of what went wrong"
}
```

### Common Validation Errors

| Error | Trigger |
|-------|---------|
| "Nom is required and must be a string" | Missing or non-string nom |
| "Prénom is required and must be a string" | Missing or non-string prenom |
| "Invalid email format" | Email doesn't match email pattern |
| "Age must be a number between 15 and 40" | Age < 15 or age > 40 |
| "Finale note must be a number between 0 and 20" | Note < 0 or note > 20 |
| "ID required for update" | PUT without ID in URL |
| "ID required for delete" | DELETE without ID in URL |
| "Classmate not found" | Requested ID doesn't exist |

---

## Request Headers

All requests should include:

```
Content-Type: application/json
```

---

## Response Headers

All responses include:

```
Content-Type: application/json
```

---

## Rate Limiting

Currently, there is no rate limiting. In production, you would implement:
- Requests per second per IP
- Requests per hour per API key
- Returns 429 (Too Many Requests) if exceeded

---

## Authentication

Currently, the API has no authentication. In production, implement:
- API key validation
- JWT token validation
- OAuth 2.0

Add to all requests:
```
Authorization: Bearer YOUR_TOKEN
```

---

## Pagination

Currently, GET /classmates returns all records. For large datasets:

**Future improvement:**
```
GET /classmates?page=1&limit=10
```

---

## Filtering and Sorting

Currently not implemented. Future possibilities:

```
GET /classmates?age=20
GET /classmates?sort=finale_note&order=desc
GET /classmates?search=dupont
```

---

## Examples by Use Case

### Scenario 1: Teacher checking a student's grade

1. Get all classmates to find the student
```bash
curl http://localhost/classmates_api/index.php/classmates
```

2. Get specific student
```bash
curl http://localhost/classmates_api/index.php/classmates/5
```

### Scenario 2: Adding exam results

1. Create new classmate entry
```bash
curl -X POST http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Rousseau",
    "prenom": "Sophie",
    "age": 20,
    "email": "sophie.rousseau@school.com",
    "finale_note": 19.0
  }'
```

### Scenario 3: Updating a grade

1. Update the grade
```bash
curl -X PUT http://localhost/classmates_api/index.php/classmates/5 \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Rousseau",
    "prenom": "Sophie",
    "age": 20,
    "email": "sophie.rousseau@school.com",
    "finale_note": 19.5
  }'
```

---

## Changelog

### Version 1.0 (Current)
- Initial release
- CRUD operations
- Input validation
- Error handling
- JSON responses

---

## Support

For issues or questions about the API, refer to:
- `README.md` - Concepts and overview
- `SETUP.md` - Installation and testing
- `PRESENTATION.md` - Learning material
