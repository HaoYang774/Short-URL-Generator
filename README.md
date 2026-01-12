# Short URL Generator

What this project does:
- Converts a long URL into a short URL
- Visiting the short URL redirects to the original URL

# Tools used:
- PHP
- MySQL
- HTML, CSS, JavaScript
- XAMPP (Apache + MySQL)

# How to run:

1. Install XAMPP and start Apache and MySQL.

2. Put the project folder inside:
   C:\xampp\htdocs\short-url-generator

3. Open phpMyAdmin (http://localhost/phpmyadmin)
   Create a database called: shortener

4. Run this SQL:

   CREATE TABLE urls (
     id INT AUTO_INCREMENT PRIMARY KEY,
     code VARCHAR(10) NOT NULL UNIQUE,
     original_url TEXT NOT NULL,
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

5. Open browser and go to:
   http://localhost/short-url-generator/public/

6. Enter a URL and click "Shorten".
   Click the generated short URL to redirect.



