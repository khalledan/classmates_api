# REST API Quick Reference - Presentation Cheat Sheet

## 🎯 What to Say (30-second intro)

> "REST API stands for Representational State Transfer API. It's a way to build web services that different applications can use to communicate. Instead of building separate code for web, mobile, and desktop - we build ONE API that everyone can use. REST uses standard HTTP methods (GET, POST, PUT, DELETE) and returns data as JSON."

---

## 📊 The 4 HTTP Methods (CRUD)

```
CREATE   → POST /classmates          (add new)
READ     → GET /classmates           (get all)
         → GET /classmates/1         (get one)
UPDATE   → PUT /classmates/1         (modify)
DELETE   → DELETE /classmates/1      (remove)
```

---

## 🔴 Status Codes You Show

```
✅ 200 - OK              (Request worked, data returned)
✅ 201 - Created         (New resource created)
❌ 400 - Bad Request     (Invalid data sent)
❌ 404 - Not Found       (Resource doesn't exist)
❌ 500 - Server Error    (Something broke on server)
```

---

## 📝 Demo Commands (Copy-Paste Ready)

### 1️⃣ GET ALL
```bash
curl http://localhost/classmates_api/index.php/classmates
```

### 2️⃣ CREATE
```bash
curl -X POST http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json" \
  -d '{"nom":"Dupont","prenom":"Jean","age":20,"email":"jean@school.com","finale_note":16.5}'
```

### 3️⃣ GET ONE
```bash
curl http://localhost/classmates_api/index.php/classmates/1
```

### 4️⃣ UPDATE
```bash
curl -X PUT http://localhost/classmates_api/index.php/classmates/1 \
  -H "Content-Type: application/json" \
  -d '{"nom":"Dupont","prenom":"Jean","age":21,"email":"jean@school.com","finale_note":17.5}'
```

### 5️⃣ DELETE
```bash
curl -X DELETE http://localhost/classmates_api/index.php/classmates/1
```

### 6️⃣ ERROR TEST (Invalid age)
```bash
curl -X POST http://localhost/classmates_api/index.php/classmates \
  -H "Content-Type: application/json" \
  -d '{"nom":"Test","prenom":"User","age":50,"email":"test@school.com","finale_note":15}'
```

---

## 🏗️ Code Flow (Point at diagram)

```
Request → Router → Controller → Validation → Model → Database → Response
```

**Show these files:**
- index.php (router)
- ClassmateController.php (validation & logic)
- Classmate.php (database)
- jsonResponse.php (formatting)

---

## 🔒 Security Features (Mention these)

1. **PDO Prepared Statements** - Prevents SQL injection
2. **Input Validation** - Check before database
3. **Environment Variables** - Credentials not in code
4. **Error Handling** - Try-catch blocks

---

## ✅ Tests to Show

| Test | Command | Expected Result |
|------|---------|-----------------|
| Create | POST | 201 Created + ID returned |
| Get All | GET | 200 OK + array of data |
| Get One | GET /1 | 200 OK + single record |
| Update | PUT | 200 OK + updated data |
| Delete | DELETE | 200 OK + deleted |
| Error | POST (bad age) | 400 Bad Request + message |

---

## 💡 Key Points to Emphasize

1. **Standardization** - REST is standard, everyone uses it
2. **Stateless** - Each request independent, easy to scale
3. **Resources** - URLs represent nouns (resources), not verbs (actions)
4. **Reusability** - One API for web, mobile, desktop
5. **Security** - Prepared statements prevent SQL injection
6. **Validation** - Check data BEFORE database

---

## ❓ Q&A Answers

**Q: Why REST instead of other APIs?**
A: REST is standardized, easy to understand, and industry standard. Twitter, GitHub, Spotify all use REST.

**Q: What if someone sends invalid data?**
A: Validation catches it before database. Returns 400 error with message explaining what's wrong.

**Q: How does stateless work?**
A: Client sends all needed info with each request. Server doesn't remember previous requests.

**Q: Can this handle lots of students?**
A: Yes! REST API is designed to scale. Could add pagination, caching, multiple servers.

**Q: How do we protect the database?**
A: PDO prepared statements prevent SQL injection. Input validation. Environment variables protect credentials.

---

## 📁 Show These Files in Order

1. **Project structure** - Show folder layout
2. **index.php** - Point out routing
3. **ClassmateController.php** - Point out validation
4. **Classmate.php** - Point out prepared statements
5. **Database** - Show actual data in MySQL
6. **API responses** - Show JSON formatting

---

## ⏱️ Timing Guide

- **Intro & Concepts** - 8 min
- **Demo** - 12 min (most important!)
- **Code walkthrough** - 5 min
- **Q&A** - 5 min

---

## 🎬 Demo Walkthrough Script

```
"Let me show you it in action. First, let's get all classmates..."
[Run GET all → Show empty array]

"Now let's create some students..."
[Run POST 1 → Show 201 Created with ID]
[Run POST 2 → Show 201 Created with ID]

"Let's see all our students..."
[Run GET all → Show array with 2 students]

"Get specific student..."
[Run GET /1 → Show single student]

"Update a student's grade..."
[Run PUT → Show updated data]

"Let me show error handling. What if someone sends bad data?"
[Run POST with age=50 → Show 400 Bad Request error]

"Finally, delete..."
[Run DELETE → Show confirmation]

"Notice how each step follows the same pattern - HTTP method + JSON. 
That's the beauty of REST - it's consistent and predictable!"
```

---

## 🎓 Summary Slide

**REST API: The Bridge Between Backend & Frontend**

- **One API** for all clients (web, mobile, desktop)
- **Standard methods** (GET, POST, PUT, DELETE)
- **Clear responses** (HTTP status codes + JSON)
- **Secure** (validation, prepared statements)
- **Scalable** (stateless design)

---

## 📚 What To Have Ready

✅ PowerPoint or slides with key concepts
✅ Terminal/PowerShell open with commands copied
✅ Browser showing API responses
✅ MySQL open to show database
✅ Code editor with files ready to show
✅ Backup commands if demo fails
✅ Notes about your implementation

---

## 🚨 If Something Goes Wrong During Demo

**Problem**: "Command not found"
**Fix**: Check Windows PowerShell, might need different syntax

**Problem**: "Connection refused"
**Fix**: Check XAMPP is running, check .env credentials

**Problem**: "Database error"
**Fix**: Check database exists, table created with correct schema

**Backup Plan**: Show the recorded output from SETUP.md

---

## 💬 Talking Points

"This API demonstrates all 4 REST principles:
- **Resources** - /classmates is a resource
- **HTTP Methods** - GET, POST, PUT, DELETE
- **Status Codes** - 200, 201, 400, 404, 500
- **JSON Format** - Standard data exchange

The controller validates input BEFORE going to database.
This prevents errors and security issues.

The model uses prepared statements, which is the standard way
to prevent SQL injection attacks."

---

**YOU'VE GOT THIS! 🚀**

Remember: Your live demo is the STAR of the presentation. Practice it once before presenting!
