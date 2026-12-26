# Birzeit Car Rental

A car rental web application built with PHP and MySQL, as the course project for Web (COMP334) in my third year at university.

## Features

- **Customers:** register, log in, update their profile, search and shortlist cars, rent a car, view rentals and return a car.
- **Managers:** add cars with photos, add pick-up locations, look up cars and process returns.

## Built with

PHP (PDO), MySQL, HTML and CSS.

## Getting started

You need PHP with the `pdo_mysql` extension and a running MySQL server.

1. Clone the repository and open its folder.
2. Create the database and sample data (run this once):

   ```bash
   mysql -u root -p < database/schema.sql
   ```

3. Tell the app how to connect. The defaults are host `localhost`, database `bcas`, user `root` and an empty password. To change them, set environment variables:

   ```bash
   export DB_USER=your_user
   export DB_PASS=your_password
   ```

4. Start the PHP development server from the project root:

   ```bash
   php -S localhost:8000
   ```

5. Open <http://localhost:8000>.

## Demo accounts

| Role     | Username    | Password      |
|----------|-------------|---------------|
| Customer | `customer1` | `password123` |
| Manager  | `manager1`  | `password123` |

All sample data is made up.
