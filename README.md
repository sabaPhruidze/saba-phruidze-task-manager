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
- npm install --ignore-scripts

- copy .env.example .env (or just copy-paste .env.example and remove .example)
- php artisan key:generate
- DB_CONNECTION=mysql
- DB_HOST=127.0.0.1
- DB_PORT=3306
- DB_DATABASE= your-db
- DB_USERNAME=your-db-username
- DB_PASSWORD=your-db-password

- php artisan migrate
- npm run build

- for local host to run **composer run dev**

# Development

- **composer format-all** :for formatting

# Deployment

# Resources

- https://redberry.gitbook.io/assignment-i-task-manager/admin-panel/resuresebi
- DrawSQL Diagram: will be added after the database schema is finalized