# 📚 Used Books Marketplace

A web-based platform for buying and selling used books, allowing sellers to list their pre-owned books and enabling buyers to browse, search, and directly contact sellers.

---

## 🚀 About the Project

This project was developed as a practical solution to connect book lovers. Anyone who has books they no longer need can list them for sale, while buyers can find great books at reasonable prices.

### Project Lifecycle:

1. **The Seller:** Registers/Logs in, then lists a book by uploading details such as title, author, price, description, cover image, and category.
2. **The Buyer:** Browses the marketplace, searches for specific books, and views details. To purchase, the buyer clicks **Contact Seller** to view the seller's phone or WhatsApp number for direct communication.
3. **Completing the Sale:** Once the book is sold, the seller updates its status to **Mark as Sold**, hiding it from the general marketplace.

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.2+ & Laravel 10/11
- **Frontend:** Blade Templates & Bootstrap 5
- **Authentication:** Laravel Breeze
- **Database:** MySQL

---

## ✨ Core Features

- [x] **User Authentication:** Complete registration, login, profile editing, and secure account deletion.
- [x] **Book Management (CRUD):** Add, edit, view, and delete books (Restricted to the owner of the book only).
- [x] **Search & Pagination:** Advanced search by book title or author with clean pagination.
- [x] **Status Control:** Mark books as "Sold" to hide them from the listings.
- [x] **Image Upload:** Dynamic cover image uploads securely linked via Laravel Storage.

---

## 💻 Installation Guide

Follow these steps to run the project locally on your machine:

### 1. Clone the Project

````bash
git clone <your-repository-url>
cd "Used Books Marketplace"
إليكِ ملف الـ README.md مكتوباً بالكامل باللغة الإنجليزية وبصيغة احترافية جداً لتستعرضي بها مشروعك:

Markdown
# 📚 Used Books Marketplace

A web-based platform for buying and selling used books, allowing sellers to list their pre-owned books and enabling buyers to browse, search, and directly contact sellers.

---

## 🚀 About the Project

This project was developed as a practical solution to connect book lovers. Anyone who has books they no longer need can list them for sale, while buyers can find great books at reasonable prices.

### Project Lifecycle:
1. **The Seller:** Registers/Logs in, then lists a book by uploading details such as title, author, price, description, cover image, and category.
2. **The Buyer:** Browses the marketplace, searches for specific books, and views details. To purchase, the buyer clicks **Contact Seller** to view the seller's phone or WhatsApp number for direct communication.
3. **Completing the Sale:** Once the book is sold, the seller updates its status to **Mark as Sold**, hiding it from the general marketplace.

---

## 🛠️ Tech Stack

* **Backend:** PHP 8.2+ & Laravel 10/11
* **Frontend:** Blade Templates & Bootstrap 5
* **Authentication:** Laravel Breeze
* **Database:** MySQL

---

## ✨ Core Features

- [x] **User Authentication:** Complete registration, login, profile editing, and secure account deletion.
- [x] **Book Management (CRUD):** Add, edit, view, and delete books (Restricted to the owner of the book only).
- [x] **Search & Pagination:** Advanced search by book title or author with clean pagination.
- [x] **Status Control:** Mark books as "Sold" to hide them from the listings.
- [x] **Image Upload:** Dynamic cover image uploads securely linked via Laravel Storage.

---

## 💻 Installation Guide

Follow these steps to run the project locally on your machine:

### 1. Clone the Project
```bash
git clone <your-repository-url>
cd "Used Books Marketplace"
2. Install Dependencies
composer install
3. Setup Environment Variables
cp .env.example .env
4. Generate Security Key
php artisan key:generate
5. Run Migrations & Seeders
php artisan migrate:fresh --seed
6. Link Storage Folder
php artisan storage:link
7. Start the Local Server
php artisan serve
Now, visit the project in your browser: http://127.0.0.1:8000/books
Test Account
You can use the following credentials to log in and test all features immediately:

Email: samaa@example.com

Password: 12345678
````
