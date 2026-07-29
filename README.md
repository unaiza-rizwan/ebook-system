# 📚 E-Book System

### A Full-Stack PHP & MySQL E-Book Platform

![PHP](https://img.shields.io/badge/-PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/-MySQL-005C84?style=flat-square&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/-HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/-CSS3-1572B6?style=flat-square&logo=css3)
![XAMPP](https://img.shields.io/badge/-XAMPP-FB7A24?style=flat-square&logo=xampp&logoColor=white)

---

## 📖 About The Project

**E-Book System** is a dynamic, database-driven web application built with PHP and MySQL. It allows users to browse, purchase, and download e-books, participate in writing competitions, and manage their orders — all through a clean user interface and a fully functional admin panel.

> 💡 Runs locally via XAMPP — PHP backend with MySQL database and PHPMailer for email support.

---

## 📸 Screenshots

<!--
Yahan apni screenshots lagayein:
1. Repo mein "screenshots" naam ka naya folder banayein
2. Har page ka screenshot upload karein (home, books, cart, admin panel waghera)
3. Neeche diye gaye har (screenshots/xxx.png) ko apni image ke naam se replace karein
-->

| Homepage | Browse Books |
|---|---|
| <img width="1826" height="778" alt="image" src="https://github.com/user-attachments/assets/7d7cf038-a9f0-434d-9064-8b8eb7860df0" />| 

|<img width="888" height="768" alt="image" src="https://github.com/user-attachments/assets/84cae610-4511-4e1c-91b6-e0f9ee1cafd1" />
 |

| Cart & Checkout | User Dashboard |
|---|---|---|
| <img width="1499" height="567" alt="image" src="https://github.com/user-attachments/assets/0f3a6887-a707-4ec5-b661-7ebe42f2e793" />
 <img width="920" height="810" alt="image" src="https://github.com/user-attachments/assets/7dc98e4a-3e16-4073-bfd7-73bc30a70676" />|
 |<img width="1900" height="666" alt="image" src="https://github.com/user-attachments/assets/e574c5b7-602d-462a-bb04-ee70d2407251" />
|

| Admin Panel |
|---|
| <img width="1882" height="764" alt="image" src="https://github.com/user-attachments/assets/deb6dd55-442f-4b43-9a0a-679534e26e01" />
 |

---

## ✨ Features

### 👤 User Side

- 📝 **Register & Login** — secure user authentication system
- 📚 **Browse Books** — explore available e-books with detail pages
- 🛒 **Cart & Checkout** — add books to cart and complete purchases
- 📥 **Download Books** — download purchased e-books directly
- 🏆 **Competitions** — participate in essay/writing competitions with a timer
- 📋 **User Dashboard** — view profile and activity
- 📦 **View Orders** — track purchase history
- 📬 **Contact Page** — reach out via contact form
- ℹ️ **About Page** — learn about the platform

### 🛠️ Admin Side

- Full admin panel under `/admin` for managing books, users, orders, and competition entries

### 📧 Email Support

- PHPMailer integration for sending transactional emails (registration, orders, etc.)

---

## 📁 Project Structure

```
ebook-system/
│
├── index.php                  # Homepage — featured books
├── books.php                  # Browse all books
├── book_detail.php            # Individual book detail page
├── add_to_cart.php            # Add book to cart
├── cart.php                   # View shopping cart
├── checkout.php               # Checkout and payment
├── download_book.php          # Download purchased e-book
├── view_orders.php            # User order history
├── user_dashboard.php         # User profile & dashboard
├── competitions.php           # Writing competitions listing
├── essay_timer_submit.php     # Timed essay submission
├── submit_entry.php           # Competition entry handler
├── contact.php                # Contact form page
├── about.php                  # About page
├── login.php                  # User login
├── register.php               # User registration
├── logout.php                 # Session logout
├── db_config.php              # Database connection config
├── ebook_system.sql           # MySQL database schema & seed data
│
├── screenshots/                # Project screenshots (add your own here)
├── PHPMailer/                 # PHPMailer library for emails
├── admin/                     # Admin panel (manage books, users, orders)
└── uploads/                   # Uploaded book files and cover images
```

---

## 🛠️ Tech Stack

| Technology       | Purpose                                             |
| ---------------- | ----------------------------------------------------|
| **PHP**          | Server-side logic, routing, and session management  |
| **MySQL**        | Database for users, books, orders, and competitions |
| **HTML5 & CSS3** | Frontend structure and styling                       |
| **PHPMailer**    | Email notifications for users                        |
| **XAMPP**        | Local development server (Apache + MySQL + PHP)      |

---

## 🗄️ Database Setup

1. Open **phpMyAdmin** at `http://localhost/phpmyadmin`
2. Create a new database named `ebook_system`
3. Click **Import** and select `ebook_system.sql`
4. The schema and sample data will be loaded automatically ✅

---

## 🚀 Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) installed (Apache + MySQL + PHP)

### Installation

```
# 1. Clone the repository
git clone https://github.com/unaiza-rizwan/ebook-system.git

# 2. Move the project to your XAMPP htdocs folder
# Windows: C:/xampp/htdocs/ebook-system
# macOS:   /Applications/XAMPP/htdocs/ebook-system

# 3. Start Apache and MySQL from the XAMPP Control Panel

# 4. Import the database (see Database Setup above)

# 5. Open your browser and visit:
http://localhost/ebook-system/index.php
```

### Database Configuration

Open `db_config.php` and update your credentials if needed:

```
$host     = "localhost";
$username = "root";
$password = "";          // default XAMPP password is empty
$database = "ebook_system";
```

---

## 🔐 Admin Panel

Access the admin panel at:

```
http://localhost/ebook-system/admin/
```

Use your admin credentials set up during database import.

---

## 👩‍💻 Author

**Unaiza Rizwan Ali**
Frontend & Backend Developer (Entry Level) | Software Engineering Student at Aptech (2027)

📧 unaizaali888@gmail.com
🌍 Karachi, Pakistan
🐙 [GitHub Profile](https://github.com/unaiza-rizwan)

---

## 📄 License

This project is open source and available for educational and portfolio purposes.

---

*Built with ❤️ as a full-stack portfolio project — demonstrating PHP, MySQL, authentication, and e-commerce logic.*
