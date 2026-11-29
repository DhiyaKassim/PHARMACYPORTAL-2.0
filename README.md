# Pharmacy Portal 2.0

I built this project for CIS 344 at Lehman College. It uses PHP and MariaDB to manage users, prescriptions, inventory, and sales. All the sample data is fictional.

## What the portal does

- Add patients and pharmacists.
- Add prescriptions and view a patient’s history.
- View inventory and filter medications by stock level.
- Process a sale and update the stock.

## Environment

- Windows with XAMPP and Apache.
- PHP 8.3.37.
- MariaDB 10.11.19.
- phpMyAdmin 5.2.3.
- Database port: `3307`.

## How to run it

1. Put the project folder in XAMPP’s `htdocs` folder. Keep `index.php`, `portal.css`, and the `templates` folder in the project folder.
2. Open the XAMPP Control Panel. Start **Apache** and **MySQL**.
3. Open [phpMyAdmin](http://localhost/phpmyadmin/).
4. Import these files in order:
   1. `schema.sql`
   2. `seed.sql`
   3. `views_and_trigger.sql`
   4. `procedures.sql`
5. Check the database settings in `PharmacyDatabase.php`. The database name is `pharmacy_portal_db`. Use the host, port, username, and password for your XAMPP setup. I used port `3307` because `3306` was already in use. Keep your database password out of GitHub.
6. In Chrome, open `http://localhost/` followed by your project folder name. For example, if you named the folder `PharmacyPortal2`, open `http://localhost/PharmacyPortal2/`.

## How the database works

The database has five tables: `Users`, `Medications`, `Prescriptions`, `Inventory`, and `Sales`. Foreign keys connect the records. Each username is unique.

The inventory view shows medication details and available stock. The prescription summary view shows each patient’s prescriptions. A trigger blocks inventory updates that would set stock below zero.

`ProcessSale` checks stock before recording a sale. It saves the sale and subtracts the stock in one transaction. If the sale fails, the database rolls back the changes. Adding a prescription leaves the stock count as it is.

`AddOrUpdateUser` adds a user when the ID is `NULL`. Give it an existing user ID to update that record.

## What I tested

I checked that the portal shows prescriptions, patient history, and inventory. I tested low-stock filtering, duplicate usernames, and an invalid medication ID.

I also tested a sale of three units at $2.50 each. The database recorded a $7.50 sale, and stock went from 20 to 17. When I tried to sell 18 units, the procedure returned an insufficient-stock error.

The PDF report includes the ER diagram, more test results, and screenshots.

## If something goes wrong

- **Page not found:** Check that the folder is in `htdocs` and that its name matches the URL.
- **Database connection error:** Check that MySQL is running and that the PHP settings match your database.
- **Missing table or view:** Check that you imported all four SQL files in order.
- **Blank page:** Check the Apache or PHP error log.
