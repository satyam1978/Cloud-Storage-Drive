# Cloud-Storage-Drive
Drive is a secure cloud platform built with PHP and MySQL. It features AJAX-powered uploads with real-time tracking, email-activated authentication, and a dynamic dashboard. Using a modern Bootstrap 5 interface, it includes subscription plans and security tools like a password generator.

# Project Structure
When you move your files to GitHub, organize them exactly like this. This structure separates public assets from private server-side logic.

STPDrive/
├── assets/
│   ├── css/            # Move bootstrap.min.css and style.css here 
│   ├── js/             # Move jquery.min.js and bootstrap.bundle.min.js here
│   └── images/         # Place your logo and background images here
├── core/               # Contains reusable components
│   ├── brand.php       #
│   └── nav.php         #
├── data/               # (null)
│   └── profile_pics/   #
├── includes/           # Backend processing scripts
│   ├── db.php          # (Local only - do not upload)
│   ├── db.example.php  # Template for others to use
│   ├── upload.php      #
│   └── ...             # email_val.php, login_val.php, etc.
├── views/              # Sub-pages for profile content
│   ├── my_files.php    #
│   ├── buy_storage.php #
│   └── f_files.php     #
├── .htaccess           #
├── index.php           # Landing Page
├── login.php           #
├── register.php        #
├── profile.php         # User Dashboard
└── README.md           # Documentation


# Drive - Premium Cloud Storage System
STPDrive is a full-stack PHP application providing a secure and scalable environment for personal and business cloud storage. It features an intuitive dashboard, tiered subscription plans, and real-time storage tracking.

✨ Key Features
User Lifecycle: Secure registration with email activation codes and login validation.

Intelligent Dashboard: Real-time storage metrics (Used vs. Total) using AJAX and PHP.

File Operations: Upload (with progress bar), delete, and "Favorite" functionality.

Tiered Plans: Starter (50GB), Pro (100GB), and Business (Unlimited) subscription models.

Security Tools: Built-in strong password generator and email availability checker.

🛠 Tech Stack
Language: PHP 8.x.

Database: MySQL.


Frontend: HTML5, CSS3 (Raleway Font), jQuery, Bootstrap 5.

Server: Apache (mod_rewrite enabled).

🚀 Installation Guide
Clone the Repo:

Bash

git clone https://github.com/yourusername/STPDrive.git
Configure Database:

Create a MySQL database.

Update the $db_host, $db_user, and $db_pass variables.

Setup .htaccess:

Ensure Apache has AllowOverride All enabled to support the clean URL routing provided in .htaccess.

Permissions:

Bash

chmod -R 775 data/
📊 Database Schema (SQL)
To make your GitHub repo "Professional," include this SQL code in a file called database.sql so others can create the tables:

SQL

CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `storage` int(11) DEFAULT 15360, -- 15GB Default
  `used_storage` float DEFAULT 0,
  `plans` varchar(50) DEFAULT 'free',
  `activation_code` varchar(255) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
);
