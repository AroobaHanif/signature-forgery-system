# Signature Forgery Detection System

A web-based application to detect forged signatures using AI/ML techniques, developed as a Final Year Project (FYP).

## 🔍 Overview

This system allows users to upload handwritten signatures and automatically verifies whether they are **genuine or forged** using a trained machine learning model. It supports both admin and client roles.

## ✨ Features

- 🖊️ Upload and verify signatures in real-time
- 🤖 AI-powered forgery detection (Python + ML model)
- 👤 User registration, login, and role-based dashboards
- 📊 Admin dashboard to manage users and view reports
- 📄 Downloadable verification reports
- 🔐 Secure authentication system

## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| AI/ML | Python (signature verification model) |
| Database | MySQL |

## 📁 Project Structure

```
signature-forgery-system/
├── model/               # Trained ML model files
├── sign_data/           # Signature training data
├── signatures/          # Uploaded signature images
├── uploads/             # General file uploads
├── verify_signature.php # Core verification page
├── verify_signature_api.py # Python AI backend
├── admin_dashboard.php  # Admin panel
├── client_dashboard.php # Client panel
├── login.php / register.php
├── db.php               # Database connection
└── signature_forgery_system.sql  # Database schema
```

## ⚙️ Setup Instructions

> **Please read `MUST READ BEFORE RUNNING.txt` before setup.**

1. **Clone the repository**
   ```bash
   git clone https://github.com/AroobaHanif/signature-forgery-system.git
   ```

2. **Import the database**
   - Open phpMyAdmin
   - Create a new database (e.g., `signature_forgery_db`)
   - Import `signature_forgery_system.sql`

3. **Configure DB connection**
   - Open `db.php` and update your database credentials

4. **Install Python dependencies**
   ```bash
   pip install -r requirements.txt
   ```

5. **Run the AI setup**
   - Follow instructions in `README_AI_SETUP.md`

6. **Start the server**
   - Place the project in your `htdocs` (XAMPP) or `www` (WAMP) folder
   - Start Apache & MySQL from your local server panel
   - Visit `http://localhost/signature-forgery-system/login.php`

## 👩‍💻 Developed By

**Arooba Hanif** and other members
Final Year Project — BS Computer Science  
