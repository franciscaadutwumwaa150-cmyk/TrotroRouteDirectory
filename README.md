# DICT237 Group A10: Trotro Route Directory (P10)

Passengers look up trotro routes, stops and fares. The admin adds, edits and deletes routes.

## Members

| Index number | Name                 |
| ------------ | -------------------- |
| 3250170018   | FRANCISCA ADUTWUMWAA |
| 3250170014   | BUKARI YAKUBU        |
| 3250170044   | SAH ABEL KWAME       |
| 3250170057   | VICTORIA ASAMOAH     |
| 3250170021   | DERRICK OPOKU        |
| 3250170056   | OPOKU NANA AFRIYIE   |

Group leader: (FRANCISCA ADUTWUMWAA)
Git repository: (https://github.com/franciscaadutwumwaa150-cmyk/TrotroRouteDirectory)

## How to install and run (XAMPP)

1. Copy the `TrotroRouteDirectory` folder into `C:\xampp\htdocs\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Go to `http://localhost/phpmyadmin`, open **Import**, choose `database.sql` and click **Import**.
4. Open `http://localhost/TrotroRouteDirectory/`.

If your MySQL root user has a password, set it in `includes/database.php`.

## Admin login

- Username: `admin`
- Password: `Trotro@2026`

## Features

- List of routes with boarding station, stops and fares
- Live search by stop name (JavaScript)
- Route detail page with the fare to each stop
- Admin login and logout (passwords stored with password_hash)
- Admin can add, edit and delete routes and stops
- Server-side and JavaScript form validation
- CSRF token on every POST form, prepared statements, escaped output
- Responsive layout

## Contributions

| Member               | What they built                    |
| -------------------- | ---------------------------------- |
| FRANCISCA ADUTWUMWAA | (e.g. database.sql and ER diagram, |
|                      | login.php, logout.php, CSRF)       |
| BUKARI YAKUBU        | (e.g. index.php and route.php)     |
| SAH ABEL KWAME       | (e.g. form.php)                    |
| VICTORIA ASAMOAH     | (e.g. app.js)                      |
| DERRICK OPOKU        | (e.g. style.css)                   |
| OPOKU NANA AFRIYIE   | (e.g. README and screenshots)      |
