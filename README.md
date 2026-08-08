# 🗂️ DocuTRACK — Document Tracking System

A web-based **Document Tracking System** built with **PHP**, **CodeIgniter 4**, and **MySQL**. DocuTRACK helps users archive letters and documents, attach metadata, sync generated PDFs to Google Drive, and manage approvals, reports, and analytics.

## 🚀 Project Overview

DocuTRACK uses the **MVC architecture** from CodeIgniter 4 to provide a role-based document tracking experience.

Users can upload and archive letters, assign departments/services/tags, download document PDFs, and process payments. Administrators can approve user registrations, manage documents, generate reports, and monitor system analytics.

## 👥 User Roles

### 1. User

Users can:

* Register and log in.
* Create and archive document letters.
* Capture document images and convert them to PDF.
* View document details, tags, and status.
* Download archived documents as PDF.
* Mark documents as reserved.
* View personal profile and update details.
* Submit payments and track payment status.

### 2. Administrator

Administrators can:

* Approve or reject new users.
* Manage all user accounts.
* Review and manage archived documents.
* Sync or resync documents with Google Drive.
* Generate and view report data.
* Access analytics and document statistics.

## 📌 Key Features

| **Feature** | **Description** |
| --- | --- |
| **Document Archiving** | Capture letters/documents and save metadata such as subject, sender/receiver, department, service, and tags. |
| **Google Drive Sync** | Convert uploaded documents to PDF and upload them to Google Drive. |
| **PDF Download** | Generate and download PDFs for archived documents. |
| **User Registration** | Register users with email/password and require admin approval. |
| **Admin Approval** | Only approved users can log in and access the dashboard. |
| **Reports** | Generate report data filtered by date and letter type. |
| **Analytics** | View document statistics and usage insights. |
| **Tagging** | Tag documents for easier filtering and search. |
| **Departments & Services** | Manage document departments and service categories. |
| **Payments** | Record and manage payment transactions for document processing. |
| **Role-based Access** | Separate admin and regular user capabilities. |

## 🏗️ System Architecture

The project follows **Model-View-Controller (MVC)**:

* **Controllers** – Handle requests and application logic.
* **Models** – Manage database operations and business data.
* **Views** – Render user interface pages.
* **Routes** – Map URLs to controllers.

Core controllers:

* `Auth` — Registration, login, logout.
* `Dashboard` — Document dashboard and search/filter.
* `Letters` — View, create, edit, delete, reserve, sync, and download documents.
* `Payments` — Checkout and payment processing.
* `Profile` — User profile and account updates.
* `Admin` — User approval and reporting.
* `Analytics` — Document statistics and filtered data.

Core models:

* `UserModel`
* `LetterModel`
* `PaymentModel`
* `ReportModel`
* `TagModel`
* `ServiceModel`
* `DepartmentModel`
* `LetterTagModel`

## 🗄️ Database

Expected tables include:

* `users`
* `letters`
* `payments`
* `tags`
* `letter_tags`
* `departments`
* `services`

## 🔐 User Workflow

* New users register and wait for admin approval.
* Approved users can log in and archive documents.
* Admins can manage users, documents, and generate reports.

## 🛠️ Technologies Used

* PHP
* CodeIgniter 4
* MySQL / MariaDB
* HTML
* CSS
* JavaScript
* Composer
* TCPDF
* Google Drive API

## 💻 How to Install & Run

### 1. Install Requirements

Install:

* PHP 8.1 or higher
* Composer
* MySQL / MariaDB
* XAMPP, WAMP, or another local PHP environment

### 2. Clone the Repository

```bash
git clone https://github.com/chardoxx-3/Document-Tracking-System-DocuTrack.git
cd Document-Tracking-System-DocuTrack
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment

Copy the example environment file:

```bash
copy env .env
```

Update `.env` with your database settings:

```env
database.default.hostname = localhost
database.default.database = docutrack
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 5. Create the Database

Create a database and import the schema if provided.

### 6. Run the Server

```bash
php spark serve
```

Open:

```text
http://localhost:8080
```

## 🔄 Document Workflow

Capture a document image → Archive with metadata → Sync to Google Drive → Download PDF → Manage reports.

## 🎯 Project Purpose

This project demonstrates practical skills in web development, document management, user authentication, MVC architecture, file handling, and reporting.

## � System Preview

### Login
![Login](screenshots/login.png)

## �📎 Notes

* User registration requires admin approval.
* Google Drive sync requires valid Drive API credentials.
* The application uses `public/` as the webroot for deployment.
