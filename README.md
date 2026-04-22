# Edu-Stream: Academic Resource & Inventory Portal

A centralized management system for academic resources, designed as a robust solution for Web Technology practical requirements. This project demonstrates full CRUD operations, XML/XSLT data transformation, and session-based authentication.

## 🚀 Features
- **User Catalog:** Responsive grid view of books, notes, and lab manuals using CSS Flexbox.
- **Admin Dashboard:** Secure interface to Create, Read, and Delete inventory items.
- **Gatekeeper Authentication:** Session-based login system to protect administrative controls.
- **Static Data Integration:** Utilizes XML and XSLT to render departmental information, fulfilling syllabus requirements for non-database data exchange.
- **Client-Side Validation:** JavaScript-powered form checks to ensure data integrity.

## 🛠️ Tech Stack
- **Frontend:** HTML5, CSS3 (Modern UI with variables & Flexbox), JavaScript (ES6).
- **Backend:** PHP 7/8 (PDO for secure database interactions).
- **Database:** MariaDB / MySQL.
- **Data Exchange:** XML & XSLT.

## 📂 Project Structure
- `index.php`: The primary entry point for students to view resources.
- `admin.php`: The inventory management portal (Protected).
- `login.php`: Secure entry point for administrators.
- `logout.php`: Clears the administrative session.
- `db.php`: Centralized PDO database connection configuration.
- `database.sql`: Database schema and sample data.
- `departments.xml` & `departments.xsl`: XML data storage and its XSL transformation stylesheet.
- `departments.php`: PHP wrapper for server-side XSLT processing.
- `style.css`: Unified styling for the entire portal.
- `script.js`: Validation logic for administrative forms.

## ⚙️ Setup Instructions

### 1. Database Configuration
1. Open your MySQL management tool (e.g., phpMyAdmin).
2. Create a new database named `edu_stream`.
3. Import the `database.sql` file provided in the project root.

### 2. Server Deployment
1. Copy the project folder to your local server's root directory:
   - **XAMPP:** `htdocs/wt/`
   - **WAMP:** `www/wt/`
2. Start the **Apache** and **MySQL** services from your control panel.

### 3. Accessing the Portal
- **User View:** `http://localhost/wt/index.php`
- **Admin Credentials:**
  - **Username:** `admin`
  - **Password:** `admin123`

## 📝 Practical Mapping (Syllabus Alignment)
| Feature | Technology | Practical Objective |
| :--- | :--- | :--- |
| UI/UX | HTML5 / CSS3 Flexbox | Responsive Layouts & Tables |
| Data Storage | MySQL / PHP PDO | Relational CRUD Operations |
| Data Exchange | XML / XSLT | Static Data Transformation |
| Logic/Security | PHP Sessions | State Management & Auth |
| Validation | JavaScript | Client-side Error Handling |

---
**Edu-Stream** - Developed for Academic Excellence.
