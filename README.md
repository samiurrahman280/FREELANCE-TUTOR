# FREELANCE-TUTOR
A web-based platform where students and tutors can register, log in, and connect for study purposes. Students can find tutors, and tutors can find students to collaborate.

This is a university team project.

## Built with
PHP (MVC structure), MySQL, HTML, CSS and JavaScript.

## How to run (XAMPP)
1. Copy this folder into `htdocs` as `FREELANCE-TUTOR`.
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database.sql`.
4. Open `http://localhost/FREELANCE-TUTOR/`.

The database settings are in `model/db.php`.

## Folders
| Folder | Contents |
|---|---|
| `model/` | Database connection and queries |
| `view/` | Pages |
| `controller/` | Form handling, validation and login |
| `assets/` | CSS, JavaScript and uploaded images |

## Security notes
- Passwords are stored with `password_hash()` and checked with `password_verify()`.
- All queries that use form input are prepared statements.
- Uploads are checked by their real image type and saved under a random name.
- If you used an older version of this project, change the `password` columns to `VARCHAR(255)` and register the accounts again.
