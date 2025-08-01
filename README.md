# Employee Task Management System (ETMS)

A web-based application for managing employees and their tasks, built with PHP and a responsive Bootstrap-based frontend.

---

## Features

- User authentication and secure login
- Employee management (add, edit, delete employees)
- Task assignment, tracking, and management
- Responsive user interface

---

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (includes Apache, PHP, and MySQL/MariaDB)

### Installation and Setup

1. **Clone or Download this repository:**
    - Place the project folder (e.g. `ETMS`) inside your XAMPP web root:  
      `C:\xampp\htdocs\ETMS`

2. **Start XAMPP:**
    - Open the XAMPP Control Panel
    - Start the **Apache** and **MySQL** modules

3. **Database Setup:**
    - Open [phpMyAdmin](http://localhost/phpmyadmin) in your browser
    - Create a new database called **task**
    - Import the SQL schema:
        1. Click on the **task** database.
        2. Go to the **Import** tab.
        3. Select the provided `task.sql` file from this repo and import it.

4. **Configure the database connection (if needed):**
    - Open your PHP config file (e.g., `config.php` or wherever you store credentials)
    - Make sure the database name is set to `task`, and update the username/password if necessary (default XAMPP is usually `root` / no password).

5. **Access the application:**
    - Open your browser and go to:  
      `http://localhost/ETMS/`

---

## Default Login Credentials

You can use the following default accounts to log in after installation:

**Admin account**
- **Username:** `admin`
- **Password:** `admin123`

**Employee account**
- **Username:** `emp`
- **Password:** `emp123`

> _You can add more users or change these credentials later via the admin panel or directly in the database._

---

## Usage

- Login with the credentials above.
- Use the dashboard to manage employees and their assigned tasks.

---

## Credits / Acknowledgements

- The frontend design was **adapted from the open source [SB Admin 2](https://startbootstrap.com/theme/sb-admin-2) Bootstrap template by Start Bootstrap (MIT License)**.
- All backend code (PHP), project logic, and specific features were developed by 
**[Pranav Patil]**.
 


