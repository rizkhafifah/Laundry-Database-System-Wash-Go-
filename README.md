# 🫧 Wash & Go - Laundry Management System
**Wash & Go** is a laundry management web application designed for modern laundry businesses. It features real-time order tracking for customers, and a robust management portal for staff.


## 🚀 Features

### **For Customers**
- **Live Order Tracking**: Track your laundry status in real-time using a unique Order ID.
- **Service Journey**: Visual representation of the laundry process from Washing to Pickup.
- **Responsive Navigation**: Seamless experience across mobile and desktop devices.
- **Futuristic UI**: A dark-themed, immersive interface with glowing accents and glassy components.

### **For Staff (Admin Portal)**
- **Dashboard Analytics**: Overview of total orders, pending tasks, and revenue.
- **Order Management**: Create new orders, manage customer data, and calculate costs automatically.
- **Status Control**: Quick status updates (Pending → Processing → Completed → Picked Up) with a dedicated management interface.
- **Secure Login**: Protected portal for authorized personnel.


## 🛠 Tech Stack

### **Frontend**
- **HTML5 & Tailwind CSS**: Utility-first styling for rapid, responsive UI development.
- **Glassmorphism UI**: Custom CSS for high-end aesthetic transparency and blur effects.
- **Lucide Icons**: Modern, clean vector icons for better accessibility and visual cues.
- **Responsive Layout**: Designed to work gracefully on all screen sizes.

### **Backend**
- **PHP 7.4+**: Robust server-side scripting for database interactions and session management.
- **MySQL / MariaDB**: Relational database for structured data storage (orders, customers, services, users).
- **Session Auth**: Secure PHP sessions for staff authentication.


## 📐 Project Structure
├── admin/              # Staff management portal files
│   ├── dashboard.php   # Main admin workspace
│   ├── login.php       # Staff authentication
│   └── logout.php      # Session termination
├── index.php           # Public landing page
├── track.php           # Order tracking interface
├── journey.php         # Process explanation page
├── services.php        # Price list and offerings
├── koneksi.php         # Database configuration
└── laundry_db.sql      # Database schema and seed data

