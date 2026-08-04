# 💻 User Management System Dashboard

![Backend](https://img.shields.io/badge/Backend-PHP%208.x-purple?style=flat-square&logo=php)
![Database](https://img.shields.io/badge/Database-MySQL-blue?style=flat-square&logo=mysql)
![Frontend](https://img.shields.io/badge/Frontend-AJAX%20%2F%20JS-yellow?style=flat-square&logo=javascript)
![Deployment](https://img.shields.io/badge/Hosting-InfinityFree-brightgreen?style=flat-square)
![Status](https://img.shields.io/badge/Status-Live%20%26%20Deployed-success?style=flat-square)

A dynamic, full-stack web application designed to manage user records seamlessly. This project features a clean **PHP** backend integrated with a **MySQL** database, utilizing asynchronous **AJAX** requests to update user status instantly without requiring a full page reload.

---

## 🔗 Live Demo

You can access, explore, and test the live working application here:

👉🏻 **[Access Live Web Application](http://engineerfajr.infinityfreeapp.com/)**

---

## 🚀 Key Features & Operations

* **Interactive Data Submission:** Add new user records seamlessly via the clean front-end form interface.
* **Asynchronous Toggle Operations:** Instantly update user account statuses in real-time using JavaScript (`AJAX`) background execution.
* **Relational Database Management:** Backed by a relational **MySQL** database structure to securely store, update, and retrieve user attributes.

---

## 🛠️ System Architecture & File Structure

| Core File | Technical Purpose & Functionality |
| :--- | :--- |
| `index.php` | Main UI container rendering the HTML structure, CSS layout, and interactive AJAX JavaScript listeners. |
| `db.php` | Secure connection script bridging the web interface to the remote MySQL database instance. |
| `toggle.php` | Background endpoint processing asynchronous POST/GET requests to mutate status flags directly in SQL. |

---

## 🖼️ Deployment & System Setup

### 1. Web Hosting File Directory (`/htdocs`)

<img width="1498" height="769" alt="IMG_7469" src="https://github.com/user-attachments/assets/6c69dea2-dc99-4fd5-896e-b9633ec74d7e" />


### 2. Database Structure (`phpMyAdmin`)

<img width="1503" height="907" alt="IMG_7470" src="https://github.com/user-attachments/assets/98fc5691-48eb-4cb7-8e25-2fdf05ce77c7" />


---

## 📁 Repository Structure

```text
.
├── db.php                          # Database Connection Credentials & Configuration
├── index.php                       # Primary Frontend Layout & AJAX Controllers
├── toggle.php                      # Asynchronous Status Update Handler
└── README.md                       # Comprehensive Project Documentation & Technical Specs

```

---

## 🌸 Lead Engineer Info

* 👩🏻‍💻 Designer: Eng. Fajr Aldajani
* 🎓 Context: Smart Methods Summer Training Program (July 2026)
* 🏅 Project Status: Completed & Validated ✨
