# Week 11 — Programming Techniques

## Assignment
Homework 11 — MVC Contact Manager (`contact_manager/`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache (and MySQL if required) in XAMPP.
3. Import `week-11/homework/contact_manager/setup.sql`, then open http://localhost/INS3064-23070612/week-11/homework/contact_manager/public/

## What I built
- Refactored Contact Manager into a clean MVC structure (`app/core/`, `app/models/`, `app/controllers/`, `app/views/`, `public/`).
- Uses a custom `Router`, `Database` singleton, `ContactModel`, `ContactController`, and shared layout template.

## What I learned
- Separating routing, business logic, data access, and presentation using object-oriented PHP.

## Problems and how I solved them
- Configured `.htaccess` and relative URL helpers so the app works from a subdirectory.

## Demo video
[Paste YouTube URL]
