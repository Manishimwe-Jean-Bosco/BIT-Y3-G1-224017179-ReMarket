# ReMarket – Online Second-Hand Marketplace

## 1. Project Information

**Project Title:** Online Second-Hand Marketplace  
**Student Name:** MANISHIMWE JEAN BOSCO  
**Registration Number:** 224017179  
**Project Number:** 53  
**Project Name:** ReMarket

## 2. Project Description

ReMarket is a web-based online second-hand marketplace that allows users to buy and sell used products.

Sellers can register, log in, create product listings, upload product images, update their listings and delete them.

Buyers can browse available products, search by product name, filter by category and contact sellers through the messaging system.

Administrators can manage users, listings and reported products.

## 3. Technologies Used

The project was developed using the following technologies:

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- PDO
- Fetch API (AJAX)
- XAMPP
- Visual Studio Code

No frameworks such as Laravel, React, Vue or Bootstrap were used.

## 4. Main System Features

1. User registration and login.
2. Password hashing and verification.
3. Buyer, seller and administrator roles.
4. Product listing management.
5. Product image uploading.
6. Product search and category filtering.
7. Buyer-seller messaging.
8. Product reporting.
9. Administrator user management.
10. Administrator report management.
11. Dashboard statistics with automatic refresh.
12. User profile editing and account deletion.

## 5. Database Information

**Database Name:** secondhand_marketplace

The database contains four main entities:

| Table | Description |
|---|---|
| users | Stores user account information and roles. |
| listings | Stores products posted by sellers. |
| messages | Stores messages between buyers and sellers. |
| reports | Stores reports submitted about listings. |

### Database Relationships

- One user can create many listings.
- One listing can receive many messages.
- One user can send many messages.
- One user can receive many messages.
- One listing can receive many reports.
- One user can submit many reports.

## 6. Installation and Setup

### Requirements

- XAMPP
- Visual Studio Code
- Web browser

### Installation Steps

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into:

   `C:\xampp\htdocs\`

4. Open phpMyAdmin:

   `http://localhost/phpmyadmin`

5. Create a database named:

   `secondhand_marketplace`

6. Select the database and import `database/schema.sql`.
7. Import `database/seed.sql` to insert sample records.
8. Open the database configuration file:

   `config/database.php`

9. Configure the database connection if necessary.

### Default Local Database Credentials

- Host: localhost
- Database: secondhand_marketplace
- Username: root
- Password: (empty by default in XAMPP)

## 7. How to Run the Project

Open your browser and visit:

`http://localhost/online_secondhand_marketplace/`

Users can register, log in and access the features according to their roles.

## 8. Important Project Routes

| Route | Purpose |
|---|---|
| index.php | Homepage and product search |
| register.php | User registration |
| login.php | User login |
| dashboard.php | User dashboard |
| profile.php | User profile |
| listings/read.php | View available listings |
| listings/create.php | Create a product listing |
| listings/update.php | Update a product listing |
| listings/delete.php | Delete a product listing |
| messages/read.php | View messages |
| messages/create.php | Send messages |
| reports/read.php | Manage reports |
| admin/users/read.php | Manage user accounts |
| api/search.php | JSON product search API |

## 9. Security Implementation

The system uses several security measures:

- `password_hash()` for password hashing.
- `password_verify()` for password verification.
- PDO prepared statements to prevent SQL injection.
- `htmlspecialchars()` to help prevent cross-site scripting (XSS).
- CSRF tokens to protect forms.
- PHP sessions for authentication.
- Role-based access control.
- Server-side input validation.
- Image upload type and size validation.

## 10. Testing

The system was tested using buyer, seller and administrator accounts.

Testing covered:

- User registration and login.
- Incorrect login credentials.
- Product creation.
- Product editing.
- Product deletion.
- Product searching.
- Category filtering.
- Sending and viewing messages.
- Submitting reports.
- Administrator user management.
- Administrator report management.
- Unauthorized access restrictions.

A detailed test plan is provided separately.

## 11. Project Structure

```text
online_secondhand_marketplace/
│
├── admin/
├── api/
├── config/
├── css/
├── database/
│   ├── schema.sql
│   └── seed.sql
├── includes/
├── js/
├── listings/
├── messages/
├── reports/
├── uploads/
│
├── index.php
├── register.php
├── login.php
├── dashboard.php
├── profile.php
├── edit.php
├── account_delete.php
├── logout.php
└── README.md
```

## 12. Conclusion

ReMarket provides a platform where buyers and sellers can interact through an online second-hand marketplace.

The system demonstrates the practical application of HTML, CSS, JavaScript, PHP and MySQL, including database relationships, CRUD operations, AJAX communication and web application security.
## 13. Screenshots

Screenshots demonstrating the main features of ReMarket are available
in the `screenshots/` folder.

## 14. Project Demonstration

The project demonstration video is available in the `demo/` folder.

## 15. Testing Evidence

The test plan is available in:

`test/test_plan.md`