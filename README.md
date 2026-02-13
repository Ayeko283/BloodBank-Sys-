# 🩸 Blood Bank Management System

A comprehensive web-based Blood Bank Management System designed to streamline blood donation, inventory management, and transfusion processes. Built with PHP, MySQL, and modern web technologies.

![Version](https://img.shields.io/badge/version-2.0.0-green.svg)
![PHP](https://img.shields.io/badge/PHP-5.6+-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)
![License](https://img.shields.io/badge/license-MIT-red.svg)

## 📋 Table of Contents
- [Features](#-features)
- [System Requirements](#-system-requirements)
- [Installation](#-installation)
- [Directory Structure](#-directory-structure)
- [Database Schema](#-database-schema)
- [User Roles](#-user-roles)
- [Module Documentation](#-module-documentation)
- [API Documentation](#-api-documentation)
- [Configuration](#-configuration)
- [Security Features](#-security-features)
- [Testing](#-testing)
- [Troubleshooting](#-troubleshooting)
- [Contributing](#-contributing)
- [License](#-license)

## ✨ Features

### 👥 Multi-User System
- **Donors** - Register, book appointments, view donation history, download certificates
- **Staff** - Record donations, manage inventory, process blood requests, crossmatching
- **Hospitals** - Request blood, track orders, view inventory availability
- **Admins** - Full system control, user management, reports, analytics

### 🩸 Blood Management
- Complete donor registration and management
- Blood donation recording with automatic inventory addition
- Component separation (Whole Blood, RBC, Plasma, Platelets, Cryoprecipitate)
- Expiry tracking with alerts
- Crossmatching and compatibility checking

### 📊 Analytics & Reporting
- Real-time dashboard with KPIs
- Donation trends and forecasts
- Financial reports and cost analysis
- Inventory valuation and wastage tracking
- Export to CSV/PDF

### 🔐 Security
- Role-based access control
- Password hashing with bcrypt
- CSRF protection
- Session management
- Audit logging
- XSS protection

### 📱 Responsive Design
- Mobile-friendly interface
- Works on all devices
- Clean, modern UI
- Accessible design

## 💻 System Requirements

### Server Requirements
- **Web Server**: Apache 2.4+ or Nginx
- **PHP**: Version 5.6 or higher (PHP 7.x, 8.x compatible)
- **MySQL**: Version 5.7 or higher
- **Extensions**: PDO, MySQLi, GD, OpenSSL, cURL

### Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)

### Hardware Recommendations
- **Minimum**: 1GB RAM, 1 CPU core, 10GB storage
- **Recommended**: 2GB RAM, 2 CPU cores, 20GB storage
- **Production**: 4GB RAM, 4 CPU cores, 50GB SSD

## 🚀 Installation

### Step 1: Download the System
```bash
git clone https://github.com/Ayeko283/blood-bank-system.git

cd blood-bank-system
