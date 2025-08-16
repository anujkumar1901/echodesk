# Laravel 10 + Vue 3 Notifications & Impersonation System

This project is a **Laravel 10** application with a **Vue 3** frontend, designed to:
- Manage users and their notification settings
- Allow an admin to post notifications (marketing, invoices, system)
- List notifications with filters (user, type, status, text search, hide expired)
- Impersonate users to view their dashboard and notifications
- Mark notifications as read

---

## Features

### Admin
- **User Listing**: View all users with unread notification counts.
- **Impersonation**: Click a user to log in as them without ending impersonation after browsing.
- **Notification Management**:
  - Post new notifications (type, text, expiration date, destination: user or all)
  - List all notifications with filters (user, type, status, search)
  - View details of each notification

### User
- **Dashboard**: Displays unread notification counter with a bell icon.
- **Notification List**: Click bell icon to view unread/read notifications.
- **Mark as Read**: Clicking a notification marks it as read.
- **Settings Form**:
  - Toggle on-screen notifications
  - Change email
  - Change phone number (validated with MessageBird or similar free API)

---

## Tech Stack

- **Backend**: Laravel 10 (PHP 8.1+)
- **Frontend**: Vue 3 + Vite + Bootstrap 5
- **Database**: MySQL / MariaDB
- **Notifications**: Laravel database notifications
- **Authentication**: Laravel Auth + custom impersonation
- **Validation**: Laravel Form Request validation (server-side), Bootstrap forms (client-side)
- **Phone Validation**: MessageBird API (or alternative free API)

---

## Installation

### Prerequisites
- PHP 8.1+
- Composer
- Node.js 18+ & npm
- MySQL 8+ (or MariaDB 10.6+)


### Steps
```bash
# Clone repo
git clone https://github.com/yourname/laravel-vue-notifications.git
cd laravel-vue-notifications

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Copy and configure .env
cp .env.example .env
php artisan key:generate

# Run migrations (include changes for notifications & users table)
php artisan migrate

# Seed database (optional demo data)
php artisan db:seed

# Build frontend
npm run dev   # for development
npm run build # for production

# Serve Laravel
php artisan serve

```
## admin credentials
- Please make sure to add values for Super Admin in your .env file
keys are [ADMIN_EMAIL and ADMIN_PASSWORD] after that run db seed again.