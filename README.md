# Comic CRUD with CodeIgniter 4

A web application for managing comic data. It was built to practice the MVC pattern and CRUD operations with CodeIgniter 4.

## Features

- Add, edit, delete, and view comics
- Cover image upload with file size and type validation
- People list with search and pagination
- Migration and seeder for people data

## Tech Stack

- CodeIgniter 4
- PHP 7.2 or later
- MySQL
- Faker

## Getting Started

Prerequisites: PHP, Composer, and MySQL.

```bash
git clone https://github.com/rifkihariyanto25/Belajar_CRUD_PhpCodeigniter4.git
cd Belajar_CRUD_PhpCodeigniter4
composer install
cp env .env
```

Set the database connection in `.env`, then import `databasenya/komik.sql`, which contains the comic and people tables. After that, start the server.

```bash
php spark serve
```

## Notes

- The application is available at `http://localhost:8080`.
