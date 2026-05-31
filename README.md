# Hobo Ad Space Website

This is a PHP/MySQL-based web application for managing ad space bookings, where users can register as buyers or sellers.

## Tech Stack
This project is intentionally built without frameworks:
- **Core PHP** (Vanilla PHP without MVC frameworks like Laravel or CodeIgniter)
- **MySQL** (using raw queries via the `mysqli` extension)
- **Vanilla HTML/CSS** (standard styling without frontend frameworks like Bootstrap)

## Prerequisites

To run this project, you need a local server environment. It is recommended to use **XAMPP**, which includes both the Apache web server (for PHP) and MySQL (for the database).

- Download and install [XAMPP](https://www.apachefriends.org/index.html).

## Installation & Setup

Follow these steps to run the project on your local machine:

### 1. Place the Project in `htdocs`
Move this entire project folder (`Hobo Ad Space Website`) into your XAMPP's `htdocs` directory. 
- On Windows, this is usually located at: `C:\xampp\htdocs\`
- Example path: `C:\xampp\htdocs\website\Hobo Ad Space Website`

### 2. Start the Server
1. Open the **XAMPP Control Panel** (usually `C:\xampp\xampp-control.exe`).
2. Click the **Start** buttons next to both **Apache** and **MySQL**. Both modules should turn green.

### 3. Setup the Database
The project requires a MySQL database to function properly.

1. Open your web browser and go to: [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)
2. In the left sidebar, click on **New** to create a new database.
3. Enter the database name as exactly: **`hobo_ad_space`** and click **Create**.
4. Select the newly created `hobo_ad_space` database from the left sidebar.
5. Click on the **Import** tab at the top.
6. Click **Choose File** and select the `database.sql` file located in this project directory.
7. Scroll down and click **Import** (or **Go**). This will create all the necessary tables (`users`, `ad_spaces`, `bookings`, `admin`).

## How to Run

Once the server is running and the database is imported, you can access the website in your browser!

If you placed the folder exactly at `C:\xampp\htdocs\website\Hobo Ad Space Website`, open your browser and navigate to:
**[http://localhost/website/Hobo Ad Space Website/](http://localhost/website/Hobo%20Ad%20Space%20Website/)**

*(If you placed it directly inside `htdocs` without the `website` subfolder, the URL would be `http://localhost/Hobo Ad Space Website/`)*

## Features Overview
- **Users:** Can register and log in as either a "buyer" or a "seller".
- **Sellers:** Can add, edit, and manage ad spaces (billboards, airport, railway).
- **Buyers:** Can browse available ad spaces and book them.
- **Admin:** Can manage users, ad spaces, and bookings.

## Screenshots

### Home Page
![HOBO Ad Space Marketplace Home](screenshots/home.png)

Enjoy using the Hobo Ad Space Website!
