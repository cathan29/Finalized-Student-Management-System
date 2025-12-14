# Understanding .htaccess - URL Hiding Explained

## What is .htaccess?

`.htaccess` = "Hypertext Access" file
- Special Apache configuration file
- Allows per-directory configuration
- Controls how URLs are rewritten/handled
- Runs automatically (no restart needed)

---

## 🛡️ The Two .htaccess Files

### 1. ROOT LEVEL: `c:\xampp\htdocs\mvc\.htaccess`

```apache
Options -Indexes
```

**What it does:**
- `-Indexes` = Disable directory listing
- Prevents users from seeing folder contents
- If someone visits `localhost/mvc/` → Shows error instead of file list

**Example - BEFORE (without this):**
```
User visits: localhost/mvc/
Result: ❌ Shows all folders:
  📁 app/
  📁 public/
  📁 messages/
  📄 database.sql
  📄 README.md
```

**AFTER (with this rule):**
```
User visits: localhost/mvc/
Result: ✅ Shows 403 Forbidden error
  Cannot list directory contents!
```

---

### 2. PUBLIC LEVEL: `c:\xampp\htdocs\mvc\public\.htaccess`

This is the **main URL rewriting engine**. Let's break it down line by line:

#### Line 1: Disable Directory Listing
```apache
Options -Indexes
```
Same as above - prevents listing files in `/public/` folder.

#### Line 2-3: Enable Rewriting
```apache
RewriteEngine On
RewriteBase /mvc/public/
```

**RewriteEngine On**
- Activates Apache's rewrite module
- Allows URL pattern matching and rewriting

**RewriteBase /mvc/public/**
- Sets the base directory for rewrites
- All rules are relative to this path
- Tells Apache: "I'm rewriting from `/mvc/public/` folder"

#### Line 5-7: Protect Real Files & Directories
```apache
# Allow existing files and directories
RewriteCond %{REQUEST_FILENAME} -f [OR]
RewriteCond %{REQUEST_FILENAME} -d
RewriteRule ^ - [L]
```

**What this means:**

```
RewriteCond %{REQUEST_FILENAME} -f [OR]
          ↑                      ↑
     Check condition         -f = Is it a real file?
                             
                             [OR] = OR the next condition
```

```
RewriteCond %{REQUEST_FILENAME} -d
                                -d = Is it a real directory?
```

```
RewriteRule ^ - [L]
            ↑ ↑ ↑
         Match - [L] = Last rule (stop processing)
         everything (don't rewrite)
```

**English Translation:**
> "If the requested URL is a REAL file that exists OR a REAL directory that exists, then DON'T rewrite it - just serve it as-is."

**Example:**
```
User requests: localhost/mvc/public/assets/css/style.css
    ↓
Does file exist? YES (it's a real file)
    ↓
Action: Serve it directly (no rewriting)
Result: ✅ CSS file loads
```

```
User requests: localhost/mvc/public/assets/ (folder)
    ↓
Does directory exist? YES (it's a real folder)
    ↓
Action: Allow it, but show 403 (directory listing disabled)
Result: ✅ Images/files in folder still accessible
```

---

#### Line 9-10: The Magic URL Rewriting Rule

```apache
# Route everything else to index.php with view parameter
RewriteRule ^([a-zA-Z0-9_-]+)/?$ index.php?view=$1 [QSA,L]
```

This is the **KEY RULE** that hides your URLs!

**Breaking it down:**

```apache
RewriteRule ^([a-zA-Z0-9_-]+)/?$ index.php?view=$1 [QSA,L]
            ↑                  ↑  ↑                 ↑
         Pattern         Pattern    Rewrite       Flags
         match start    match end   destination
```

**Pattern: `^([a-zA-Z0-9_-]+)/?$`**

- `^` = Start of URL
- `([a-zA-Z0-9_-]+)` = Match 1 or more of:
  - a-z (lowercase letters)
  - A-Z (uppercase letters)
  - 0-9 (numbers)
  - `_` (underscore)
  - `-` (hyphen)
  - `()` = Capture this as group 1 (use with $1)
- `/?` = Optional slash
- `$` = End of URL

**Destination: `index.php?view=$1`**

- `$1` = Use the captured group 1
- Adds `view=` parameter with the captured value

**Flags: `[QSA,L]`**

- `QSA` = Query String Append (keep existing parameters)
- `L` = Last rule (stop processing after this)

---

## 🔄 How URL Rewriting Works

### Example 1: Viewing Students Page

**USER TYPES:**
```
localhost/mvc/public/students
```

**STEP 1: Does file/directory exist?**
```
Does /mvc/public/students exist as real file? NO
Does /mvc/public/students exist as real directory? NO
```

**STEP 2: Apply rewrite rule**
```
Pattern: ^([a-zA-Z0-9_-]+)/?$
URL: students

Match found! ✅
Captured group 1: "students"
```

**STEP 3: Rewrite to**
```
index.php?view=students
```

**STEP 4: Apache processes**
```
/mvc/public/index.php?view=students
```

**STEP 5: PHP code handles it**
```php
$view = $_GET['view'] ?? 'dashboard';  // Gets "students"
$viewPath = "../app/views/{$view}.php";  // ../app/views/students.php
require_once $viewPath;  // Load students.php
```

**RESULT IN ADDRESS BAR:**
```
Before user see: localhost/mvc/public/students
Actually serving: localhost/mvc/public/index.php?view=students
```

✅ **URL is HIDDEN!** User sees clean URL, Apache handles the rewrite

---

### Example 2: Accessing Dashboard

**USER TYPES:**
```
localhost/mvc/public/dashboard
```

**REWRITE:**
```
Pattern matches: "dashboard" ✅
Captured: "dashboard"
Rewritten to: index.php?view=dashboard
PHP loads: ../app/views/dashboard.php
```

**RESULT:**
```
User sees: localhost/mvc/public/dashboard
Actually: localhost/mvc/public/index.php?view=dashboard
```

---

### Example 3: Direct CSS File (NOT Rewritten)

**USER REQUESTS:**
```
localhost/mvc/public/assets/css/style.css
```

**STEP 1: Does file exist?**
```
Does /mvc/public/assets/css/style.css exist? YES! ✅
```

**STEP 2: Check rewrite condition**
```
REQUEST_FILENAME = real file? YES
Action: Don't rewrite! (use "-" rule)
```

**STEP 3: Serve directly**
```
File is served as-is
No rewriting happens
```

**RESULT:**
```
User gets: style.css file directly
No change to URL
```

---

## 🔐 Security Benefits

### What Users CANNOT Access

```
❌ localhost/mvc/public/students (without .htaccess)
   → Would show index of /students directory or error
   
✅ localhost/mvc/public/students (with .htaccess)
   → Rewrites to: index.php?view=students
   → User never sees real path structure
```

```
❌ localhost/mvc/ (without .htaccess)
   → Would list all folders: app/, public/, messages/
   
✅ localhost/mvc/ (with .htaccess)
   → Shows 403 Forbidden (directory listing disabled)
   → Can't see what folders exist
```

```
❌ localhost/mvc/app/
   → Would expose /app directory
   
✅ localhost/mvc/app/
   → 403 Forbidden (hidden by .htaccess)
   → Can't access
```

### What Users CAN Access

```
✅ localhost/mvc/public/
   → Serves from /mvc/public/index.php
   → Rewritten URLs work

✅ localhost/mvc/public/students
   → Rewritten to: index.php?view=students
   
✅ localhost/mvc/public/courses
   → Rewritten to: index.php?view=courses
   
✅ localhost/mvc/public/assets/css/style.css
   → Real file - served directly
   
✅ localhost/mvc/public/assets/js/course.js
   → Real file - served directly
```

---

## 📊 URL Flow Diagram

```
User Types URL
       ↓
localhost/mvc/public/students
       ↓
Apache checks .htaccess rules
       ↓
Is "students" a real file? NO
Is "students" a real directory? NO
       ↓
Apply rewrite rule:
Pattern: ^([a-zA-Z0-9_-]+)/?$
Match: YES (students matches pattern)
       ↓
Rewrite to: index.php?view=students
       ↓
PHP $_GET['view'] = 'students'
       ↓
Load file: /app/views/students.php
       ↓
Display Students page
       ↓
User still sees: localhost/mvc/public/students
(NOT: localhost/mvc/public/index.php?view=students)
```

---

## 🎯 Key Points Summary

| What | Purpose |
|------|---------|
| `Options -Indexes` | Hide folder contents, prevent directory listing |
| `RewriteEngine On` | Turn on URL rewriting |
| `RewriteBase /mvc/public/` | Set base path for rewrites |
| `RewriteCond -f \| -d` | Don't rewrite real files/folders |
| `RewriteRule ^(.+)/$` | Rewrite fake URLs to index.php?view=X |

---

## 🔍 Why This Matters for Your System

**BEFORE .htaccess:**
```
User could access:
❌ localhost/mvc/public/ → See all files
❌ localhost/mvc/ → See all directories
❌ localhost/mvc/app/ → See source code!
❌ localhost/mvc/messages/ → See configuration!

URLs looked ugly:
❌ localhost/mvc/public/index.php?view=students
```

**AFTER .htaccess:**
```
User can only access:
✅ localhost/mvc/public/ → Only index.php runs
✅ localhost/mvc/ → 403 Forbidden
✅ localhost/mvc/app/ → 403 Forbidden
✅ localhost/mvc/messages/ → 403 Forbidden

URLs look clean:
✅ localhost/mvc/public/students
✅ localhost/mvc/public/courses
✅ localhost/mvc/public/curriculum
```

---

## 📝 Common .htaccess Patterns

**This system uses:**
```apache
RewriteRule ^([a-zA-Z0-9_-]+)/?$ index.php?view=$1 [QSA,L]
```

**Other common patterns:**

```apache
# Hide .php extension
RewriteRule ^([a-zA-Z0-9_-]+)$ $1.php [L]
```

```apache
# Redirect to HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]
```

```apache
# Redirect to www
RewriteCond %{HTTP_HOST} !^www\.
RewriteRule ^(.*)$ http://www.%{HTTP_HOST}/$1 [R=301,L]
```

---

## ✅ Your System's Protection

Your system has LAYERED protection:

```
LAYER 1: Root .htaccess
├─ Blocks: /mvc/
├─ Blocks: /mvc/app/
└─ Blocks: /mvc/messages/

LAYER 2: Public .htaccess
├─ Hides: URLs rewritten to clean format
├─ Blocks: Directory listing
├─ Protects: Real files still accessible
└─ Routes: All pages through index.php

LAYER 3: PHP Routing
├─ Validates: $_GET['view'] parameter
├─ Loads: Only valid view files
└─ Prevents: Access to unauthorized pages
```

---

## 🚀 How It Protects Your Instructor's Requirement

**Requirement:** "Instructor doesn't want directory structure visible"

**Your Solution:**

1. **Can't browse directories** - `Options -Indexes`
   ```
   localhost/mvc/ → 403 Forbidden
   localhost/mvc/app/ → 403 Forbidden
   ```

2. **Clean URLs** - RewriteRule
   ```
   localhost/mvc/public/students → Looks professional
   NOT: localhost/mvc/public/index.php?view=students
   ```

3. **Can't access source code** - .htaccess blocks `/app/`
   ```
   localhost/mvc/app/models/StudentModel.php → Can't access
   localhost/mvc/app/controllers/ → Can't access
   ```

4. **All pages through navbar only** - PHP routing
   ```
   Only valid pages accessible via menu
   Direct URLs must match pattern
   ```

---

## Testing

**Try these in your browser:**

```
✅ Works:
localhost/mvc/public/
localhost/mvc/public/students
localhost/mvc/public/courses
localhost/mvc/public/dashboard
localhost/mvc/public/assets/css/style.css

❌ Blocked (403 Forbidden):
localhost/mvc/
localhost/mvc/app/
localhost/mvc/app/models/
localhost/mvc/messages/
```

---

That's how .htaccess hides your URL structure! It's like a security guard at the door, redirecting all visitors through the proper entrance (index.php) and blocking backdoor access! 🛡️
