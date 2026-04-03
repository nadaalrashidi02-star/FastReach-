# 🚀 FastReach

> **FastReach** is a smart web platform designed for university students to buy/sell books, rent lockers, join clubs, and stay updated with university news — all in one place.

---

## 📌 About The Project

FastReach simplifies student life by bringing essential campus services into a single, easy-to-use web platform. Instead of searching across multiple websites or notice boards, students can manage everything they need right here.

### ✨ Key Features

- 📚 **Book Marketplace** — Buy and sell used books with fellow students
- 🔒 **Locker Rental** — Browse and rent available lockers on campus
- 🎯 **Clubs & Activities** — Discover and join student clubs
- 🛒 **Shopping Cart** — Seamless cart experience for book purchases
- 📰 **University News** — Stay updated with the latest campus announcements
- 🛠️ **Admin Dashboard** — Manage platform content and users

---

## 🗂️ Project Structure

```
FastReach/
├── Admin/          # Admin dashboard & management panel
├── Books/          # Book listing, buy & sell functionality
├── cart/           # Shopping cart module
├── clubs/          # Clubs discovery and registration
├── home/           # Homepage and navigation
├── locker/         # Locker rental module
├── include/        # Shared components (header, footer, DB connection)
└── images/         # Static assets and images
```

---

## 🛠️ Built With

- **HTML5 / CSS3** — Frontend structure and styling
- **PHP** — Backend server-side logic
- **MySQL** — Database management
- **JavaScript** — Interactive UI elements

---

## ⚙️ Getting Started

### Prerequisites

Make sure you have the following installed:

- [XAMPP](https://www.apachefriends.org/) or any local server (Apache + MySQL + PHP)
- A web browser

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/norahalanziii/FastReach.git
   ```

2. **Extract the ZIP files** inside each folder into your server's root directory (e.g., `htdocs` for XAMPP)

3. **Import the database**
   - Open **phpMyAdmin**
   - Create a new database named `fastreach`
   - Import the provided SQL file

4. **Configure the database connection**
   - Navigate to the `include/` folder
   - Update your database credentials in the config file:
     ```php
     $host = "localhost";
     $user = "root";
     $password = "";
     $database = "fastreach";
     ```

5. **Run the project**
   - Start Apache and MySQL from XAMPP
   - Open your browser and go to:
     ```
     http://localhost/FastReach/home
     ```

---

## 📄 License

This project was developed as part of a university course project.

---

<p align="center">Made with ❤️ for students, by students</p>
