# Contact Manager (PHP OOP & MVC — Homework 11)

A refactored version of the Homework 10 Contact Manager built using **Object-Oriented Programming (OOP)**, the **MVC (Model-View-Controller)** architectural pattern, a **Singleton PDO Database** class, a **Front Controller + Router**, and **`spl_autoload_register()`**.

---

## Folder Structure

```text
contact_manager/
├── public/
│   ├── index.php                  # Front controller (entry point, autoloading, routing)
│   ├── .htaccess                  # Optional clean URL rewriting for Apache
│   └── css/
│       └── style.css              # Responsive stylesheet
├── app/
│   ├── core/
│   │   ├── Database.php           # Singleton PDO connection manager
│   │   └── Router.php             # URL/route parser and dispatcher
│   ├── controllers/
│   │   └── ContactController.php  # Handles CRUD logic, validation, flash messages
│   ├── models/
│   │   ├── Model.php              # Abstract base model with shared PDO instance
│   │   └── ContactModel.php       # Prepared-statement CRUD & search queries
│   └── views/
│       ├── layout.php             # Shared HTML header, nav, flash banner, footer
│       └── contacts/
│           ├── index.php          # Contact list, search bar, sortable table
│           ├── create.php         # Add contact form
│           ├── edit.php           # Edit contact form
│           ├── delete.php         # Delete confirmation page
│           └── not_found.php      # 404 / contact not found view
├── config/
│   └── database.php               # Database credentials
├── setup.sql                      # Database schema & sample data
└── README.md
```

---

## Setup & Running Instructions

1. **Copy project to web root**
   - Place the `contact_manager/` folder inside your XAMPP/Laragon web root:
     - Windows (XAMPP): `C:\xampp\htdocs\INS3064\contact_manager\`
     - macOS (XAMPP): `/Applications/XAMPP/xamppfiles/htdocs/INS3064/contact_manager/`

2. **Configure database credentials**
   - Open `config/database.php` and update `user` / `pass` if your local MySQL differs from `root` / `""`.

3. **Import the database (if not already created in Homework 10)**
   - Start **Apache** and **MySQL** in XAMPP Control Panel.
   - Open `http://localhost/phpmyadmin`, go to **Import**, choose `setup.sql`, and click **Import**.

4. **Run in browser**
   - Open: `http://localhost/INS3064/contact_manager/public/`
   - (Alternative with PHP built-in server: run `php -S localhost:8000 -t public` inside `contact_manager/` and visit `http://localhost:8000/`).

---

## Architecture Overview

- **Front Controller (`public/index.php`)**: Single entry point that starts the session, registers `spl_autoload_register()` to map `App\*` namespaces to `app/`, registers routes, and invokes `$router->dispatch()`.
- **Router (`App\Core\Router`)**: Reads `$_GET['route']` (or `$_SERVER['REQUEST_URI']` for clean URLs) and dispatches the request to the corresponding `ContactController` method.
- **Database Singleton (`App\Core\Database`)**: Guarantees only one PDO instance exists per request (`Database::getInstance()->getConnection()`).
- **Models (`App\Models\Model`, `App\Models\ContactModel`)**: `Model` is an abstract base class injecting the PDO connection via `protected PDO $db`. `ContactModel` extends `Model` and encapsulates all prepared-statement SQL queries.
- **Controller (`App\Controllers\ContactController`)**: Handles `index()`, `create()`, `store()`, `edit()`, `update()`, and `delete()`, performs server-side validation, manages session flash messages, and renders views inside `layout.php`.
- **Views (`app/views/`)**: Pure presentation templates escaping all output with `htmlspecialchars()` (`e()`).

---

## Supported Routes

| Route | Alias | HTTP Method | Controller Action | Description |
| :--- | :--- | :--- | :--- | :--- |
| `/` | `/contacts` | GET | `ContactController::index()` | List, search, and sort contacts |
| `/create` | `/contacts/create` | GET | `ContactController::create()` | Show Add Contact form |
| `/store` | `/contacts/store` | POST | `ContactController::store()` | Validate & insert new contact |
| `/edit?id=X` | `/contacts/edit?id=X` | GET | `ContactController::edit()` | Show Edit Contact form |
| `/update` | `/contacts/update` | POST | `ContactController::update()` | Validate & update contact |
| `/delete?id=X` | `/contacts/delete?id=X` | GET / POST | `ContactController::delete()` | Confirm (GET) & delete (POST) |
