GOLDEN PLATE RESTAURANT - PHP/MYSQL PROJECT
============================================

1. REQUIREMENTS
---------------
- XAMPP
- PHP
- MySQL
- phpMyAdmin
- Web browser
- Visual Studio Code or another text editor

2. INSTALLATION
---------------
Step 1:
Copy the "restaurant_website" folder into:

C:\xampp\htdocs\

Step 2:
Open XAMPP Control Panel.

Start:
- Apache
- MySQL

Step 3:
Open phpMyAdmin:

http://localhost/phpmyadmin/

Step 4:
Import the file:

database/restaurant_db.sql

The SQL file creates:
- restaurant_db
- menu_items
- reservations
- messages

Step 5:
Open the website:

http://localhost/restaurant_website/

3. WEBSITE PAGES
----------------
index.php          Home page
menu.php           Dynamic menu from MySQL
about.php          Restaurant information
reservation.php    Saves reservations to MySQL
contact.php        Saves customer messages to MySQL

4. DATABASE CONNECTION
----------------------
The database connection is in:

includes/db_connect.php

Default XAMPP settings are used:

Host: localhost
Username: root
Password: empty
Database: restaurant_db

If your MySQL password is different, edit db_connect.php.

5. TESTING
----------
Test these features:

- Open every page from the navigation.
- Open the menu and confirm the food items appear.
- Search for a food item.
- Filter the menu by category.
- Submit a reservation.
- Check the reservations table in phpMyAdmin.
- Submit a contact message.
- Check the messages table in phpMyAdmin.
- Resize the browser to test the responsive design.

6. IMPORTANT
------------
The assignment requires the menu to be retrieved from MySQL, not simply typed into the page.

The reservation and contact forms also save information into MySQL.

This project uses simple PHP, MySQLi, HTML, CSS and JavaScript so that a beginner can understand the code.
