# Week 14 — Security Methods

## Assignment
Homework 14 — Hardened Product App (`product_app/` & `SECURITY_CHECKLIST.md`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache (and MySQL if required) in XAMPP.
3. Import `week-14/homework/product_app/database/schema.sql`, then open http://localhost/INS3064-23070612/week-14/homework/product_app/public/

## What I built
- Hardened `product_app/` with dedicated `Csrf`, `RateLimiter`, `FileUploader`, `Security`, and `Auth` core classes.
- Includes `SECURITY_CHECKLIST.md` documenting defenses against SQLi, XSS, CSRF, brute-force attacks, and unsafe uploads.

## What I learned
- Implementing layered web security: CSRF verification, rate limiting, strict MIME/extension upload validation, and HTTP security headers.

## Problems and how I solved them
- Protected `storage/logs`, `storage/ratelimit`, and `public/uploads` with `.htaccess` rules.

## Demo video
[Paste YouTube URL]
