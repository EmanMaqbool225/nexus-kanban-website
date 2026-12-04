# Nexus Kanban — Collaborative Project and Task Board

A full-stack Kanban project management and workflow tracking web application built with PHP and MySQL, enabling teams to organize boards, move tasks across workflow columns, assign priorities and deadlines, and track progress in real time.

## Live Demo

https://eman-pro.alwaysdata.net/nexus-kanban/

## Key Features and Pages

- `index.php`: Landing page showcasing the Kanban workspace, productivity highlights, and quick access to boards.
- `board.php` / `boards.php`: Interactive drag-and-drop Kanban task boards with customizable status columns (To Do, In Progress, Review, Done), priority badges, and due dates.
- `projects.php`: Workspace overview for managing multiple project boards, team members, and task completion progress.
- `login.php` and `register.php`: User authentication portal with a ready-to-use demo workspace account.
- `admin/login.php`: Private administration panel for managing users, boards, and system settings.

## Local Setup (XAMPP)

1. Move the `nexus-kanban` folder into `C:\xampp\htdocs\nexus-kanban`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/nexus-kanban/` in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- Demo Account: Use the demo login option on the sign-in page or sign in with `demo@nexus-kanban.io` / `demo1234`.
- Admin Panel: Open `http://localhost/nexus-kanban/admin/login.php` and sign in with `admin` / `admin123`.

## Deployment on AlwaysData

- Live URL: https://eman-pro.alwaysdata.net/nexus-kanban/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.
