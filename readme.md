This project is a PHP-based Affiliate Multi-Level Payout System.
It manages users in a hierarchical structure and distributes affiliate commissions up to 5 levels when a sale occurs.

The system is developed using Core PHP (PDO), MySQL, Bootstrap 5, and basic JavaScript.
It provides a simple admin interface to manage users, record sales, and view commission details.

Users can be created with a parent user, forming a parent–child hierarchy.
The hierarchy can grow to any depth, but commissions are calculated only up to 5 levels.

When a sale is recorded, commissions are distributed automatically as follows:
Level 1 – 10%
Level 2 – 5%
Level 3 – 3%
Level 4 – 2%
Level 5 – 1%

If the user is deeper than level 5, the commission calculation stops at level 5.

The database contains three main tables.
The users table stores user details and the parent relationship.
The sales table stores sales made by users.
The commissions table stores the commission earned by each parent user per sale.

Main project files include database.sql, db.php, csrf.php, functions.php, sidebar.php, index.php, add_user.php, add_sale.php, and delete_user.php.

The db.php file manages the PDO database connection.
The functions.php file contains user creation, sale recording, and commission calculation logic.
The csrf.php file provides CSRF protection.
The sidebar.php file is a common navigation menu used on all pages.
The index.php file shows the dashboard and user list.
The add_user.php file is used to add and manage users.
The add_sale.php file records sales and displays commission details.
The delete_user.php file safely deletes users.

Security measures include PDO prepared statements, password hashing, CSRF protection, and server-side validation.
Frontend validation is used for required fields, email format, and password length.

Additional features include a sidebar menu, Bootstrap-based UI, parent user name display instead of ID, commission breakdown per sale, total commission display, and safe user deletion with confirmation.

To set up the project, copy it to the htdocs folder, import the database.sql file into MySQL, update database credentials in db.php, and open the project in the browser.

To test the system, create users in a hierarchy, record a sale, verify commission distribution, and test user deletion with and without sales.

The system ensures correct affiliate payout calculation, data integrity, and ease of use.

Setup Steps
Copy project to htdocs
Import affiliate_system.sql
Update DB details in db.php
Open in browser:

http://localhost/affiliate/
