# SmartBazar - Online Canteen Management System

A comprehensive web-based canteen management system built with PHP and MySQL.

## Features

- **User Management**: Registration, login, and profile management
- **Vendor Management**: Vendor registration, approval, and management
- **Admin Dashboard**: Complete administrative control panel
- **Product Management**: Add, edit, and manage canteen products
- **Order System**: Place and track orders
- **Feedback System**: Customer feedback and rating system
- **Responsive Design**: Mobile-friendly interface

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Libraries**: PHPMailer for email functionality

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/zeel-0415/SmartBazar.git
   cd SmartBazar
   ```

2. Import the database:
   - Import `sql/canteen.sql` into your MySQL database

3. Configure database connection:
   - Update `config.php` with your database credentials

4. Start your local server (XAMPP/WAMP/MAMP)

5. Access the application at `http://localhost/SmartBazar`

## Database Setup

1. Create a MySQL database named `canteen`
2. Import the SQL file: `sql/canteen.sql`
3. Update database configuration in `config.php`

## File Structure

```
SmartBazar/
├── admin_dashboard.php    # Admin control panel
├── admin_login.php        # Admin authentication
├── index.php             # Home page
├── login.php             # User login
├── register.php          # User registration
├── vendor.php            # Vendor dashboard
├── vendor_form.php       # Vendor registration
├── vendors_list.php      # List of all vendors
├── config.php            # Database configuration
├── css/                  # Stylesheets
├── js/                   # JavaScript files
├── uploads/              # Uploaded files
├── sql/                  # Database files
└── vendor/               # PHP dependencies
```

## Usage

1. **Admin Access**: Login at `/admin_login.php`
2. **User Registration**: Create account at `/register.php`
3. **Vendor Registration**: Apply as vendor at `/vendor_form.php`
4. **User Login**: Access account at `/login.php`

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support, email zeelprajapati2003@gmail.com
