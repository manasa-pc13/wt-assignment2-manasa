# Programming Assignment 2 — Online Registration Form

## Aim
Build a web application using HTML, CSS, JavaScript, jQuery and PHP for an online application/registration form. It accepts information and displays a formatted summary in the browser after successful submission.

## Technologies
- HTML5: form structure and fields
- CSS3: responsive lavender-and-white design
- JavaScript: browser-side interaction
- jQuery: client-side form validation
- PHP: server-side validation and formatted result display

## Project structure
```text
Assignment-2-Online-Registration/
├── index.php
├── assets/
│   ├── style.css
│   └── script.js
└── README.md
```

## Run locally on Mac
1. Open Terminal and move into this folder. Example: `cd ~/Downloads/Assignment-2-Online-Registration`
2. Check PHP is installed: `php -v`
3. Start the development server: `php -S localhost:8000`
4. Open `http://localhost:8000` in your browser.
5. Fill the form and click Submit application. PHP validates the information and displays a formatted summary.

Do not open `index.php` by double-clicking it; PHP must run through a server.

## Host online
GitHub Pages does not execute PHP. Use a hosting provider that supports PHP:
1. Create an account with a PHP-supported web host.
2. Open its File Manager or FTP connection.
3. Upload `index.php` and the complete `assets` folder into the site's document root (commonly `htdocs` or `public_html`).
4. Visit your hosting URL and test the form.

## Note
This demonstration validates and displays submitted information but does not store it in a database or send email. Do not use sensitive personal information on a public demo.
