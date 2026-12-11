# StudentHub

Student Projects Showcase Website

## Overview

StudentHub is a web-based platform designed to help university students showcase, discover, and manage their academic projects in a centralized environment.

The platform enables students to publish their projects, upload images, share project details, and explore projects across different technical categories.

## Features

- User registration and authentication
- Student dashboard
- Create, edit, and delete projects
- Project search and category filtering
- Project image uploads
- Project details and team information
- GitHub repository links
- Responsive user interface
- Password hashing and access control
- Input validation and CSRF protection

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | User interface and styling |
| PHP | Backend development |
| PDO | Database connectivity |
| MySQL / MariaDB | Database management |
| Apache | Local web server |
| XAMPP | Development environment |

## System Architecture

The system follows a logical three-layer architecture:

- Presentation Layer: HTML and CSS
- Application Layer: PHP and PDO
- Data Layer: MySQL / MariaDB

## Screenshots

### Homepage

![Homepage](screenshots/homepage.png)

### Student Dashboard

![Student Dashboard](screenshots/dashboard.png)

## Installation

1. Clone or download this repository.
2. Place the project folder inside the XAMPP htdocs directory.
3. Rename the folder to studenthub if necessary.
4. Start Apache and MySQL.
5. Open phpMyAdmin.
6. Import the database.sql file.
7. Configure the database connection in config.php if required.
8. Open the following URL in your browser:

http://localhost/studenthub/

## Requirements

- XAMPP
- PHP with PDO MySQL and Fileinfo
- MySQL or MariaDB
- Modern web browser
- Writable uploads directory

## Project Management

The project applies several project management concepts:

- Project Scope Management
- Work Breakdown Structure (WBS)
- Baseline Gantt Chart
- Critical Path Method (CPM)
- Resource Management
- Risk Management
- Cost Estimation
- System Testing

## Project Documentation

- [Project Management Report](docs/Project_Management_Report.pdf)
- [Baseline Gantt Chart](docs/Baseline_Gantt.xlsx)

## Future Improvements

- University authentication integration
- Project ratings and comments
- Administrator moderation
- Student collaboration features
- Notifications
- Online deployment

## Author

**Meshari Mohammed Ibrahim Alnashri**

Computer Science Student

Umm Al-Qura University

## Project Status

Academic prototype for local development and educational purposes.