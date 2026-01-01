# PHP for Beginners: Build a Content Management System (CMS) from Scratch

This project is the result of completing the **"PHP for Beginners"** course by Dave Hollingworth on Udemy. During the course, a fully functional Content Management System (CMS) was developed using modern PHP and web development best practices.

## 🚀 About the Project

The project is a dynamic web application for publishing articles. The main goal was to learn the basics of PHP, work with MySQL databases, and transition to Object-Oriented Programming (OOP).

### Key Features:
- **Article Management:** Create, read, update, and delete (CRUD) publications.
- **Authentication:** Secure login system for administrators.
- **Image Management:** Upload and edit images for articles.
- **Categories:** Classify content into different topics.
- **Pagination:** User-friendly navigation through the article list.
- **Contact Form:** Send messages via PHPMailer (SMTP).
- **Security:** Protection against SQL injection (PDO), XSS attacks, and CSRF.

## 🛠 Tech Stack

- **Language:** PHP 8.4 (Strong Typing, OOP)
- **Database:** MySQL 8.4
- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript (jQuery for DateTimePicker and AJAX)
- **Tools:** Docker, PHPMailer, Composer

## 💻 Installation and Setup

It is recommended to use Docker for running the project. A modern development environment is prepared in the project root, replacing XAMPP/MAMP.

### Prerequisites:
- Docker and Docker Compose
- `make` utility (optional, for convenience)

### Run Instructions:

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd php-for-beginners
   ```

2. **Start the containers:**
   If you have `make` installed:
   ```bash
   make up
   ```
   Or directly via Docker Compose:
   ```bash
   docker-compose up -d
   ```

3. **Access the project:**
   - **Website:** [http://localhost](http://localhost)
   - **phpMyAdmin:** [http://localhost:8080](http://localhost:8080) (for database management)

4. **Initial Configuration:**
   Database connection settings are located in `cms/config.php`.

## 🗄 Database Schema

The CMS uses a relational database with the following main tables:

- **`article`**: Stores article content (id, title, content, published_at, image_file).
- **`category`**: Stores category names (id, name).
- **`article_category`**: A junction table for the many-to-many relationship between articles and categories.
- **`user`**: Stores administrator credentials (id, username, password).

## 🛠 Useful Commands (Makefile)

If you use `make`, the following commands are available:
- `make up` — Start all services.
- `make down` — Stop all services.
- `make restart` — Restart services.
- `make status` — Show container status.
- `make logs` — View logs from all services.
- `make shell-php` — Enter the PHP container shell.
- `make clean-all` — Remove containers, volumes, and images.

## 📚 Learning Objectives Covered

The project covers a wide range of topics essential for a modern PHP developer:

- **PHP Basics:** Variables, control structures, functions.
- **Data Handling:** Integrating PHP with MySQL, using the PDO extension for secure queries.
- **OOP (Object-Oriented Programming):** Classes, objects, properties, methods, inheritance, and Autoloading.
- **Web Security:** Password hashing, data validation, preventing common vulnerabilities.
- **Architecture:** Organizing code in a multi-page application with separation of logic and presentation.
- **Third-party Integration:** Working with Composer and libraries like PHPMailer.
- **AJAX:** Performing asynchronous server requests without page reloads.

## 📂 Project Structure

- `cms/` — Main application source code.
  - `admin/` — Administrator control panel.
  - `classes/` — Business logic (OOP classes: Article, User, Database, etc.).
  - `includes/` — Reusable code snippets (header, footer, initialization).
  - `uploads/` — Directory for uploaded images.
- `config/` — Configuration files for Apache and PHP.
- `docker/` — Dockerfile for environment setup.
- `Makefile` — Commands for quick development environment management.

---
*Course: [PHP for Beginners - Build a CMS from Scratch](https://www.udemy.com/course/php-for-beginners/)*
