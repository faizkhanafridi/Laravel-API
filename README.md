# 🚀 Laravel Product & Category API

A RESTful API built with Laravel for managing products and categories with authentication support and image uploads. This API is designed to be easily integrated with frontend frameworks like React.

---

## 📌 Features

* 🔐 Authentication (Login / Register)
* 📦 Product CRUD (Create, Read, Update, Delete)
* 🗂️ Category CRUD
* 🖼️ Image Upload Support
* 🔗 API Ready for React or any other Frontend
* 📄 FormData handling for file uploads

---

## 🛠️ Tech Stack

* Laravel
* MySQL
* PHP
* REST API

---

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/faizkhanafridi/Laravel-API
```

### 2. Install dependencies

```bash
composer install
```

### 3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure database

Update `.env` file:

```
DB_DATABASE=sanctumapi
DB_USERNAME=root
DB_PASSWORD=    
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Start server

```bash
php artisan serve
```

---

## 📡 API Endpoints

### 🔐 Auth

* POST `/api/register`
* POST `/api/login`

### 📦 Products

* GET `/api/products`
* POST `/api/products`
* GET `/api/products/{id}`
* POST `/api/products/{id}` (update)
* DELETE `/api/products/{id}`

### 🗂️ Categories

* GET `/api/categories`
* POST `/api/categories`
* GET `/api/categories/{id}`
* POST `/api/categories/{id}` (update)
* DELETE `/api/categories/{id}`

---

## 🔗 Frontend Integration

This API is built to work seamlessly with React frontend using:

* Axios / Fetch API
* FormData for file uploads
* Token-based authentication

---

## 📌 Notes

* Make sure `storage:link` is created:

```bash
php artisan storage:link
```

---

## 👨‍💻 Author

Faiz Khan

* GitHub: https://github.com/faizkhanafridi
* LinkedIn: https://linkedin.com/in/faiz-khan-afridi

---

## ⭐ Support

If you like this project, give it a ⭐ on GitHub!
