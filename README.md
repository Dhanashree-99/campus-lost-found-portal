# Campus Lost & Found Portal

A simple full-stack web application to report, track, filter, and manage lost and found campus items using a **PHP REST API**, **JSON**, and **MySQL**.

## Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript (ES6+ Fetch API)
- **Backend:** PHP (REST API returning JSON)
- **Database:** MySQL / MariaDB
- **Version Control:** Git & GitHub
- **Local Server:** XAMPP (Apache + MySQL)

## Features
- Submit a new lost or found item report (`POST`)
- View and filter reports by type: All / Lost / Found (`GET`)
- Update item status: Open / Claimed / Returned (`PUT`)
- Delete resolved or unwanted reports (`DELETE`)
- XSS protection (`sanitize` in JS) and SQL Injection protection (prepared statements in PHP)

## Folder Structure
```text
lost-found-portal/
├── api/
│   ├── db.php              # MySQL database connection
│   └── items.php           # REST API (GET, POST, PUT, DELETE)
├── css/
│   └── style.css           # Responsive CSS3 styling
├── js/
│   └── app.js              # Fetch API & dynamic DOM rendering
├── sql/
│   └── schema.sql          # Database and table schema
├── .gitignore
├── README.md
└── index.html              # Semantic HTML5 UI
