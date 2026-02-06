# Union Voting System

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

A modern, secure, and user-friendly web-based voting system designed for union elections. This system enables organizations to conduct transparent and efficient digital elections with real-time results tracking.

## 🎯 Features

### For Voters
- **User Registration**: Self-service voter registration with unique voter ID
- **Secure Authentication**: Password-protected login system with encrypted credentials
- **Interactive Voting Interface**: Modern, intuitive UI with candidate profiles and platforms
- **Progress Tracking**: Visual progress bar showing voting completion status
- **Vote Review**: Review all selections before final submission
- **Ballot Summary**: Printable voting receipt for personal records
- **One Vote Per Position**: System ensures voters can only vote once per position

### For Administrators
- **Real-time Results Dashboard**: Live vote counting with visual analytics
- **Candidate Management**: Add, edit, and remove candidates with photo uploads
- **Position Management**: Configure voting positions and descriptions
- **Voter Management**: Manage registered voters and their access
- **Statistical Overview**: Comprehensive voting statistics and turnout rates
- **Printable Reports**: Generate and print election results
- **Winner Tracking**: Automatic identification of leading candidates

### Technical Features
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- **Database Auto-Setup**: Automatic database and table creation on first run
- **Transaction Safety**: Vote recording uses database transactions for data integrity
- **Photo Upload Support**: Candidate photo management with file validation
- **Avatar Generation**: Automatic avatar generation for candidates without photos
- **Session Management**: Secure session handling for user authentication
- **SQL Injection Protection**: Prepared statements for all database queries
- **Password Encryption**: Bcrypt hashing for secure password storage

## 📋 System Requirements

- **Web Server**: Apache (XAMPP, WAMP, LAMP, or MAMP)
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher / MariaDB 10.1 or higher
- **Browser**: Modern web browser (Chrome, Firefox, Safari, Edge)
- **Storage**: Minimum 50MB for application and uploads

## 🗂️ Project Structure

```
voting_system/
├── admin/                      # Admin panel files
│   ├── dashboard.php          # Admin dashboard with results
│   ├── manage_candidates.php  # Candidate CRUD operations
│   ├── manage_positions.php   # Position management
│   └── manage_voters.php      # Voter management
├── assets/                     # Static assets
│   └── generate_avatar.php    # Avatar generation script
├── auth/                       # Authentication modules
│   ├── login.php             # Login processing
│   ├── logout.php            # Logout handler
│   └── process_registration.php # Registration processing
├── config/                     # Configuration files
│   └── database.php          # Database connection & setup
├── setup/                      # Setup scripts
│   ├── create_default_users.php    # Create default admin/voter
│   ├── create_dummy_candidates.php # Generate sample candidates
│   └── create_positions.php        # Create voting positions
├── SQL/                        # Database exports
│   └── union_voting_db.sql   # Complete database dump
├── uploads/                    # User uploads
│   └── candidates/           # Candidate photos
├── index.php                   # Login page
├── register.php               # Voter registration
├── dashboard.php              # Voter dashboard & voting interface
├── vote.php                   # Vote processing
├── thank_you.php             # Post-vote confirmation
└── README.md                  # This file
```

## 🎨 Design Highlights

- **Modern Gradient UI**: Beautiful purple gradient theme throughout
- **Smooth Animations**: Fade-in effects and hover transitions
- **Card-Based Layout**: Clean, organized content presentation
- **Progress Indicators**: Visual feedback for voting progress
- **Responsive Tables**: Mobile-friendly data tables
- **Modal Dialogs**: Non-intrusive edit and delete confirmations
- **Icon Integration**: Font Awesome icons for enhanced UX

## 🔒 Security Features

1. **Password Hashing**: All passwords stored using PHP's `password_hash()` with bcrypt
2. **Prepared Statements**: Protection against SQL injection attacks
3. **Session Management**: Secure session handling with proper validation
4. **Access Control**: Role-based access (Admin vs Voter)
5. **Input Validation**: Server-side and client-side form validation
6. **File Upload Security**: Validated file types and secure storage
7. **CSRF Protection**: Form token validation (can be enhanced)
8. **XSS Prevention**: Output escaping with `htmlspecialchars()`

## 📊 Database Schema

### Tables

**users**
- `id` (Primary Key)
- `username` (Unique)
- `password` (Hashed)
- `full_name`
- `voter_id` (Unique)
- `is_admin` (Boolean)
- `created_at` (Timestamp)

**positions**
- `id` (Primary Key)
- `position_name`
- `description`
- `created_at` (Timestamp)

**candidates**
- `id` (Primary Key)
- `position_id` (Foreign Key → positions)
- `full_name`
- `photo`
- `platform`
- `created_at` (Timestamp)

**votes**
- `id` (Primary Key)
- `voter_id` (Foreign Key → users)
- `candidate_id` (Foreign Key → candidates)
- `position_id` (Foreign Key → positions)
- `voted_at` (Timestamp)

## 🚀 Quick Start

See the [USER_MANUAL.md](USER_MANUAL.md) for detailed installation and usage instructions.

## 📝 Default Credentials

After running the setup scripts:

**Admin Account**
- Voter ID: `ADMIN001`
- Password: `password`

**Test Voter Account**
- Voter ID: `VOTER001`
- Password: `password`

⚠️ **Important**: Change these default passwords immediately in production!

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **CSS Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.0.0
- **Server**: Apache (via XAMPP)

## 📱 Browser Compatibility

- ✅ Google Chrome (Latest)
- ✅ Mozilla Firefox (Latest)
- ✅ Safari (Latest)
- ✅ Microsoft Edge (Latest)
- ✅ Mobile Browsers (iOS Safari, Chrome Mobile)

## 🤝 Contributing

Contributions, issues, and feature requests are welcome! Feel free to check the issues page.

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

**Elziakim Pegar** (a.k.a. **m1k0yw0rkz**)

- GitHub: [@kimpegar00007](https://github.com/kimpegar00007)

## 🙏 Acknowledgments

- Bootstrap team for the excellent CSS framework
- Font Awesome for the comprehensive icon library
- PHP community for security best practices
- All contributors and testers

## 📞 Support

For support, please open an issue in the GitHub repository or contact the author.

## 🔄 Version History

- **v1.0.0** (2025) - Initial release
  - Complete voting system implementation
  - Admin dashboard with real-time results
  - Voter registration and authentication
  - Candidate and position management
  - Responsive design for all devices

---

**Made with ❤️ by Elziakim Pegar (m1k0yw0rkz)**
