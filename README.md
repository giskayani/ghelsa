# Ghelsa - Tourism Map System

Ghelsa is a PHP-based web application for managing and displaying tourist destinations. It functions as a complete portal with separate access for public users and administrators, built with PHP (PDO) and a MySQL database.

The system allows users to register, log in, browse a map of places, view details, get directions, and leave ratings. The admin panel provides full CRUD (Create, Read, Update, Delete) functionality for all tourist locations.

# Core Features

# User (`index.php`)
- User Registration: Users can create an account (`signup_user.php`).
- Login System: Secure login (`login.php`) for both users and admins, with role-based redirection.
- Browse Places: View a list of all tourist destinations (`view_places.php`).
- Search: Search for places by name or description (`search_place.php`, `index.php`).
- View Directions: Get routes to a destination using Leaflet and OSRM (`directions.php`).
- Rate & Review: Users can submit a star rating and a comment for each place (`rate_place.php`).

# Admin (`index_admin.php`)
- Admin Registration: A separate signup for administrators (`signup_admin.php`).
- Admin Dashboard: A central panel to view all locations (`index_admin.php`).
- Add Place: Add new tourist spots with name, description, location, coordinates, and photo URL (`add_place.php`).
- Update Place: Edit the details of any existing location (`update_place.php`).
- Delete Place: Remove locations from the database (`delete_place.php`).
- View User History: See a log of user accounts (`history.php`).

# Technology Stack
- Backend: PHP (using the PDO extension)
- Database: MySQL
- Frontend (implied): HTML, CSS, JavaScript, Leaflet (for mapping), OSRM (for routing)

# Getting Started: Installation & Setup

This project requires a PHP server environment (like XAMPP) and a MySQL database.

1. Clone the repository:
    ```sh
    git clone [YOUR_REPOSITORY_URL]
    cd [YOUR_PROJECT_FOLDER]
    ```

2. Database Setup:
- In your MySQL tool (like phpMyAdmin), create a new, empty database named `ghelsa1`.
- Import the `schema.sql` file (provided in this repository) into the `ghelsa1` database. This will create all 4 required tables (`admin`, `places`, `reviews`, `users`).

3. Configure Environment:
- Find the `db.example.php` file.
- Create a copy of it and rename the copy to `db.php`.
- Open `db.php` and fill in the `$password` variable with your local MySQL password.
    ```php
    $host = 'localhost';
    $dbname = 'ghelsa1';
    $username = 'root';
    $password = 'YOUR_PASSWORD_HERE'; // <-- Fill this in
    ```

4. Running the Application:
- Place the project folder in your web server's root directory (e.g., `htdocs`).
- Access the main login page at: `http://localhost/[YOUR_PROJECT_FOLDER]/login.php`

5. Create Your Accounts:
- This project has **no default users**. You must create your own.
- Go to `http://localhost/[YOUR_PROJECT_FOLDER]/signup_admin.php` to create your admin account
- Go to `http://localhost/[YOUR_PROJECT_FOLDER]/signup_user.php` to create a test user account.

# Project File Structure

* `db.example.php`: A template for the database config.
* `schema.sql`: The database structure for installation.
* `login.php`: Main login portal for both users and admins.
* `signup_user.php`: Registration form for new users.
* `signup_admin.php`: Registration form for new admins.
* `logout.php`: Destroys the session and logs the user out.

# User Files
* `index.php`: The main user dashboard (displays a map/welcome).
* `view_places.php`: A list view of all tourist places.
* `directions.php`: Shows a map with a route to a selected place.
* `rate_place.php`: Form for a user to rate and review a place.

# Admin Files
* `index_admin.php`: The main admin dashboard (shows a table of all places).
* `add_place.php`: Form to create a new place.
* `update_place.php`: Form to edit an existing place.
* `delete_place.php`: Script to delete a place.
* `search_place.php`: Admin-side search for places.
* `history.php`: Shows a list of registered users.