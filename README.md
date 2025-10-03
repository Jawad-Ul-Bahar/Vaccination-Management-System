# 🏥 Online Vaccination Management System

[![PHP](https://img.shields.io/badge/PHP-7.4+-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange.svg)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.0+-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Active-brightgreen.svg)]()

A comprehensive web-based vaccination management system that connects parents, hospitals, and administrators to streamline the vaccination process for children. This system provides an efficient platform for managing appointments, tracking vaccine availability, and maintaining vaccination records.

## 🌟 Features

### 👨‍👩‍👧‍👦 For Parents
- **User Registration & Authentication** - Secure signup and login system
- **Child Profile Management** - Add and manage multiple children profiles
- **Hospital Search** - Find nearby hospitals with advanced search and filtering
- **Vaccine Search** - Search for specific vaccines and their availability
- **Appointment Booking** - Schedule vaccination appointments online
- **Vaccination Reports** - View complete vaccination history for children
- **Feedback System** - Rate and provide feedback on services
- **Profile Management** - Update personal information and preferences

### 🏥 For Hospitals
- **Hospital Registration** - Register and manage hospital profiles
- **Vaccine Inventory Management** - Add, update, and track vaccine stock
- **Appointment Management** - View and manage incoming appointments
- **Patient Records** - Access and update patient vaccination records
- **Dashboard Analytics** - View statistics and performance metrics
- **Status Updates** - Update appointment and vaccine status

### 👨‍💼 For Administrators
- **System Overview** - Comprehensive dashboard with key metrics
- **Hospital Management** - Approve and manage hospital registrations
- **Vaccine Management** - Oversee vaccine inventory across all hospitals
- **User Management** - Manage parent and hospital accounts
- **Reports & Analytics** - Generate detailed reports and insights
- **Feedback Management** - Review and respond to user feedback

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 8.0+
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Icons**: Font Awesome 6.4.2
- **Charts**: Chart.js
- **Server**: Apache (XAMPP)

## 📋 Prerequisites

Before running this project, make sure you have the following installed:

- **XAMPP** (Apache, MySQL, PHP) or similar local server environment
- **PHP 7.4** or higher
- **MySQL 8.0** or higher
- **Web Browser** (Chrome, Firefox, Safari, Edge)

## 🚀 Installation & Setup

### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/Online-Pharma.git
cd Online-Pharma
```

### 2. Database Setup
1. Start XAMPP and ensure Apache and MySQL services are running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Create a new database named `vaccination_system`
4. Import the `vaccination_system.sql` file into your database

### 3. Configuration
1. Update the database connection settings in `website-2/connection.php`:
```php
$servername = "localhost";
$username = "root";
$password = ""; // Your MySQL password
$database = "vaccination_system";
```

### 4. Deploy the Application
1. Copy the project folder to your XAMPP `htdocs` directory
2. Access the application via: `http://localhost/Online-Pharma/website-2/`

## 📁 Project Structure

```
Online-Pharma/
├── adminpanel/                 # Admin dashboard and management
│   ├── assets/                # CSS, JS, and image assets
│   ├── *.php                  # Admin panel PHP files
│   └── connection.php         # Database connection
├── website-2/                 # Main user interface
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript files
│   ├── img/                   # Images and media
│   ├── lib/                   # Third-party libraries
│   ├── *.php                  # Main application files
│   └── connection.php         # Database connection
├── vaccination_system.sql     # Database schema and sample data
├── Documentation.docx         # Project documentation
└── README.md                  # This file
```

## 🎯 Key Features in Detail

### 🔍 Advanced Search System
- **Hospital Search**: Find hospitals by name, location, or services
- **Vaccine Search**: Search vaccines by name, type, or availability
- **Real-time Filtering**: Dynamic filtering with AJAX for instant results

### 📅 Appointment Management
- **Smart Scheduling**: Book appointments with preferred hospitals
- **Status Tracking**: Real-time appointment status updates
- **Reminder System**: Automated notifications for upcoming appointments

### 📊 Analytics Dashboard
- **Real-time Statistics**: Live data on registrations, appointments, and vaccinations
- **Visual Charts**: Interactive charts showing trends and patterns
- **Performance Metrics**: Key performance indicators for administrators

### 🔐 Security Features
- **Session Management**: Secure user sessions and authentication
- **SQL Injection Protection**: Prepared statements for database queries
- **Input Validation**: Client and server-side validation
- **Role-based Access**: Different access levels for parents, hospitals, and admins

## 🎨 User Interface

The system features a modern, responsive design with:
- **Bootstrap 5** for responsive layout
- **Font Awesome** icons for better visual appeal
- **Custom CSS** for enhanced styling
- **Mobile-friendly** design for all devices
- **Intuitive Navigation** for easy user experience

## 📱 Screenshots

### Homepage
- Hero section with vaccination information
- Search functionality for hospitals and vaccines
- Service overview and testimonials

### Dashboard
- Comprehensive statistics and metrics
- Quick access to important features
- Visual charts and analytics

### Appointment Booking
- User-friendly appointment form
- Hospital and vaccine selection
- Date and time scheduling

## 🔧 Configuration Options

### Database Configuration
Update the connection parameters in both `connection.php` files:
```php
$servername = "your_server";
$username = "your_username";
$password = "your_password";
$database = "vaccination_system";
```

### Email Configuration
Configure email settings for notifications (if implemented):
```php
// Add email configuration in relevant files
$smtp_host = "your_smtp_host";
$smtp_port = 587;
$smtp_username = "your_email";
$smtp_password = "your_password";
```

## 🚀 Usage

### For Parents
1. **Register** an account on the homepage
2. **Add children** to your profile
3. **Search** for hospitals and vaccines
4. **Book appointments** for vaccinations
5. **Track** vaccination history and reports

### For Hospitals
1. **Register** as a hospital
2. **Add vaccine inventory** to your profile
3. **Manage appointments** from the dashboard
4. **Update** vaccine availability and status

### For Administrators
1. **Login** to the admin panel
2. **Manage** hospitals and users
3. **Oversee** system operations
4. **Generate** reports and analytics

## 🤝 Contributing

We welcome contributions to improve this project! Here's how you can help:

1. **Fork** the repository
2. **Create** a feature branch (`git checkout -b feature/AmazingFeature`)
3. **Commit** your changes (`git commit -m 'Add some AmazingFeature'`)
4. **Push** to the branch (`git push origin feature/AmazingFeature`)
5. **Open** a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards for PHP
- Use meaningful variable and function names
- Add comments for complex logic
- Test your changes thoroughly
- Update documentation as needed

## 🐛 Bug Reports

If you find a bug, please create an issue with:
- **Description** of the bug
- **Steps** to reproduce
- **Expected** vs **Actual** behavior
- **Screenshots** (if applicable)
- **Environment** details (PHP version, browser, etc.)

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Authors

- **Your Name** - *Initial work* - [Jawad-Ul-Bahar](https://github.com/Jawad-Ul-Bahar)

## 🙏 Acknowledgments

- Bootstrap team for the amazing framework
- Font Awesome for the beautiful icons
- PHP and MySQL communities for excellent documentation
- All contributors who helped improve this project

## 📞 Support

For support and questions:
- 📧 Email: jawadulbahar@gmail.com
- 💬 Create an issue on GitHub
- 📖 Check the documentation

## 🔮 Future Enhancements

- [ ] Mobile app development
- [ ] SMS notifications
- [ ] Email reminders
- [ ] Advanced reporting
- [ ] Multi-language support
- [ ] API development
- [ ] Integration with health systems
- [ ] Automated vaccine scheduling

---

<div align="center">

**⭐ Star this repository if you found it helpful!**

Made with ❤️ for better healthcare management

</div>
