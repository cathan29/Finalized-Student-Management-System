# Student Management System - Testing & Workflow Guide

## System Overview
This is a professional MVC-based Student Management System built with:
- **Architecture**: Model-View-Controller (MVC) pattern
- **Frontend**: Bootstrap 5.3.3, Inter Font, Custom CSS
- **Backend**: PHP with procedural code
- **Database**: MariaDB with normalized schema
- **Security**: URL routing, hidden directory structure
- **Features**: CRUD operations, filtering, exporting, enrollment management, dashboard statistics

---

## Access Information
- **Main Entry Point**: `http://localhost/mvc/public/`
- **Navigation**: Use sidebar menu (not direct URLs)
- **Query Parameter Routing**: All pages use `?view=dashboard`, `?view=students`, etc.

---

## Test Workflow Guide

### **PART 1: NAVIGATION & MENU**
- [ ] Open `http://localhost/mvc/public/`
- [ ] Verify Dashboard loads with statistics
- [ ] Click "Students" in sidebar → loads without URL change
- [ ] Click "Courses" in sidebar → loads properly
- [ ] Click "Curriculum" in sidebar → loads properly
- [ ] Click "Enrollment" in sidebar → loads properly
- [ ] Verify sidebar is always visible
- [ ] Verify active menu item highlights correctly

---

### **PART 2: DASHBOARD TESTING**

#### Dashboard Features:
- [ ] **Stat Cards Display**:
  - [ ] Total Students count shows correct number
  - [ ] Total Courses count shows correct number
  - [ ] Active Subjects count shows correct number
  - [ ] Enrollment Rate shows percentage

- [ ] **Breakdowns Section**:
  - [ ] "Students by Course" shows course breakdown with visual bars
  - [ ] "Students by Year Level" shows year-level breakdown
  - [ ] Each breakdown shows count and percentage

- [ ] **Recent Students Table**:
  - [ ] Shows recently added students
  - [ ] Displays name, course, year, status with color-coded badges
  - [ ] Status badges: Active (green), Graduated (blue), Inactive (yellow), Dropped (red)

- [ ] **Date Display**: 
  - [ ] Current date shows in header

---

### **PART 3: STUDENT MANAGEMENT**

#### Create Student:
- [ ] Click "Add Student" button
- [ ] Modal opens for student form
- [ ] Fill in all required fields:
  - [ ] First Name (letters only, no numbers)
  - [ ] Middle Name (optional)
  - [ ] Last Name (letters only)
  - [ ] Suffix (optional - Jr., Sr., etc.)
  - [ ] Course (select from dropdown)
  - [ ] Year Level (1st-4th Year)
  - [ ] Phone (optional, format: 09XXXXXXXXX)
  - [ ] Address (minimum 5 characters)
  - [ ] Enrollment Status (Active/Inactive/Graduated/Dropped)
- [ ] Click Save → Verify student appears in table

#### Validation Testing:
- [ ] Try entering "123" in First Name → Error shows
- [ ] Try entering "A" in First Name → Error shows (too short, need real name)
- [ ] Try entering address with less than 5 chars → Error shows
- [ ] Try leaving required fields empty → Error shows
- [ ] Try submitting invalid phone format → Error shows
- [ ] Verify error messages display professionally without emojis

#### Read/View Students:
- [ ] Table displays all students
- [ ] Columns: ID, Full Name, Course, Year, Status, Address, Actions
- [ ] Status badges show correct colors
- [ ] Can scroll horizontally if needed

#### Update Student:
- [ ] Click Edit button (pencil icon) on any student
- [ ] Modal opens with pre-filled data
- [ ] Change data (name, course, status, etc.)
- [ ] Click Save → Verify changes in table
- [ ] Verify enrollment status changes color in table

#### Delete Student:
- [ ] Click Delete button (trash icon)
- [ ] Confirm deletion
- [ ] Verify student removed from table

#### Search & Filter:
- [ ] Type student name/ID in search box → Results filter in real-time
- [ ] Click "Filters" button → Advanced filter panel opens
- [ ] Filter by Course → Shows only students in that course
- [ ] Filter by Year Level → Shows only students in that year
- [ ] Filter by Status → Shows only active/graduated/etc students
- [ ] Apply multiple filters together → Works correctly
- [ ] Clear filters and try new combination

#### Export Data:
- [ ] Click "CSV" button → Downloads `students_DATE_TIME.csv` file
- [ ] Open CSV in Excel/Sheets → All data displayed correctly
- [ ] Verify columns: Student ID, Names, Course, Year, Phone, Address, Status
- [ ] Try exporting with active filters → Only filtered data exports

---

### **PART 4: COURSE MANAGEMENT**

#### Create Course:
- [ ] Click "Add Course" button
- [ ] Fill in:
  - [ ] Course Code (BSIT, BSCS, etc.)
  - [ ] Description (minimum 5 characters)
  - [ ] Department (select from dropdown)
- [ ] Click Save → Verify in table

#### Validation:
- [ ] Try entering numbers only in description → Error shows
- [ ] Try short description (< 5 chars) → Error shows
- [ ] Try leaving fields empty → Error shows

#### Update Course:
- [ ] Click Edit on course
- [ ] Modify fields
- [ ] Save → Verify changes

#### Delete Course:
- [ ] Click Delete on course
- [ ] Verify removal from table

#### Filter Courses:
- [ ] Click "Filters" → Opens department filter
- [ ] Filter by Department → Shows only courses in that department
- [ ] Verify multiple courses shown per department

#### Export Courses:
- [ ] Click "CSV" → Downloads courses list
- [ ] Verify: Code, Description, Department, Creation Date

---

### **PART 5: CURRICULUM (SUBJECTS) MANAGEMENT**

#### Create Subject:
- [ ] Click "Add Subject" button
- [ ] Fill in:
  - [ ] Subject Name (letters/numbers only, no special chars)
  - [ ] Course (select from dropdown)
  - [ ] Year Level (1st-4th Year)
  - [ ] Semester (1st Sem / 2nd Sem)
  - [ ] Description (optional)
  - [ ] Status (Active/Inactive)
- [ ] Click Save

#### Validation:
- [ ] Try entering only numbers in Subject Name → Error shows
- [ ] Try leaving required fields empty → Error shows

#### Update Subject:
- [ ] Click Edit on subject
- [ ] Modify and save
- [ ] Verify changes

#### Delete Subject:
- [ ] Click Delete
- [ ] Verify removal

#### Filter Subjects:
- [ ] Filter by Course → Shows subjects for that course
- [ ] Filter by Year Level → Shows subjects for that year
- [ ] Filter by Semester → Shows 1st or 2nd semester subjects
- [ ] Combine all filters → Works together

#### Export Curriculum:
- [ ] Click "CSV" → Downloads curriculum list
- [ ] Verify all columns included

---

### **PART 6: ENROLLMENT MANAGEMENT**

#### Step 1: Find Student
- [ ] Type student name/ID in search box
- [ ] Autocomplete dropdown appears
- [ ] Select student from dropdown
- [ ] Student details show: Name, ID, Course, Year

#### Step 2: Load Subjects
- [ ] After selecting student, subjects list updates
- [ ] Shows available subjects for student's course/year
- [ ] Each subject has checkbox

#### Step 3: Select & Enroll
- [ ] Check boxes for subjects to enroll
- [ ] Set School Year (e.g., 2025-2026)
- [ ] Set Semester (1st or 2nd)
- [ ] Click "Confirm Enrollment"
- [ ] Verify success message
- [ ] Check appears in Enrolled Masterlist

#### Enrolled Masterlist Tab:
- [ ] Click "Enrolled Masterlist" tab
- [ ] Shows all enrolled students
- [ ] Search in masterlist → Filters enrolled students
- [ ] Click "View" button → Shows modal with enrolled subjects
- [ ] Modal displays: Subject name, Course, School Year, Semester, Status
- [ ] Click "Delete" → Removes enrollment

---

### **PART 7: SYSTEM-WIDE FEATURES**

#### Professional Design:
- [ ] Verify NO dark/black colors anywhere
- [ ] Color palette consistent: Green primary, cream paper background
- [ ] All buttons have shadows and hover effects
- [ ] All badges have proper colors
- [ ] Forms have clean styling with proper spacing
- [ ] Tables are professional with hover effects
- [ ] No emojis anywhere in error messages

#### Error Handling:
- [ ] All validation errors display professionally
- [ ] Error messages are clear and helpful
- [ ] No JavaScript errors in console
- [ ] AJAX calls handle errors gracefully

#### Performance:
- [ ] Page loads quickly
- [ ] No lag when filtering/searching
- [ ] Exports generate quickly
- [ ] Tables remain responsive with all data

#### Security:
- [ ] Cannot access `/mvc/app/` directory directly
- [ ] Cannot access `/mvc/messages/` directory directly
- [ ] Direct URL like `localhost/mvc/public/students` returns error
- [ ] All access through sidebar menu only

---

### **PART 8: DATA INTEGRITY TESTING**

#### Database Tests:
- [ ] Add new student → Verify in database
- [ ] Delete student → Verify removed from database
- [ ] Update student course → Verify FK relationship maintained
- [ ] No orphaned records after deletion
- [ ] Enrollment creation maintains referential integrity

#### Cross-Module Testing:
- [ ] Add course → Can select in Student form
- [ ] Delete course → Check if students still assigned (should handle gracefully)
- [ ] Add curriculum subject → Can enroll students to it
- [ ] Create student → Can enroll in subjects

---

### **PART 9: WORKFLOW SCENARIO TESTING**

#### Complete Workflow 1: Add New Student & Enroll
1. [ ] Go to Students page
2. [ ] Add new student (Juan Dela Cruz, BSIT, 1st Year)
3. [ ] Go to Enrollment
4. [ ] Search and select the new student
5. [ ] Load subjects for BSIT 1st Year
6. [ ] Select Programming 1 and Programming 2
7. [ ] Set year 2025-2026, 1st Sem
8. [ ] Confirm enrollment
9. [ ] Verify in masterlist

#### Complete Workflow 2: Filter & Export Data
1. [ ] Go to Students
2. [ ] Filter by Course = BSIT, Year = 1st Year
3. [ ] Export CSV
4. [ ] Verify only filtered students exported
5. [ ] Open CSV in Excel → Data correct

#### Complete Workflow 3: Dashboard Analysis
1. [ ] Add multiple students with different years/statuses
2. [ ] Go to Dashboard
3. [ ] Verify statistics updated (total students increased)
4. [ ] Check course breakdown shows all courses
5. [ ] Check year breakdown accurate
6. [ ] Verify enrollment rate calculated correctly

---

### **PART 10: EDGE CASES & ERROR SCENARIOS**

- [ ] Try to delete student with active enrollments → Handle gracefully
- [ ] Try to add duplicate student IDs → Verify prevention
- [ ] Submit empty form → Error shows
- [ ] Try special characters in name fields → Validation works
- [ ] Rapid clicks on Save button → No duplicate records
- [ ] Network disconnect during save → Error handled
- [ ] Very long names/addresses → Display properly without breaking layout
- [ ] Empty database → Show "No data" message gracefully

---

## Test Results Summary

| Component | Status | Notes |
|-----------|--------|-------|
| Navigation | ✅/❌ | |
| Dashboard | ✅/❌ | |
| Students CRUD | ✅/❌ | |
| Students Filtering | ✅/❌ | |
| Students Export | ✅/❌ | |
| Courses CRUD | ✅/❌ | |
| Courses Filtering | ✅/❌ | |
| Curriculum CRUD | ✅/❌ | |
| Curriculum Filtering | ✅/❌ | |
| Enrollment Workflow | ✅/❌ | |
| Data Integrity | ✅/❌ | |
| Security/Protection | ✅/❌ | |
| Professional Design | ✅/❌ | |
| Error Handling | ✅/❌ | |

---

## Notes for Testing:
- **Browsers Tested**: Chrome, Firefox, Safari, Edge
- **Database State**: Fresh import or after seeding
- **User Roles**: Currently no role restriction (can add later)
- **Performance Baseline**: Load time < 2 seconds, Filter time < 1 second

---

## How System Works (Technical Overview)

### Request Flow:
1. User accesses `localhost/mvc/public/?view=students`
2. `index.php` receives request with `view` parameter
3. Based on view, includes corresponding PHP file from `app/views/`
4. View file renders HTML with embedded JavaScript
5. JavaScript handles CRUD operations via AJAX calls
6. AJAX calls go to `/public/ajax/*_ajax.php` endpoints
7. AJAX endpoints use Controllers to access Models
8. Models use DbHelper to query database
9. Results returned as JSON to JavaScript
10. JavaScript updates DOM with new data

### Database Flow:
- Database → DbHelper (query execution)
- DbHelper → Model (business logic)
- Model → Controller (request handling)
- Controller → AJAX endpoint (JSON response)
- AJAX response → JavaScript (DOM update)

### MVC Structure:
```
app/
  ├── controllers/ → Handle requests, validate data
  ├── models/ → Database queries, business logic
  ├── views/ → HTML + inline JavaScript
  ├── core/ → Database, validators, helpers
  └── config/ → Database connection

public/
  ├── index.php → Entry point, routing
  ├── ajax/ → AJAX endpoints for CRUD
  └── assets/ → CSS, JS, images
```

---

## Next Steps After Testing:
- [ ] Document all bugs found
- [ ] Note any UX improvements needed
- [ ] Test on instructor's device
- [ ] Get approval for deployment
- [ ] Create user manual for end users
- [ ] Plan for future enhancements (authentication, audit logging, etc.)
