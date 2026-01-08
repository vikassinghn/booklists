# BookLists 📚

BookLists is a simple and clean **CRUD application** built using **Laravel, Livewire, Tailwind CSS, and Vue.js**.  
The project demonstrates how to manage books with real-time interactions and a responsive UI.

---

## ✨ Features

- Create new books
- View book list
- Update existing books
- Delete books with confirmation
- Live search functionality
- Reusable Livewire components
- Responsive UI using Tailwind CSS

---

## 🛠 Tech Stack

- **Backend:** Laravel
- **Frontend:** Livewire, Vue.js
- **Styling:** Tailwind CSS
- **Database:** MySQL

---

## 📂 Project Structure (Highlights)

app/Livewire/
├── BookList.php
├── BookTable.php
├── CreateBook.php
├── PageHeader.php
└── Common/
└── CustomTable.php
---

## 🚀 Installation & Setup

1. Clone the repository
   ```bash
   git clone https://github.com/vikassinghn/booklists.git

2. Navigate into the project directory
   ```bash
   cd booklists
3. Install backend dependencies
    ```bash
   composer install
4. Install frontend dependencies
   ```bash
   npm install
   npm run dev
5. Environment setup
   ```bash
    cp .env.example .env
    php artisan key:generate
6. Configure database in .env and run migrations
   ```bash
   php artisan migrate
7. Start the development server
   ```bash
   php artisan serve

📌 Purpose of This Project

This project was created to:
    1. Practice Laravel Livewire for reactive UI development
    2. Understand CRUD operations in a real-world structure
    3. Combine Livewire and Vue.js in a Laravel application
    4. Build a presentable project for portfolio and interviews
    
