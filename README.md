# Laravel Task Manager

Simple task management application built with Laravel.

## Features

* Create tasks
* Assign tasks to projects
* Filter tasks by project
* Drag and drop task reordering (priority-based)
* Database seeder with sample data

---

## Installation

### 1. Clone the repository

```bash
git clone <your-repo-url>
cd <project-folder>
```

### 2. Install dependencies

```bash
composer install
```

### 3. Setup environment

```bash
cp .env.example .env
```

Update `.env` with your database credentials:

```env
DB_DATABASE=your_db_name
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Run migrations and seeders

```bash
php artisan migrate --seed
```

### 6. Start the server

```bash
php artisan serve
```

Open in browser:

```
http://127.0.0.1:8000
```

---

## Assets

CSS and JS files are located in:

```
public/css/app.css
public/js/app.js
```

Loaded in Blade using:

```blade
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script src="{{ asset('js/app.js') }}"></script>
```

---

## Task Reordering

* Implemented using SortableJS
* Drag and drop updates task priority
* Sends POST request to `/tasks/reorder`

Example payload:

```json
{
  "tasks": [1, 2, 3]
}
```

---

## Seeder

To run seeder manually:

```bash
php artisan db:seed
```

---

## Tech Stack

* Laravel
* MySQL
* Blade
* Vanilla JavaScript

---
