# Project Approval (Laravel Project)

## 📦 Installation Guide (Using ZIP File)

### 1. Download the Project
- Click on **Code → Download ZIP**
- Extract the ZIP file to your local machine

---

### 2. Open Project Folder
Open terminal or command prompt and navigate to the project:
```bash
cd project-approval
composer install
cp .env.example .env
php artisan key:generate
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve

Open your browser and visit:

http://127.0.0.1:8000
