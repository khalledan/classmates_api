# Classmates API - REST API Learning Project

This is a **REST API** built with **PHP** and **PDO** to manage classmate information and grades. It demonstrates core REST concepts and best practices for building web APIs.

## 📚 What is a REST API?

**REST** stands for **Representational State Transfer**. It's an architectural style for building web services that are:

- **Stateless** - Each request contains all information needed; the server doesn't store client context
- **Resource-based** - Data is organized as resources (e.g., `/classmates`)
- **HTTP Methods** - Uses standard HTTP verbs (GET, POST, PUT, DELETE) for operations
- **JSON Format** - Data is typically sent and received as JSON

### REST Principles in This Project

| Principle | Implementation |
|-----------|-----------------|
| **Resources** | `/classmates` - A resource representing all classmates |
| **HTTP Methods** | GET (retrieve), POST (create), PUT (update), DELETE (remove) |
| **Status Codes** | 200 (OK), 201 (Created), 400 (Bad Request), 404 (Not Found), 500 (Server Error) |
| **JSON Data** | All requests and responses use JSON format |

## 🏗️ Project Structure (MVC Architecture)

```
classmates_api/
├── config/
│   └── database.php          # Database connection setup
├── controllers/
│   └── ClassmateController.php  # Handles HTTP requests & routing
├── models/
│   └── Classmate.php         # Database operations (CRUD)
├── responses/
│   └── jsonResponse.php      # JSON response helper
├── index.php                 # Entry point - routes requests
├── .env                      # Database configuration (not committed)
└── .env.example             # Example configuration template
```

### How MVC Works Here

1. **Controller (index.php)** - Receives HTTP request
2. **Routes to Handler** - Calls ClassmateController based on URL path
3. **Model** - Classmate class performs database operations
4. **Response** - JsonResponse formats and sends JSON back to client

## 🚀 API Endpoints

### 1. Get All Classmates
```http
GET /classmates
```

**Response (200 OK):**
```json
[
  {
    "id": 1,
    "nom": "KHALID",
    "prenom": "ANAÏBA",
    "age": 25,
    "email": "anaÏba_khalid@offpt.mixte",
    "finale_note": 13.6,
    "photo_url": "https://ui-avatars.com/api/?name=ANAÏBA+KHALID&background=random&size=200"
  }
]
```

### 2. Get Single Classmate
```http
GET /classmates/1
```

**Response (200 OK):**
```json
{
  "id": 1,
  "nom": "Dupont",
  "prenom": "Jean",
  "age": 20,
  "email": "jean.dupont@school.com",
  "finale_note": 16.5
}
```

**Error Response (404 Not Found):**
```json
{
  "error": "Classmate not found"
}
```

### 3. Create New Classmate
```http
POST /classmates
Content-Type: application/json

{
  "nom": "Bernard",
  "prenom": "Pierre",
  "age": 21,
  "email": "pierre.bernard@school.com",
  "finale_note": 14.5
}
```

**Response (201 Created):**
```json
{
  "id": 3,
  "nom": "Bernard",
  "prenom": "Pierre",
  "age": 21,
  "email": "pierre.bernard@school.com",
  "finale_note": 14.5,
  "message": "Classmate added successfully"
}
```

### 4. Update Classmate
```http
PUT /classmates/1
Content-Type: application/json

{
  "nom": "Dupont",
  "prenom": "Jean",
  "age": 21,
  "email": "jean.dupont.new@school.com",
  "finale_note": 17.0
}
```

**Response (200 OK):**
```json
{
  "id": 1,
  "nom": "Dupont",
  "prenom": "Jean",
  "age": 21,
  "email": "jean.dupont.new@school.com",
  "finale_note": 17.0,
  "message": "Classmate updated successfully"
}
```

### 5. Delete Classmate
```http
DELETE /classmates/1
```

**Response (200 OK):**
```json
{
  "id": 1,
  "message": "Classmate deleted successfully"
}
```

## ✅ Validation Rules

The API validates all input data:

- **nom** (Last Name): Required, must be a string
- **prenom** (First Name): Required, must be a string
- **email**: Required, must be valid email format
- **age**: Required, must be between 15 and 40
- **finale_note**: Required, must be between 0 and 20

**Validation Error Response (400 Bad Request):**
```json
{
  "error": "Age must be a number between 15 and 40"
}
```

## 🔧 HTTP Status Codes Used

| Code | Meaning | Example |
|------|---------|---------|
| **200** | OK | Successfully retrieved or updated |
| **201** | Created | New resource successfully created |
| **400** | Bad Request | Invalid input data or missing parameters |
| **404** | Not Found | Classmate ID doesn't exist |
| **405** | Method Not Allowed | Using wrong HTTP method |
| **500** | Server Error | Database connection or query error |

## 💾 Database Schema

```sql
CREATE TABLE classmates (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  age INT NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  finale_note DECIMAL(3,1) NOT NULL
);
```

## 🔐 Security Features

- ✅ **PDO Prepared Statements** - Prevents SQL injection
- ✅ **Environment Variables** - Database credentials not in code
- ✅ **Input Validation** - All data validated before processing
- ✅ **Error Handling** - Graceful error responses

## 📖 Key Concepts for Your Presentation

### REST vs Traditional APIs

| Aspect | Traditional | REST |
|--------|-------------|------|
| **URL** | `/getUser?id=1` | `GET /users/1` |
| **Method** | Often uses `/deleteUser` endpoint | Uses HTTP DELETE method |
| **State** | Might store session state | Stateless - no session needed |
| **Format** | Various (XML, custom) | JSON standard |

### Stateless Requests

Each request to a REST API is independent:
- Client sends all needed info (id, auth token, etc.)
- Server doesn't remember previous requests
- Easy to scale - any server can handle any request

### Resource-Oriented Design

Instead of action-based URLs:
```
❌ /addClassmate
❌ /removeClassmate
✅ POST /classmates
✅ DELETE /classmates/1
```

The HTTP method tells us what action to perform on the resource.

## 📝 Code Quality Features

- **Error Handling** - Try-catch blocks for database errors
- **Code Organization** - Separation of concerns (Model-View-Controller)
- **Comments** - Clear documentation of each method
- **Validation** - Comprehensive input validation
- **Consistency** - Uniform response format and error messages

## 🎓 Learning Path

1. **Understand URLs & HTTP Methods** - How REST maps actions to methods
2. **Learn JSON Format** - How data is structured in REST APIs
3. **Study Status Codes** - What each response code means
4. **MVC Pattern** - How code is organized
5. **Validation** - Importance of checking input
6. **Error Handling** - Graceful failure recovery

## 🧪 Testing the API

See `SETUP.md` for detailed testing instructions using curl or Postman.

---

**Author**: Created as a learning project for "Dynamic Website Programming"  
**Technology**: PHP 7+, PDO, MySQL  
**Architecture**: MVC + REST API
