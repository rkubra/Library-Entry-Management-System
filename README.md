 # Library Entry Management System  

A simple PHP + MySQL project to manage entries with CRUD operations, validation, and responsive UI.  

## Features  
- Add new entries with real-time validation (name, email, phone).  
- Unique email field enforced in the database.  
- View entries with search, sorting, pagination, and hover highlighting.  
- Edit and delete entries with Bootstrap modals and alerts.  
- Mobile-responsive design using Bootstrap 5.  

## Project Structure  
- `config.php` → Database connection file.  
- `form.php` → Add entry form.  
- `view.php` → Display all entries with search, sort, pagination, edit & delete.  
- `update.php` → Edit entry form.  
- `delete.php` → Delete entry logic.  
- `entries.sql` → SQL file to import database.  
- `index.html` → Homepage with navigation.  

## Database Setup  
1. Open **phpMyAdmin**.  
2. Create a database named `library_db`.  
3. Import `entries.sql` file.  
4. Table `entries` will be created with fields:  
   - `id` (Primary Key, Auto Increment)  
   - `name` (VARCHAR)  
   - `email` (VARCHAR, Unique)  
   - `phone` (VARCHAR)  
   - `created_at` (TIMESTAMP, default current time)  

## How to Run  
1. Place the project folder inside htdocs (XAMPP) or www (WAMP).  
2. Start Apache and MySQL from XAMPP/WAMP.  
3. Open browser and go to: http://localhost/project-folder/index.html 

