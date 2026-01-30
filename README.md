# PHP CRUD - User Management System

A modern, responsive, and feature-rich PHP CRUD application for managing user data with an attractive UI designed for all screen sizes.

## ✨ Features

### 📊 Database Enhancements
- **Personal Information**: Name, Email, Age, Phone, Address
- **Employment Details**: Department, Salary, Join Date, Employment Status
- **Timestamps**: Created At, Updated At

### 🎨 UI/UX Improvements
- **Modern Design**: Gradient backgrounds, smooth shadows, professional color scheme
- **Fully Responsive**:
  - Desktop: Advanced table display with all columns
  - Tablet: Optimized grid layout
  - Mobile: Card-based layout with collapsible details
  - Extra Small: Compact view for ultra-small screens
- **Interactive Elements**: Smooth animations, hover effects, form validation

### ✅ Core Functionality
- Add new users with comprehensive forms
- View all users in elegant table/card layouts
- Edit existing user information
- Delete users with confirmation modal
- Status indicators (Active, Inactive, On Leave)
- Department categorization with badges
- Salary tracking
- Employment date tracking

## 📦 Installation

1. Copy the `php-crud` folder to your XAMPP `htdocs` directory
2. Create database using init.sql:
   ```bash
   mysql -u root < init.sql
   ```
3. Update `config.php` with your database credentials
4. Open `http://localhost/php-crud/` in your browser

## 🚀 Technologies

- **Frontend**: Bootstrap 5.3.2, Font Awesome 6.4.0, Custom CSS, JavaScript
- **Backend**: PHP 7.4+, MySQL, PDO
- **Design**: Mobile-first, responsive, modern gradient UI

## 📱 Responsive Breakpoints

| Device | Width | Layout |
|--------|-------|--------|
| Desktop | 1200px+ | Full featured table |
| Tablet | 768px - 1199px | Grid layout |
| Mobile | 576px - 767px | Card view |
| Extra Small | < 360px | Compact cards |

## 🎯 Database Schema

```sql
Users Table:
- id (Primary Key)
- name, email, age, phone, address
- department, salary, join_date, status
- created_at, updated_at
```

## 🎨 Color Palette

- Primary: #0062E6 → #00C6FF
- Success: #10B981
- Danger: #EF4444
- Warning: #F59E0B
- Info: #06B6D4

## ⌨️ Keyboard Shortcuts

- **Alt + N**: Go to Add User page
- **Escape**: Go back (in forms)

## 🌐 Browser Support

Chrome, Firefox, Safari, Edge, and all modern mobile browsers (latest versions)

- This is a minimal example intended for local development.
- For production, add CSRF protection, stronger validation, and authentication.
