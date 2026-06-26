Task manager

# Table of Contents

**Introduction**
**Prerequisites**
**Tech Stack**
**Getting Started**
**Development**
**Deployment**  
**Resources**

# Introduction

This is a laravel app for managing personal tasks. It has authentification, allows to create, view, delete or edit the tasks. there are also sorting tasks by different columns . it will be on 2 languages and give an oppportunity to update profile data.

Project is built using laravel blade templates and tailwind css

# Prerequisites

Before running project install:

**PHP 8.4**
**Composer**
**Mysql**

# Tech Stack

**Laravel 13**
**PHP**
**Blade**
**Tailwind**
**Vite**
**Spatie for translate**
**php cs fixer**
**Mysql**

# Getting Started

- git clone https://github.com/RedberryInternship/saba-phruidze-task-manager.git
- cd saba-phruidze-task-manager
- run this code: composer install
- npm install 
- npm run build
- copy .env.example .env (or just copy-paste .env.example and remove .example)
- php artisan key:generate
- php artisan storage:link
- touch database/database.sqlite (in case of sqlite)
 **IN .ENV WRITE NEXT**
- DB_CONNECTION=mysql/sqlite
- DB_HOST=127.0.0.1
- DB_PORT=3306
- DB_DATABASE=saba_phruidze_task_manager
- DB_USERNAME= YOUR_DATABASE_YOURSNAME
- DB_PASSWORD= YOUR_DATABASE_PASSWORD

after dotenv change
- php artisan migrate
- npm run build

- for local host to run **composer run dev**
- **USING COMMAND YOU CAN ADD USER THROUGH WRITING NEXT COMMAND** : php artisan user:create youremail@gmail.com yourpassword

- using seeders can be added already made 15 tasks by writing 
**php artisan db:seed --class=TasksSeeder**

- in case it is added on different email than run next commands:
- $myUser = App\Models\User::where('email', 'youremail@gmail.com')->first();
- App\Models\Task::where('user_id', '!=', $myUser->id)->update(['user_id' => $myUser->id]);

# Development

- **composer format-all** :for formatting

# Deployment
- **task-manager.saba-phruidze.redberryinternship.ge**
# Resources

- https://redberry.gitbook.io/assignment-i-task-manager/admin-panel/resuresebi
- DrawSQL Diagram: **https://drawsql.app/teams/sabaphruidze/diagrams/task-manager**
