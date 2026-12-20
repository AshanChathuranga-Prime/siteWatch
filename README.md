# SiteWatch

### Website Uptime Monitoring Dashboard

SiteWatch is a web-based website uptime monitoring dashboard developed using Laravel. The project aims to provide a centralized interface for monitoring website availability and managing website monitoring activities.

## Project Overview

SiteWatch is being developed as part of the Research Park Foundation Programme.

The application currently includes a basic dashboard layout with sidebar navigation and monitoring overview cards. Further monitoring functionality will be developed as the project progresses.

## Technologies Used

- **Backend:** Laravel 13
- **Frontend:** Laravel Blade
- **CSS Framework:** Tailwind CSS 4
- **JavaScript:** Alpine.js
- **Build Tool:** Vite
- **Database:** SQLite
- **Package Management:** Composer and NPM

## Current Implementation

The following components have been implemented:

- Laravel project setup.
- Blade-based application layout.
- Sidebar navigation.
- Dashboard interface.
- Monitoring overview section.
- Dashboard summary cards.
- Tailwind CSS styling.
- Alpine.js integration.

> Note: The current dashboard contains static interface elements. Actual website monitoring and dynamic data integration are planned for future development.

## Project Structure

```text
sitewatch/
│
├── app/
│   ├── Http/
│   └── Models/
│
├── database/
│   └── migrations/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── dashboard.blade.php
│
├── routes/
│   └── web.php
│
├── tests/
│
├── .env.example
├── composer.json
├── package.json
└── vite.config.js
```

## Installation Guide

### Prerequisites

Make sure the following tools are installed:

- PHP 8.3 or later
- Composer
- Node.js and NPM
- Laragon (recommended for local development)
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/AshanChathuranga-Prime/siteWatch.git
```

### 2. Navigate to the Project Directory

```bash
cd siteWatch
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Configure Environment

Create your environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 6. Configure the Database

Configure SQLite in your `.env` file:

```env
DB_CONNECTION=sqlite
```

Make sure the SQLite database file exists at:

```text
database/database.sqlite
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Build Frontend Assets

```bash
npm run build
```

## Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

Start the Vite development server in another terminal:

```bash
npm run dev
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Development Status

**Current Stage:** Initial Dashboard Development

The project is under active development. Additional website monitoring functionality and dashboard improvements will be introduced in future development stages.

## Repository

GitHub: https://github.com/AshanChathuranga-Prime/siteWatch

---

Developed as part of the Research Park Foundation Programme.