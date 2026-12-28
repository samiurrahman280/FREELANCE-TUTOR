# FREELANCE-TUTOR
A web-based platform where students and tutors can register, log in, and connect for study purposes. Students can find tutors, and tutors can find students to collaborate.

## Security notes
- Passwords are stored with `password_hash()` and checked with `password_verify()`. The `password` column in `students` and `teachers` must be `VARCHAR(255)`.
- Accounts created before this change have plain-text passwords and must be registered again.
- All queries that use form input are prepared statements.
- Uploads are checked by their real image type and saved under a random name.
