# REST API Presentation Guide

## 📊 Presentation Structure (20-30 minutes)

### Part 1: Introduction (5 minutes)
**"What is REST API and why do we need it?"**

- **Traditional Web Apps**: Browser sends request → Server processes → Returns HTML page
- **Modern Apps**: Multiple clients (web, mobile, desktop) need the same data
- **Solution**: APIs - Backend serves data, Frontend handles display
- **REST API**: Standard way to build these APIs using HTTP

---

### Part 2: REST Principles (7 minutes)
**"6 Core Principles of REST"**

1. **Client-Server Architecture**
   - Clients and servers are separate, can evolve independently
   - Example: Web browser (client) + PHP API (server)

2. **Stateless**
   - Each request contains ALL information needed
   - Server doesn't store session data about the client
   - Every request can be handled by any server instance
   - Example: If user ID = 5, they must send "5" with every request

3. **Uniform Interface**
   - Standardized way to communicate
   - HTTP methods: GET (read), POST (create), PUT (update), DELETE (remove)
   - Resources identified by URLs: `/classmates`, `/classmates/1`

4. **Resource-Based URLs**
   - ❌ Bad: `/getClassmate?id=1`, `/createClassmate`
   - ✅ Good: `GET /classmates/1`, `POST /classmates`
   - HTTP method tells us what action to perform

5. **Representation in JSON**
   - Resources can have multiple representations
   - We use JSON (readable, lightweight, language-independent)

6. **Cacheable**
   - Responses can be cached when appropriate
   - Reduces server load and improves performance

---

### Part 3: HTTP Methods Deep Dive (5 minutes)
**"The 4 Main HTTP Methods (CRUD)"**

| Method | Purpose | Idempotent | Example |
|--------|---------|------------|---------|
| **GET** | Read data | Yes | `GET /classmates/1` |
| **POST** | Create new | No | `POST /classmates` + data |
| **PUT** | Update existing | Yes | `PUT /classmates/1` + data |
| **DELETE** | Remove | Yes | `DELETE /classmates/1` |

**What is Idempotent?**
- Calling the same request multiple times produces same result
- GET /classmates/1 → Returns same data every time
- POST /classmates → Creates new each time (NOT idempotent)

---

### Part 4: Demo - Live Testing (10 minutes)
**"See the API in Action!"**

#### Setup (2 min)
```
Show file structure:
- controllers/ → Handles requests
- models/ → Database operations  
- config/ → Configuration
- responses/ → Formats responses
```

#### Demo Requests (8 min)

**1. GET All Classmates**
```bash
curl http://localhost/classmates_api/index.php/classmates
```
Show: Empty array `[]`

**2. CREATE - Add New Classmate**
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
Show: Returns created record with ID

**3. GET One Classmate**
```bash
curl http://localhost/classmates_api/index.php/classmates/1
```
Show: Returns the specific classmate

**4. UPDATE - Modify Existing**
```bash
curl -X PUT http://localhost/classmates_api/index.php/classmates/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Dupont",
    "prenom": "Jean",
    "age": 21,
    "email": "jean.dupont@school.com",
    "finale_note": 17.5
  }'
```
Show: Record updated

**5. GET All Again**
```bash
curl http://localhost/classmates_api/index.php/classmates
```
Show: Updated data reflected

**6. Show Error Handling - Invalid Age**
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
Show: Error message: "Age must be between 15 and 40"

**7. DELETE - Remove Record**
```bash
curl -X DELETE http://localhost/classmates_api/index.php/classmates/1
```
Show: Confirmation message

---

### Part 5: Technical Deep Dive (3 minutes)
**"How It Works Under the Hood"**

#### Request Flow Diagram
```
1. Browser/Client sends HTTP request
   ↓
2. index.php receives request
   ↓
3. Extracts method (GET/POST/PUT/DELETE) and path (/classmates/1)
   ↓
4. Routes to ClassmateController
   ↓
5. Controller validates input
   ↓
6. Calls Classmate Model
   ↓
7. Model executes PDO prepared statement (SQL)
   ↓
8. Database returns results
   ↓
9. JsonResponse formats as JSON
   ↓
10. Sends HTTP response with status code
```

#### Code Walkthrough (Show these files)
- **index.php** - Entry point, routing logic
- **ClassmateController.php** - Business logic, validation
- **Classmate.php** - Database layer with PDO
- **jsonResponse.php** - Response formatting

---

### Part 6: Security Features (2 minutes)
**"Why This Code is Safe"**

1. **PDO Prepared Statements**
   - Prevents SQL Injection attacks
   - Parameters are bound separately from query

2. **Input Validation**
   - Email format checked
   - Age range validated
   - All inputs type-checked

3. **Environment Variables**
   - Database credentials not in code
   - Uses `.env` file (not committed to git)

4. **Error Handling**
   - Try-catch blocks around database operations
   - Returns meaningful error messages

---

### Part 7: HTTP Status Codes (2 minutes)
**"Understanding Response Status Codes"**

| Code | Meaning | Example |
|------|---------|---------|
| **200** | OK - Request succeeded | GET was successful |
| **201** | Created - Resource created | New classmate added |
| **400** | Bad Request - Invalid data | Age = 50 (out of range) |
| **404** | Not Found - Resource doesn't exist | ID 999 doesn't exist |
| **405** | Method Not Allowed | Using TRACE instead of GET |
| **500** | Server Error | Database connection failed |

---

### Part 8: Comparison & Q&A (5 minutes)
**"REST vs Traditional APIs"**

| Aspect | Traditional | REST |
|--------|-------------|------|
| **URL Format** | `/getClassmate?id=1` | `GET /classmates/1` |
| **Operations** | Many endpoints | Few endpoints + HTTP methods |
| **Stateless** | Often stores session | Always stateless |
| **Scalability** | Harder | Easy (any server can handle) |
| **Standardization** | Variable | Consistent |
| **Learning Curve** | Steep | Moderate |

**Q&A Session**
- What questions do you have?
- How would you add a search feature?
- What other resources could we build APIs for?

---

## 🎯 Key Takeaways (Summary)

1. **REST API** uses HTTP methods + JSON to provide standard way to access data
2. **Each resource** has a unique URL
3. **HTTP methods** determine the action (CRUD operations)
4. **Stateless** means each request is independent
5. **MVC Architecture** separates concerns (routing, business logic, data)
6. **Validation & Error Handling** ensure data integrity and good UX
7. **Much better** than traditional approaches for modern applications

---

## 📁 Project Files to Highlight

```
classmates_api/
├── README.md              ← Detailed REST API documentation
├── SETUP.md              ← Installation & testing guide
├── index.php             ← Entry point, routing
├── config/database.php   ← Connection, credentials management
├── controllers/ClassmateController.php  ← Routing & validation
├── models/Classmate.php  ← Database operations
├── responses/jsonResponse.php  ← Response formatting
├── .env                  ← Configuration (not in git)
└── .env.example         ← Configuration template
```

---

## 💡 Discussion Points

1. **Why REST over traditional APIs?**
   - Standardization, easier to scale, language-agnostic

2. **Why stateless is important?**
   - Can use multiple servers, sessions not needed, easier to cache

3. **Real-world examples**
   - Twitter API, GitHub API, Spotify API all use REST

4. **Future improvements**
   - Authentication (API keys)
   - Pagination (for large datasets)
   - Filtering and sorting
   - Rate limiting
   - Versioning (v1, v2, etc.)

---

## 🎓 Learning Resources to Share

- REST fundamentals: https://restfulapi.net/
- HTTP Status Codes: https://httpwg.org/specs/rfc7231.html#status.codes
- PHP PDO: https://www.php.net/manual/en/book.pdo.php
- MVC Pattern: https://en.wikipedia.org/wiki/Model%E2%80%93view%E2%80%93controller
- JSON Format: https://www.json.org/

---

## 📝 Audience: Your Classmates Learning PHP & MVC

Remember your audience:
- They just learned PHP and PDO
- They've been introduced to MVC concepts
- This is their first exposure to REST APIs
- Keep explanations practical and example-based
- Show code, not just theory
- Interactive demo is the most valuable part

**Good luck with your presentation! 🚀**
