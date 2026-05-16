# Setup & Testing Guide

## 🔧 Installation

### 1. Prerequisites
- PHP 7.0+
- MySQL 5.7+
- XAMPP (or any local PHP/MySQL server)

### 2. Database Setup

Create the database and table:

```sql
CREATE DATABASE ecole_db;

USE ecole_db;

CREATE TABLE classmates (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  age INT NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  finale_note DECIMAL(3,1) NOT NULL
);
```

### 3. Configuration

1. Copy `.env.example` to `.env`
2. Update `.env` with your database credentials:
   ```
   DB_HOST=localhost
   DB_NAME=ecole_db
   DB_USER=root
   DB_PASSWORD=
   ```

### 4. Access the API

The API is available at: `http://localhost/classmates_api/index.php`

---

## 🧪 Testing the API

### Method 1: Using curl (Command Line)

#### Test 1: Get All Classmates
```bash
curl http://localhost/classmates_api/index.php/classmates
```

#### Test 2: Create a New Classmate
```bash
curl -X POST http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Dupont",
    "prenom": "Jean",
    "age": 20,
    "email": "jean.dupont@school.com",
    "finale_note": 16.5
  }'
```

**Expected Response (201):**
```json
{
  "id": 1,
  "nom": "Dupont",
  "prenom": "Jean",
  "age": 20,
  "email": "jean.dupont@school.com",
  "finale_note": 16.5,
  "message": "Classmate added successfully"
}
```

#### Test 3: Get Single Classmate
```bash
curl http://localhost/classmates_api/index.php/classmates/1
```

#### Test 4: Update a Classmate
```bash
curl -X PUT http://localhost/classmates_api/index.php/classmates/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Dupont",
    "prenom": "Jean",
    "age": 21,
    "email": "jean.dupont.updated@school.com",
    "finale_note": 17.0
  }'
```

#### Test 5: Delete a Classmate
```bash
curl -X DELETE http://localhost/classmates_api/index.php/classmates/1
```

---

### Method 2: Using Postman (GUI)

1. **Download Postman** from https://www.postman.com/downloads/

2. **Create Requests:**

   - **GET All**: Method: `GET`, URL: `http://localhost/classmates_api/index.php/classmates`
   
   - **POST Create**: Method: `POST`, URL: `http://localhost/classmates_api/index.php/classmates`
     - Headers: `Content-Type: application/json`
     - Body (JSON):
       ```json
       {
         "nom": "Martin",
         "prenom": "Marie",
         "age": 19,
         "email": "marie.martin@school.com",
         "finale_note": 18.0
       }
       ```
   
   - **GET One**: Method: `GET`, URL: `http://localhost/classmates_api/index.php/classmates/1`
   
   - **PUT Update**: Method: `PUT`, URL: `http://localhost/classmates_api/index.php/classmates/1`
     - Headers: `Content-Type: application/json`
     - Body (JSON): Same structure as POST
   
   - **DELETE**: Method: `DELETE`, URL: `http://localhost/classmates_api/index.php/classmates/1`

---

## ⚠️ Testing Error Cases

### 1. Invalid Email
```bash
curl -X POST http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Test",
    "prenom": "User",
    "age": 20,
    "email": "invalid-email",
    "finale_note": 15.0
  }'
```

**Expected Response (400):**
```json
{
  "error": "Invalid email format"
}
```

### 2. Age Out of Range
```bash
curl -X POST http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Test",
    "prenom": "User",
    "age": 50,
    "email": "test@school.com",
    "finale_note": 15.0
  }'
```

**Expected Response (400):**
```json
{
  "error": "Age must be a number between 15 and 40"
}
```

### 3. Grade Out of Range
```bash
curl -X POST http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Test",
    "prenom": "User",
    "age": 20,
    "email": "test@school.com",
    "finale_note": 25.0
  }'
```

**Expected Response (400):**
```json
{
  "error": "Finale note must be a number between 0 and 20"
}
```

### 4. Classmate Not Found
```bash
curl http://localhost/classmates_api/index.php/classmates/999
```

**Expected Response (404):**
```json
{
  "error": "Classmate not found"
}
```

---

## 📊 Data Flow Diagram

```
Request
  ↓
index.php (Entry Point)
  ↓
ClassmateController (Routes & Validates)
  ↓
Classmate Model (Database Operations)
  ↓
Database Query (PDO)
  ↓
JsonResponse (Format Result)
  ↓
Response (JSON)
```

---

## 🐛 Troubleshooting

| Problem | Solution |
|---------|----------|
| "Connection failed" | Check .env file - verify DB credentials match your MySQL setup |
| 404 "Invalid endpoint" | Ensure URL path starts with `/classmates` |
| "Unsupported request method" | Check HTTP method (GET, POST, PUT, DELETE) |
| CORS errors (if calling from JavaScript) | Need to add CORS headers in index.php |
| Duplicate email error | The email field must be unique - use a different email |

---

## 📚 Additional Resources

- **REST API Design**: https://restfulapi.net/
- **HTTP Status Codes**: https://httpwg.org/specs/rfc7231.html#status.codes
- **PHP PDO**: https://www.php.net/manual/en/book.pdo.php
- **MVC Pattern**: https://en.wikipedia.org/wiki/Model%E2%80%93view%E2%80%93controller
