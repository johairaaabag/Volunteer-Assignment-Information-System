# Volunteer Assignment Information System

## Project files

This project follows the required eight-file structure:

- `config.php` — PDO database connection, shared page layout and validation helpers (the CSS is embedded here; there is no separate stylesheet).
- `index.php` — lists assignment records and provides View, Edit and Delete actions.
- `create.php` — adds an assignment.
- `view.php` — displays the complete details of one assignment.
- `edit.php` — updates an existing assignment without changing its ID.
- `delete.php` — displays the volunteer and assignment before POST confirmation.
- `database.sql` — creates the database and table and inserts three fictional sample records.
- `README.md` — setup instructions.

## Requirements

- XAMPP with Apache, MySQL and PHP
- PHP with PDO MySQL enabled

## Setup in XAMPP

1. Extract the folder `volunteer-assignment-system` into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin/`.
4. Select **Import**, choose this project's `database.sql`, then click **Import** / **Go**.
5. Open `config.php`. The default local settings are host `127.0.0.1`, database `volunteer_assignment_db`, username `root`, and a blank password. Change them only if your instructor's local settings are different.
6. Visit `http://localhost/volunteer-assignment-system/index.php`.

## Required behavior and validation

- All five fields are required.
- Volunteer Number: maximum 30 characters.
- Volunteer Name: maximum 100 characters.
- Assignment Name: maximum 100 characters.
- Service Period: maximum 50 characters, entered as text.
- Status must be exactly `Assigned` or `Released`; the dropdown choice is also checked in PHP.
- Changing an assignment to `Released` updates the existing row and preserves its ID.
- Create, edit and delete changes use POST requests and prepared statements. Saved text is HTML-escaped when displayed.
- Delete shows the volunteer name and assignment first, and deletes only after POST confirmation.

## Suggested checks

1. Open a sample assignment and confirm all fields appear on its detail page.
2. Edit an assignment from `Assigned` to `Released`; confirm it remains in the list with the same ID.
3. Try an empty assignment name or an invalid status; confirm PHP rejects it.
4. Delete a mistaken assignment after confirmation and confirm the other records remain.
