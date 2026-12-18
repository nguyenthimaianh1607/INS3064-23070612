# Week 03 — Dynamic Websites and Forms

## Assignment
Homework 03 — Multi-Page Registration & Survey (`register.php`, `survey.php`, `summary.php`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache (and MySQL if required) in XAMPP.
3. http://localhost/INS3064-23070612/week-03/homework/register.php

## What I built
- Three-page PHP form workflow with `register.php`, `survey.php`, `summary.php`, and shared `style.css`.
- Implements server-side validation, sticky form values, session-based step guards, redirects, XSS escaping, and a Start Over session reset.

## What I learned
- Handling `$_POST` submissions safely, validating user input on the server, and persisting multi-step state with `$_SESSION`.

## Problems and how I solved them
- Guarded `$_SERVER['REQUEST_METHOD']` and enforced session checks so users cannot skip directly to `survey.php` or `summary.php`.

## Demo video
[Paste YouTube URL]
