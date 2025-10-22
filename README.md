# 🚗 RentMyCar.io

![PHP](https://img.shields.io/badge/Backend-PHP-blue?style=flat-square)
![MySQL](https://img.shields.io/badge/Database-MySQL-orange?style=flat-square)
![Frontend](https://img.shields.io/badge/Frontend-HTML%2FCSS-lightgrey?style=flat-square)
![Platform](https://img.shields.io/badge/Platform-XAMPP%20(macOS)-brightgreen?style=flat-square)
![Status](https://img.shields.io/badge/Status-Completed-success?style=flat-square)

---

## 🧩 Project Overview

**RentMyCar.io** is a dynamic, database-driven web application designed to simplify the process of managing and renting vehicles.  
Developed using **PHP** and **MySQL**, the system enables users to register, log in, and manage car listings securely through an intuitive web interface.  

The project emphasizes **backend development**, **SQL integration**, and **user authentication**, demonstrating full-stack proficiency using open-source technologies hosted locally on **XAMPP for macOS**.

---

## 💡 Key Features

- 🔐 **User Authentication:** Secure login and registration with session h andling  
- 🚘 **Car Management:** Add, update, and delete car listings dynamically  
- 📋 **Car Summary:** Display and organize car details efficiently  
- 🧭 **Intuitive Navigation:** Simple and clean interface for user accessibility  
- 🌙 **Dark Mode UI:** Modern, visually consistent layout design  

---

## 🧰 Technologies Used

| Category | Technology |
|-----------|-------------|
| **Frontend** | HTML, CSS |
| **Backend** | PHP |
| **Database** | MySQL |
| **Server Environment** | XAMPP (Apache + MySQL on macOS) |

---

## ⚙️ Installation & Setup Guide

Follow these steps to deploy the project locally using **XAMPP** on macOS:

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/RentMyCar.io.git
   ```

2. **Move the project folder** to the XAMPP directory:
   ```
   /Applications/XAMPP/htdocs/RentMyCar
   ```

3. **Start XAMPP**  
   - Enable **Apache** and **MySQL** services

4. **Import the database**
   - Go to [phpMyAdmin](http://localhost/phpmyadmin)  
   - Create a new database (e.g., `rentmycar_db`)  
   - Import the provided `.sql` file from the project folder

5. **Run the application**
   ```
   http://localhost/RentMyCar
   ```

---

## 🗂️ Folder Structure

```
RentMyCar/
├── assets/
│   ├── images/
│   └── css/
├── includes/
│   ├── config.php
│   ├── db_connect.php
│   └── session.php
├── pages/
│   ├── login.php
│   ├── register.php
│   ├── add_car.php
│   ├── edit_car.php
│   ├── car_list.php
│   ├── car_summary.php
│   └── about.php
├── index.php
└── README.md
```

---

## 💾 Database Schema

### `users` Table
| Field | Type | Description |
|--------|------|-------------|
| id | INT (Primary Key, Auto Increment) | Unique identifier |
| username | VARCHAR(50) | Registered user name |
| password | VARCHAR(255) | Encrypted password |
| phone | VARCHAR(20) | Contact number |

### `cars` Table
| Field | Type | Description |
|--------|------|-------------|
| car_id | INT (Primary Key, Auto Increment) | Unique car ID |
| car_name | VARCHAR(50) | Name of the car |
| model | VARCHAR(50) | Car model |
| mileage | VARCHAR(20) | Fuel efficiency |
| price | DECIMAL(10,2) | Rental price |
| image | VARCHAR(255) | Image path |
| owner_id | INT (Foreign Key) | References `users(id)` |

---

## 👥 Team Members

| Name | Student ID | Contribution |
|------|-------------|--------------|
| **Basit** | ST20321822 | Frontend design, layout styling |
| **Atharvkumar Sanjay Mundhe** | ST20317461 | Backend development, PHP–SQL integration |
| **Chukwubuikem** | ST20313143 | Documentation, wireframing, sitemap |

---

## 📚 References

1. Beard, C.L. (2024). *Designing a user-friendly sitemap UX.*  
   [Read Here](https://chesterbeard.medium.com/designing-a-user-friendly-sitemap-ux0a6e58afed1e)
2. Design Studio (2025). *10 Dark Mode UI Best Practices & Principles.*  
   [Visit](https://www.designstudio.com/dark-mode-ui-best-practices)
3. IBM (2025). *Accessibility Design Toolkit: Visual Design.*  
   [Read Here](https://www.ibm.com/able/toolkit/design/visual/)
4. Interaction Design Foundation (2016). *What is Navigation in UX/UI Design?*  
   [Read Here](https://www.interaction-design.org/literature/topics/navigation)

---

## 🏁 Conclusion

**RentMyCar.io** demonstrates practical application of full-stack development using **PHP** and **MySQL**, showcasing the team’s ability to design, develop, and deploy a functional database-driven web system.  
The project highlights clean architecture, scalability, and professional coding standards suitable for real-world applications in web technology.
