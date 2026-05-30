# Database Backup Folder

Do not commit real database backups with private learner information.

For local work, export a backup from phpMyAdmin before changing the schema:

1. Open phpMyAdmin.
2. Select `nuclicks_db`.
3. Click Export.
4. Choose SQL format.
5. Save the file outside the repository, or keep it ignored by `.gitignore`.

The `.gitignore` file excludes `database/backup/*.sql` and `database/backup/*.zip`.
