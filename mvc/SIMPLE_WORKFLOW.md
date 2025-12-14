# How the System Works - Simple Workflow Guide

## **🎯 Basic Workflow (Step by Step)**

---

## **STEP 1: Add Students**
```
Dashboard → Click "Students" → Click "Add Student"
→ Fill in details (Name, Course, Year, Address, etc.)
→ Click Save
→ Student appears in table
```

**What you enter:**
- First Name, Last Name, Middle Name (optional)
- Course (BSIT, BSCS, BSIS)
- Year Level (1st, 2nd, 3rd, 4th)
- Phone, Address
- Status (Active, Graduated, Dropped, Inactive)

**Result:** Student data saved in database

---

## **STEP 2: Add Courses (Already done)**
```
Already have 3 courses:
- BSIT (Bachelor of Science in IT)
- BSCS (Bachelor of Science in Computer Science)
- BSIS (Bachelor of Science in Info Systems)
```

**If you need to add more:**
```
Dashboard → Click "Courses" → Click "Add Course"
→ Enter Course Code + Description + Department
→ Click Save
```

---

## **STEP 3: Add Curriculum (Subjects)**
```
Dashboard → Click "Curriculum" → Click "Add Subject"
→ Enter Subject Name (e.g., Programming 1)
→ Select Course (e.g., BSIT)
→ Select Year Level (e.g., 1st Year)
→ Select Semester (1st Sem or 2nd Sem)
→ Click Save
→ Subject appears in table
```

**Already have subjects:**
- Programming 1 (BSIT, 1st Year, 1st Sem)
- Programming 2 (BSIT, 1st Year, 2nd Sem)
- Web Development (BSIT, 2nd Year, 1st Sem)
- Database Management (BSIT, 2nd Year, 2nd Sem)
- Data Structures (BSCS, 1st Year, 2nd Sem)
- Algorithms (BSCS, 2nd Year, 1st Sem)

---

## **STEP 4: Enroll Students in Subjects**
```
Dashboard → Click "Enrollment"
```

### **How to Enroll:**

**A) Search for Student:**
```
Type student name or ID in search box
→ Dropdown shows matching students
→ Click on student to select
→ Student details appear (Name, Course, Year)
```

**B) Load Available Subjects:**
```
After selecting student, system automatically shows:
- All subjects for that student's course/year
- Example: If student is BSIT 1st Year
  → Shows: Programming 1, Programming 2
```

**C) Select Subjects to Enroll:**
```
Check the boxes next to subjects you want to enroll
→ Enter School Year (e.g., 2025-2026)
→ Enter Semester (1st Sem or 2nd Sem)
→ Click "Confirm Enrollment"
→ Success! Student enrolled in subjects
```

**D) View Enrollments:**
```
Click "Enrolled Masterlist" tab
→ Shows all enrolled students
→ Click "View" to see what subjects they're enrolled in
```

---

## **🔄 Complete Example Workflow**

### **Scenario: Enroll Juan Dela Cruz in his courses**

```
STEP 1: Add Student
├─ Dashboard → Students → Add Student
├─ Name: Juan Dela Cruz
├─ Course: BSIT
├─ Year: 1st Year
└─ Save

STEP 2: System automatically has subjects
├─ Programming 1 (BSIT, 1st Year, 1st Sem)
├─ Programming 2 (BSIT, 1st Year, 2nd Sem)
└─ Already in database

STEP 3: Enroll the student
├─ Enrollment → Search "Juan Dela Cruz"
├─ Select Juan from dropdown
├─ Shows: Juan Dela Cruz | BSIT | 1st Year
├─ System loads subjects: Programming 1, Programming 2
├─ Check both subjects
├─ Enter: School Year 2025-2026, 1st Sem
├─ Click Confirm Enrollment
└─ Success!

STEP 4: View Enrollment
├─ Click "Enrolled Masterlist" tab
├─ Search "Juan"
├─ Shows: Juan is enrolled
├─ Click "View" → Shows: Programming 1
└─ Enrollment complete!
```

---

## **📊 Dashboard Explained**

After you add students/courses/subjects, Dashboard shows:

```
┌─────────────────────────────────────┐
│ DASHBOARD STATISTICS                │
├─────────────────────────────────────┤
│                                     │
│  Total Students    Total Courses    │
│       3                  3          │
│                                     │
│  Active Subjects   Enrollment Rate  │
│       6                 100%        │
│                                     │
├─────────────────────────────────────┤
│  Students by Course:                │
│  - BSIT: 2 students (67%)           │
│  - BSCS: 1 student (33%)            │
│                                     │
│  Students by Year Level:            │
│  - 1st Year: 2 students (67%)       │
│  - 2nd Year: 1 student (33%)        │
│                                     │
│  Recently Added Students:           │
│  - Juan Dela Cruz | BSIT | Active   │
│  - Maria Clara | BSCS | Active      │
│                                     │
└─────────────────────────────────────┘
```

---

## **🔍 Search & Filter Features**

### **Searching:**
```
Just type in any search box → Results filter automatically
Example: Type "Juan" → Shows only Juan's records
```

### **Advanced Filters:**
```
Click "Filters" button → Opens filter panel

STUDENTS:
├─ Filter by Course (BSIT, BSCS, BSIS)
├─ Filter by Year Level (1st-4th Year)
└─ Filter by Status (Active, Graduated, Dropped)

COURSES:
└─ Filter by Department (COE, COS, COB)

CURRICULUM:
├─ Filter by Course
├─ Filter by Year Level
└─ Filter by Semester (1st Sem, 2nd Sem)
```

---

## **📥 Export to Excel**

```
Any page → Click "CSV" button → File downloads
→ Open in Excel/Google Sheets
→ All data exports as spreadsheet

Exported data includes everything you filtered:
- Students Export: Names, Course, Year, Phone, Status
- Courses Export: Code, Description, Department
- Curriculum Export: Subject, Course, Year/Sem
```

---

## **✏️ Edit & Delete**

### **Edit:**
```
Any table → Click pencil icon (Edit button)
→ Modal opens with pre-filled data
→ Change what you want
→ Click Save
→ Data updated immediately
```

### **Delete:**
```
Any table → Click trash icon (Delete button)
→ Record removed from database
→ Disappears from table
```

---

## **⚠️ Validation (Smart Error Prevention)**

System prevents bad data:

```
❌ Can't enter "123" in Name field (names must be letters)
❌ Can't leave required fields empty
❌ Can't enter invalid phone format
❌ Can't enter address less than 5 characters
❌ Can't skip selecting a course

✅ System shows clear error messages
✅ No data is saved until everything is correct
✅ Error message says exactly what's wrong
```

---

## **🔐 Security (Hidden Structure)**

```
✅ Can access: localhost/mvc/public/ (only entry point)
❌ Cannot access: localhost/mvc/public/students (blocked)
❌ Cannot see /app/ folder (hidden)
❌ Cannot see /messages/ folder (hidden)

Everything goes through the sidebar menu only!
```

---

## **🎨 Professional Design**

```
Features:
✅ Clean green color scheme (no dark/black colors)
✅ Smooth animations and hover effects
✅ Color-coded badges for status
✅ Professional shadows and spacing
✅ Works on all screen sizes
✅ No emoji errors
✅ Fast loading
```

---

## **💾 Database Behind the Scenes**

You don't need to touch the database. System handles:

```
When you Add Student:
├─ Database creates new row in students table
└─ Automatically assigns ID

When you Add Course:
├─ Creates row in courses table
└─ Automatically links to department

When you Enroll Student:
├─ Creates row in enrollments table
├─ Links student to curriculum subject
├─ Saves school year and semester
└─ Stores enrollment status

When you Delete:
├─ Removes that record from database
└─ Doesn't break other related data
```

---

## **🚀 Quick Start Path**

### **If starting from scratch:**

```
1. Start at: http://localhost/mvc/public/

2. Go to Dashboard
   → See empty statistics

3. Go to Students
   → Add Student 1: Juan, BSIT, 1st Year
   → Add Student 2: Maria, BSCS, 2nd Year
   → Add Student 3: Pedro, BSIS, 3rd Year

4. Go to Curriculum (subjects already there)
   → Just view existing subjects

5. Go to Enrollment
   → Enroll Juan in Programming 1 & 2
   → Enroll Maria in Data Structures
   → Enroll Pedro in another subject

6. Go back to Dashboard
   → Now shows statistics!
   → Shows student breakdown
   → Shows enrollment info

7. Try Filters & Export
   → Filter by course
   → Export to CSV
   → Open in Excel
```

---

## **📱 That's Basically It!**

### **The flow is simple:**

```
1. Add Students
   ↓
2. View Existing Courses & Subjects (already there)
   ↓
3. Enroll Students in Subjects
   ↓
4. Dashboard shows Statistics
   ↓
5. Use Search/Filter/Export as needed
```

**No complicated steps. Just straightforward data entry and management!** ✅

---

## **Questions?**

- **"How do I change a student's status?"** → Edit student → Change status dropdown → Save
- **"Can I delete a student?"** → Yes, click delete button
- **"What if I make a mistake?"** → Edit it → Or delete and add again
- **"Will it break something?"** → No, system handles everything safely
- **"How do I see all data?"** → Go to each page (Students/Courses/Curriculum/Enrollment)
- **"Can I export everything?"** → Yes, click CSV on any page

---

**Go test it now! Start with adding a few students and enrolling them. Everything else will make sense!** 🎯
