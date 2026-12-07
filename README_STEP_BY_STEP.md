# PHP MVC Student Information System

A beginner-friendly PHP + MySQL CRUD project using the MVC pattern. It supports adding, listing, editing, and deleting student records.

This is a learning/demo project, not a production-ready student records system.

## Project contents

- `app/` - MVC controllers, models, and views
- `config/database.php` - PDO database connection (supports environment variables)
- `database/student_mvc.sql` - database and table setup
- `public/` - public web entry point and CSS
- `Dockerfile` - PHP 8.2 + Apache container
- `docker-compose.yml` - application and MySQL services
- `.github/workflows/ci-cd.yml` - GitHub Actions CI/CD workflow

## Option 1: Run with Docker (recommended)

### Requirements
Install Docker Desktop and make sure it is running.

### Steps
1. Extract this project folder.
2. Open the project folder in VS Code or a terminal.
3. Copy `.env.example` to a new file named `.env`.
4. Open `.env` and change the example passwords.
5. Run:

   ```bash
   docker compose up --build -d
   ```

6. Open the application:

   http://localhost:8080

7. To see running containers:

   ```bash
   docker compose ps
   ```

8. To stop the containers:

   ```bash
   docker compose down
   ```

The MySQL database is stored in a Docker volume named `student_db_data`, so normal container restarts do not remove student records. To remove the database volume too, use `docker compose down -v` (this permanently deletes the saved database data).

**Database initialization note:** MySQL runs `database/student_mvc.sql` automatically when its data volume is first created. If you change the SQL initialization file after the database volume already exists, the changes will not automatically be re-imported. For a fresh demo database, `docker compose down -v` and then `docker compose up --build -d` will recreate it and erase existing database records.

## Option 2: Run with XAMPP

1. Copy the `php_mvc_student_system` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Import `database/student_mvc.sql` through phpMyAdmin.
4. The default local settings are:
   - Host: `127.0.0.1`
   - Database: `student_mvc`
   - Username: `root`
   - Password: empty
5. Open:

   http://localhost/php_mvc_student_system/public/

The database configuration uses environment variables when provided; otherwise it uses the XAMPP defaults above.

## GitHub: upload your project

First create a new **empty repository** on GitHub. Do not add a README or license there because this project already has files.

Open a terminal in the project folder and run these commands, replacing `YOUR-USERNAME` and `YOUR-REPOSITORY` with your own GitHub details:

```bash
git init
git add .
git commit -m "Add PHP MVC Student Information System with Docker and CI/CD"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
git push -u origin main
```

After the push, open your GitHub repository and select the **Actions** tab to see the workflow run.

## What the CI/CD workflow does

The workflow is in `.github/workflows/ci-cd.yml`.

### CI - Continuous Integration
Runs on pushes and pull requests targeting `main`:
1. Checks PHP syntax in the application.
2. Builds the Docker image to verify that the Dockerfile works.

### CD - Continuous Delivery
After a successful CI run on a push to `main`:
1. Logs in to GitHub Container Registry (GHCR) using the automatically provided `GITHUB_TOKEN`.
2. Builds the Docker image.
3. Publishes two image tags to GHCR: `latest` and the commit SHA.

You can find the published image under your GitHub account's **Packages** section. This workflow publishes a container image; it does not automatically deploy the website to a live hosting server. Live deployment needs a hosting server and deployment credentials/configuration.

## MVC request flow

1. `public/index.php` receives the request.
2. `app/controllers/StudentController.php` handles the requested action.
3. `app/models/Student.php` reads or changes records in MySQL.
4. Files in `app/views/students/` display the pages.

## Important security notes

- Change all example passwords in `.env` before running Docker.
- Never commit `.env` or real passwords to GitHub. The `.gitignore` file excludes `.env`.
- Use fictional student details while practising.
- This demo does not include login, user roles, CSRF protection, audit logs, or production-grade privacy controls. Do not use it to store real student information without adding appropriate security controls.
