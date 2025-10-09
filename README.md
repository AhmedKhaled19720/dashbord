# 🚀 Laravel Dashboard 

## Quick Start (TL;DR)
- Language: English only, Direction: LTR
- Admin lives at `/dashboard`; public frontend at `/`
- Document root must be `public/` and never create `public/dashboard`
- Dev:
  - `php artisan serve` → backend/admin
  - `npm run dev` → assets; if using a separate SPA, proxy `^/dashboard` → `http://localhost:8000`
- Build: output frontend assets to `public/assets` (e.g. `public/assets/front`)


## 📋 Overview

Admin dashboard built with Laravel 12 and Bootstrap, mounted under `/dashboard` to keep a clean separation between Frontend (public site) and Backend (admin). The dashboard is currently single-language (English only) with left‑to‑right (LTR) layout.

Language and direction:
- Language: English (en)
- Direction: LTR only

### 📁 Directory Structure (under /dashboard)

```
initial-dashboard/
├── app/
│   └── Http/Controllers/Dashboard/
│       ├── Auth/AuthController.php       # Admin auth
│       └── UserController.php            # Users CRUD
├── resources/
│   └── views/dashboard/
│       ├── auth/
│       │   ├── login.blade.php           # /dashboard/login
│       │   └── register.blade.php        # /dashboard/register
│       ├── home/index.blade.php          # /dashboard
│       ├── users/*                        # Users CRUD + profile
│       ├── components/errors.blade.php
│       └── layouts/{app,nav,sidebar,scripts,footer}.blade.php
├── routes/
│   └── web.php                           # Route::prefix('dashboard')->name('dashboard.')
└── public/
    ├── assets/                           # Place built frontend assets here (if any)
    ├── css/
    ├── js/
    └── img/
```

## 🌐 Frontend (Public Site)

The project is set up for a separate frontend at root `/` (public site), fully independent from the admin at `/dashboard`.

### 📁 Suggested Directory Structure (Frontend)

```
initial-dashboard/
├── resources/
│   └── views/front/
│       ├── layouts/{app,head,nav,footer}.blade.php
│       ├── pages/{home,about,contact}.blade.php
│       └── components/*
├── public/
│   └── assets/front/              # Production build output for frontend
│       ├── css/
│       ├── js/
│       └── img/
└── routes/
    └── web.php                    # Front routes mounted at '/'
```

### 🔌 Development
- Keep your SPA/MPA dev server separate (React/Vue/Vanilla). Proxy only admin paths:
  - Proxy `^/dashboard` → `http://localhost:8000`
- Frontend runs at `/`, admin remains at `/dashboard`.

### 🚀 Build & Deploy
- Build frontend to `public/assets/front`.
- Do not create `public/dashboard`. Keep document root pointing to `public`.

## ✨ Key Features

### 🔐 Authentication System
- **Login**: Secure login page with data validation
- **User Registration**: Registration form with password confirmation
- **Logout**: Secure session management
- **Page Protection**: Protected pages from unauthorized access

### 🎨 User Interface
- **Responsive Design**: Works on all devices (Desktop, Tablet, Mobile)
- **Bootstrap Templates**: Using the latest Bootstrap version for design
- **Boxicons**: Comprehensive icon set
- **Professional Colors**: Professional and consistent color scheme

### 📊 Main Dashboard
- **Sales Statistics**: Display total revenue and sales
- **Interactive Charts**: Financial data visualizations
- **Information Cards**: Organized display of important data
- **Order Statistics**: Order details by categories

### 🛠️ Reusable Components
- **Error Display Component**: Blade component for organized error messages
- **Multiple Layouts**: Flexible page layout system
- **Navigation Menus**: Collapsible sidebar navigation

## 🏗️ Project Structure (Admin)

```
initial-dashboard/
├── app/
│   ├── Http/Controllers/Dashboard/
│   │   ├── Auth/AuthController.php       # Admin auth
│   │   └── UserController.php            # Users CRUD
│   └── Models/
│       └── User.php                      # User model (+ isSuperAdmin)
├── resources/
│   └── views/
│       └── dashboard/
│           ├── auth/
│           │   ├── login.blade.php       # /dashboard/login
│           │   └── register.blade.php    # /dashboard/register
│           ├── home/index.blade.php      # /dashboard
│           ├── users/*                    # Users CRUD + profile
│           ├── components/errors.blade.php
│           └── layouts/{app,nav,sidebar}.blade.php
├── routes/
│   └── web.php                           # Routes with prefix('dashboard')
└── public/
    ├── css/                              # CSS
    ├── js/                               # JS
    └── img/                              # Assets
```

## 🚀 Installation & Setup

### Requirements
- PHP 8.2 or higher
- Composer
- Node.js and npm
- Database (SQLite pre-configured)

### Installation Steps

1. **Clone the project**
```bash
git clone https://github.com/iNote-tech/dashboards.git

```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Run database migrations**
```bash
php artisan migrate
```

5. **Start the application**
```bash
# Start the server
php artisan serve

# In a separate terminal - Start Vite
npm run dev
```

6. **Access the application (Admin)**
Open your browser and navigate to:
- Dashboard Home: `http://localhost:8000/dashboard`
- Login: `http://localhost:8000/dashboard/login`

## 🔧 Technical Features

### Authentication System
- **Data Validation**: Using Laravel Validation
- **Password Hashing**: Hash::make() for secure encryption
- **Session Management**: Session regeneration for security
- **Custom Error Messages**: Arabic language error messages

### Security
- **CSRF Protection**: Protection against CSRF attacks
- **Password Hashing**: Password encryption
- **Session Security**: Secure session management

## 📱 Available Pages

### Admin Routes (prefixed with /dashboard)
- `/dashboard` - Admin home (protected)
- `/dashboard/login` - Login page
- `/dashboard/register` - Registration page

### Authentication Functions
- `POST /dashboard/login` - Process login
- `POST /dashboard/register` - Process registration
- `POST /dashboard/logout` - Logout

## 🎨 Design & Interface

### Color Scheme
- **Primary**: Professional blue
- **Success**: Green for success
- **Danger**: Red for errors
- **Warning**: Yellow for warnings

### Components
- **Cards**: Information display cards
- **Charts**: Interactive charts
- **Forms**: Styled and attractive forms
- **Navigation**: Responsive navigation menus

## 🔍 Error Display Component

A reusable Blade component has been created for displaying error messages:

```blade
<x-errors />
```

### Features:
- Display all validation errors
- Responsive Bootstrap design
- Dismissible alert
- Descriptive icons

## 📊 Dashboard

### Displayed Statistics:

## 🛡️ Security

### Applied Protection:
- **CSRF Tokens**: In all forms
- **Password Hashing**: Password encryption
- **Session Management**: Secure session management
- **Input Validation**: Input data validation

## 🚀 Future Development

### Proposed Features:
- [ ] User Management
- [ ] Role and Permission System
- [ ] Advanced Admin Dashboard
- [ ] API Endpoints
- [ ] Notification System
- [ ] Multi-language Support

## 📝 Development Notes

### Important Files:
- `AuthController.php`: Authentication logic
- `errors.blade.php`: Error display component
- `web.php`: Route definitions
- `app.blade.php`: Main layout

### Applied Best Practices:
- Separation of logic from presentation
- Using Blade Components
- Data validation
- Session security

## 🤝 Contributing

Contributions are welcome! Please:
1. Fork the project
2. Create a new branch for the feature
3. Commit your changes
4. Create a Pull Request



**Developed with  Laravel 12**

---

## 🧩 Frontend Integration (Ready Now)

The project is prepared to host your Frontend immediately.

- App separation:
  - Frontend: lives at root `/` (public site)
  - Admin Dashboard: mounted at `/dashboard`

- Where to put frontend code:
  - During development, you can keep your frontend (React/Vue/Vanilla) in a separate app and run it on a dev server. Use a proxy for API/admin:
    - Proxy `^/dashboard` → `http://localhost:8000`
  - For production build, output static assets to `public/assets` (or any subfolder in `public/`). Example build output path: `public/assets`.

- Important constraints:
  - Do NOT create a physical folder named `public/dashboard`; it will conflict with the admin route prefix.
  - Language and direction: English only, LTR.
  - Web server document root must point to the `public` directory.

- Typical local setup:
  1) Start Laravel: `php artisan serve` (serves backend/admin at `http://localhost:8000/dashboard`)
  2) Start your frontend dev server (e.g. `npm run dev`) and proxy `/dashboard/**` to `http://localhost:8000`

- Deploying:
  - Build the frontend to `public/assets`
  - Keep admin accessible at `/dashboard`
  - Clear caches after deploy: `php artisan optimize:clear`

