# StockFlow — Dockerized Inventory Management System

**Course:** IT 120 – Integrative Programming and Technologies 2  
**Institution:** Caraga State University – College of Computing and Information Sciences  
**Academic Term:** 1st Semester, A.Y. 2026–2027  

## System Overview
**StockFlow** is a containerized web-based Inventory Management System built with **PHP 8.2 (Apache)** and **MySQL 8.0**. It allows users to manage product records, monitor stock levels (with automatic low-stock alerts), and perform full CRUD operations (Create, Read, Update, Delete).

## Software Design Pattern: Repository Pattern
This project implements the **Repository Design Pattern** in `repositories/ProductRepository.php`:
- **Separation of Concerns:** Isolates all SQL queries and PDO database interactions inside `ProductRepository`, keeping `index.php` focused purely on HTTP request handling and UI presentation.
- **Maintainability & Reusability:** Database logic is centralized in one class (`getAll()`, `getById()`, `create()`, `update()`, `delete()`), making schema or query updates easy without modifying UI code.

## Project Structure
```text
inventory-system/
├── config/
│   └── Database.php              # Environment-driven PDO database connection
├── database/
│   └── init.sql                  # Automatic MySQL schema and seed data
├── repositories/
│   └── ProductRepository.php     # Repository Design Pattern implementation
├── .env.example                  # Environment variable template
├── .gitignore                    # Excludes sensitive .env file from version control
├── docker-compose.yml            # Multi-container orchestration (Web + MySQL)
├── Dockerfile                    # PHP 8.2 + Apache + pdo_mysql image definition
├── index.php                     # Main UI and request controller
├── style.css                     # Dashboard styling
└── README.md                     # Setup and deployment instructions
