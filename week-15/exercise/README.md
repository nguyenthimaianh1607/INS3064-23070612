# Week 15 — jQuery and AJAX

## Assignment
In-Class Exercise — Interactive jQuery UI, AJAX Product List & Debounced Live Search (`session15_exercise.html`, `index.html`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Ensure `shop_db` from `week-10/exercise/setup.sql` is imported, then open `http://localhost/INS3064-23070612/week-15/exercise/session15_exercise.html` and `index.html`.

## What I built
- Exercise A (`session15_exercise.html`): 4-section Accordion, 3-panel Tabs, and fade-animated Modal with backdrop and Escape key dismissal.
- Exercise B (`api.php`, `index.html`): Asynchronous JSON product loader using `$.getJSON()`.
- Exercise C bonus (`search.php`, `index.html`): 300ms debounced `keyup` live search with safe server-side `<mark>` highlighting.

## What I learned
- Building JSON endpoints in PHP and updating the DOM smoothly with jQuery AJAX and debouncing.

## Problems and how I solved them
- Escaped HTML before wrapping search matches in `<mark>` tags to prevent XSS in highlighted results.

## Demo video
`[Paste YouTube URL]`
