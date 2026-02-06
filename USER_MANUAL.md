# Union Voting System - User Manual

## Table of Contents

1. [Introduction](#introduction)
2. [Installation Guide](#installation-guide)
3. [Initial Setup](#initial-setup)
4. [User Guide](#user-guide)
5. [Administrator Guide](#administrator-guide)
6. [Troubleshooting](#troubleshooting)
7. [FAQ](#faq)

---

## Introduction

The Union Voting System is a comprehensive web-based application designed to facilitate secure and transparent electronic voting for union elections. This manual provides step-by-step instructions for installation, configuration, and usage.

### Key Benefits

- **Secure**: Password-protected with encrypted credentials
- **Transparent**: Real-time vote counting and results
- **User-Friendly**: Intuitive interface for voters and administrators
- **Efficient**: Eliminates paper ballots and manual counting
- **Accessible**: Works on any device with a web browser

---

## Installation Guide

### Prerequisites

Before installing the Union Voting System, ensure you have:

1. **XAMPP** (or similar LAMP/WAMP/MAMP stack)
   - Download from: https://www.apachefriends.org/
   - Includes Apache, MySQL, and PHP

2. **Web Browser**
   - Chrome, Firefox, Safari, or Edge (latest version)

3. **Text Editor** (optional, for configuration)
   - VS Code, Sublime Text, or Notepad++

### Step 1: Download and Extract

1. Download the voting system files
2. Extract the folder to your web server directory:
   - **XAMPP (Windows)**: `C:\xampp\htdocs\voting_system`
   - **XAMPP (Mac)**: `/Applications/XAMPP/xamppfiles/htdocs/voting_system`
   - **XAMPP (Linux)**: `/opt/lampp/htdocs/voting_system`

### Step 2: Start XAMPP

1. Open XAMPP Control Panel
2. Start **Apache** server
3. Start **MySQL** database server
4. Verify both services show "Running" status

![XAMPP Control Panel](https://via.placeholder.com/600x200?text=XAMPP+Control+Panel)

### Step 3: Configure Database Connection

The system automatically creates the database on first run. However, if you need to customize the database settings:

1. Open `config/database.php` in a text editor
2. Modify the following constants if needed:

```php
define('DB_HOST', 'localhost');      // Database host
define('DB_USER', 'root');           // Database username
define('DB_PASS', '');               // Database password (empty by default)
define('DB_NAME', 'union_voting_db'); // Database name
```

3. Save the file

### Step 4: Access the Application

1. Open your web browser
2. Navigate to: `http://localhost/voting_system`
3. The system will automatically:
   - Create the database
   - Create all required tables
   - Set up the schema

### Step 5: Import Sample Data (Optional)

To quickly test the system with sample data:

#### Option A: Using phpMyAdmin

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select the `union_voting_db` database
3. Click on the **Import** tab
4. Choose file: `SQL/union_voting_db.sql`
5. Click **Go** to import

#### Option B: Using Setup Scripts

1. Navigate to: `http://localhost/voting_system/setup/create_default_users.php`
   - Creates admin and test voter accounts
2. Navigate to: `http://localhost/voting_system/setup/create_positions.php`
   - Creates 11 union positions
3. Navigate to: `http://localhost/voting_system/setup/create_dummy_candidates.php`
   - Creates 33 sample candidates

### Step 6: Verify Installation

1. Go to: `http://localhost/voting_system`
2. You should see the login page
3. Try logging in with default credentials:
   - **Voter ID**: `ADMIN001`
   - **Password**: `password`

✅ **Installation Complete!**

---

## Initial Setup

### Creating Your First Admin Account

If you didn't import sample data:

1. Go to: `http://localhost/voting_system/register.php`
2. Fill in the registration form:
   - **Full Name**: Your name
   - **Username**: Choose a username
   - **Student/Employee ID**: This becomes your Voter ID
   - **Password**: Minimum 8 characters
   - **Confirm Password**: Re-enter password
3. Click **Register**

4. Manually set admin privileges:
   - Open phpMyAdmin
   - Navigate to `union_voting_db` → `users` table
   - Find your user record
   - Change `is_admin` from `0` to `1`
   - Click **Go** to save

### Setting Up Positions

1. Log in as administrator
2. Go to **Manage Positions**
3. Click **Add New Position**
4. Enter:
   - **Position Name**: e.g., "President"
   - **Description**: Role description
5. Click **Add Position**
6. Repeat for all positions needed

### Adding Candidates

1. Log in as administrator
2. Go to **Manage Candidates**
3. Fill in the form:
   - **Position**: Select from dropdown
   - **Full Name**: Candidate's name
   - **Photo**: Upload image (optional)
   - **Platform**: Candidate's platform/manifesto
4. Click **Add Candidate**
5. Repeat for all candidates

### Registering Voters

Voters can self-register at: `http://localhost/voting_system/register.php`

Or administrators can manually add voters through phpMyAdmin.

---

## User Guide

### For Voters

#### Registering to Vote

1. Navigate to the registration page
2. Complete the registration form
3. Remember your **Voter ID** and **Password**
4. Click **Register**
5. You'll be redirected to the login page

#### Logging In

1. Go to: `http://localhost/voting_system`
2. Enter your **Voter ID**
3. Enter your **Password**
4. Click **Login**

#### Casting Your Vote

1. After login, you'll see the voting dashboard
2. Review the **How to Vote** instructions
3. Use the position navigation buttons at the top
4. For each position:
   - Read candidate profiles
   - Review their platforms
   - Click on a candidate card to select
   - The system auto-advances to the next position
5. Complete all positions (progress bar shows completion)
6. Click **Review and Submit Votes**

#### Reviewing Your Ballot

1. A summary modal will appear showing all your selections
2. Review each position and selected candidate
3. Options:
   - **Close**: Go back and change votes
   - **Print Summary**: Print your ballot for records
   - **Confirm and Submit**: Finalize your votes

#### After Voting

1. You'll see a confirmation page
2. Your votes are recorded and cannot be changed
3. You can log out or view results (if enabled)

### Important Notes for Voters

- ⚠️ You can only vote **once per position**
- ⚠️ Once submitted, votes **cannot be changed**
- ⚠️ Keep your Voter ID and password secure
- ⚠️ Do not share your login credentials
- ✅ You can print your ballot summary for records

---

## Administrator Guide

### Accessing Admin Dashboard

1. Log in with admin credentials
2. You'll be automatically redirected to the admin dashboard
3. Dashboard shows:
   - Total registered voters
   - Number of votes cast
   - Voter turnout percentage
   - Real-time results by position

### Managing Positions

#### Adding a Position

1. Click **Manage Positions**
2. Fill in the form:
   - Position Name
   - Description
3. Click **Add Position**

#### Editing a Position

1. Find the position in the list
2. Click the **Edit** button (pencil icon)
3. Modify the details
4. Click **Save Changes**

#### Deleting a Position

1. Find the position in the list
2. Click the **Delete** button (trash icon)
3. Confirm deletion
4. ⚠️ This will also delete associated candidates and votes

### Managing Candidates

#### Adding a Candidate

1. Click **Manage Candidates**
2. Fill in the form:
   - Select Position
   - Enter Full Name
   - Upload Photo (JPG, PNG, GIF)
   - Enter Platform/Manifesto
3. Click **Add Candidate**

#### Editing a Candidate

1. Find the candidate in the table
2. Click **Edit** button
3. Modify details
4. Upload new photo (optional)
5. Click **Save Changes**

#### Deleting a Candidate

1. Find the candidate in the table
2. Click **Delete** button
3. Confirm deletion
4. ⚠️ This will also delete votes for this candidate

### Managing Voters

1. Click **Manage Voters**
2. View all registered voters
3. Options:
   - View voter details
   - Check voting status
   - Remove voters (if needed)
   - Reset passwords (manual via database)

### Viewing Results

#### Real-Time Results

1. Admin dashboard shows live results
2. Results are organized by position
3. Click on a position to expand details
4. Each candidate shows:
   - Number of votes
   - Percentage of total votes
   - Leading candidate badge

#### Generating Reports

1. Click the **Print** button (floating button)
2. All positions expand automatically
3. Use browser's print function
4. Save as PDF or print to paper

### System Settings

1. Navigate to **System Settings** section
2. Configure:
   - Voting Status (Open/Closed)
   - Other system parameters

---

## Troubleshooting

### Common Issues

#### Issue: "Connection failed" error

**Solution:**
1. Ensure MySQL is running in XAMPP
2. Check database credentials in `config/database.php`
3. Verify database exists: `union_voting_db`

#### Issue: "Cannot login" with correct credentials

**Solution:**
1. Verify user exists in database
2. Check if password was hashed correctly
3. Try resetting password through database
4. Clear browser cache and cookies

#### Issue: Photos not uploading

**Solution:**
1. Check `uploads/candidates/` folder exists
2. Verify folder has write permissions (777 on Linux/Mac)
3. Ensure file size is under PHP upload limit
4. Check file type is allowed (JPG, PNG, GIF)

#### Issue: "Already voted" error when trying to vote

**Solution:**
1. Check `votes` table in database
2. Verify if votes exist for that user
3. If error is incorrect, delete user's votes from database
4. User can then vote again

#### Issue: Blank page or white screen

**Solution:**
1. Enable PHP error reporting
2. Check Apache error logs
3. Verify all PHP files are properly closed
4. Check for syntax errors in PHP files

#### Issue: Database not created automatically

**Solution:**
1. Manually create database in phpMyAdmin:
   ```sql
   CREATE DATABASE union_voting_db;
   ```
2. Import `SQL/union_voting_db.sql`
3. Or run the setup scripts

### Getting Help

If you encounter issues not covered here:

1. Check Apache error logs:
   - XAMPP: `xampp/apache/logs/error.log`
2. Check PHP error logs
3. Enable error display in PHP:
   ```php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```
4. Contact the developer: Elziakim Pegar (m1k0yw0rkz)

---

## FAQ

### General Questions

**Q: Can voters change their votes after submission?**  
A: No, votes are final once submitted to ensure election integrity.

**Q: Can I see who voted for whom?**  
A: The system records votes but maintains ballot secrecy. Admins can see vote counts but not individual voter choices linked to identities.

**Q: How many positions can I create?**  
A: Unlimited. The system supports any number of positions.

**Q: Can I have multiple candidates per position?**  
A: Yes, you can add as many candidates as needed for each position.

**Q: Is the system secure?**  
A: Yes, it uses password hashing, prepared statements, and session management for security.

### Technical Questions

**Q: What PHP version is required?**  
A: PHP 7.4 or higher is recommended.

**Q: Can I use this on a live server?**  
A: Yes, but ensure you:
- Change default passwords
- Use HTTPS
- Secure file permissions
- Regular backups
- Update PHP and MySQL

**Q: How do I backup the database?**  
A: Use phpMyAdmin Export feature or run:
```bash
mysqldump -u root union_voting_db > backup.sql
```

**Q: Can I customize the design?**  
A: Yes, modify the CSS in the `<style>` sections of each PHP file or create a separate CSS file.

**Q: How do I reset the election?**  
A: Truncate the `votes` table in phpMyAdmin:
```sql
TRUNCATE TABLE votes;
```

**Q: Can I export results to Excel?**  
A: Currently, you can print results to PDF. Excel export can be added with additional development.

### Voting Process Questions

**Q: What happens if a voter closes the browser mid-voting?**  
A: Votes are only recorded after final submission. Partial votes are not saved.

**Q: Can voters vote from mobile devices?**  
A: Yes, the system is fully responsive and works on all devices.

**Q: How long does voting take?**  
A: Typically 5-10 minutes depending on the number of positions.

**Q: Can I vote offline?**  
A: No, an active internet/network connection is required.

---

## System Maintenance

### Regular Maintenance Tasks

1. **Backup Database**: Weekly or before major events
2. **Clear Old Sessions**: Periodically clear PHP session files
3. **Update Software**: Keep PHP and MySQL updated
4. **Monitor Logs**: Check error logs regularly
5. **Test Functionality**: Verify system before elections

### Pre-Election Checklist

- [ ] Database backed up
- [ ] All positions created
- [ ] All candidates added with photos
- [ ] Voters registered
- [ ] Test voting process
- [ ] Admin access verified
- [ ] Results dashboard tested
- [ ] Print functionality tested
- [ ] Default passwords changed

### Post-Election Tasks

- [ ] Export final results
- [ ] Generate reports
- [ ] Archive database
- [ ] Notify voters of results
- [ ] Document any issues
- [ ] Plan improvements for next election

---

## Security Best Practices

### For Administrators

1. **Change Default Passwords**: Immediately change ADMIN001 password
2. **Use Strong Passwords**: Minimum 12 characters with mixed case, numbers, symbols
3. **Limit Admin Access**: Only give admin rights to trusted individuals
4. **Regular Backups**: Backup database before and after elections
5. **Monitor Access**: Check for suspicious login attempts
6. **Update Software**: Keep all components updated
7. **Use HTTPS**: Enable SSL/TLS for production deployments

### For Voters

1. **Keep Credentials Private**: Never share your Voter ID or password
2. **Verify URL**: Ensure you're on the correct voting website
3. **Log Out**: Always log out after voting
4. **Secure Device**: Vote from a secure, private device
5. **Report Issues**: Immediately report any suspicious activity

---

## Contact & Support

**Developer**: Elziakim Pegar (m1k0yw0rkz)

**GitHub**: [@m1k0yw0rkz](https://github.com/m1k0yw0rkz)

For technical support, bug reports, or feature requests, please open an issue on the GitHub repository.

---

## Appendix

### Database Schema Reference

```sql
-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    voter_id VARCHAR(50) UNIQUE NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Positions Table
CREATE TABLE positions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    position_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Candidates Table
CREATE TABLE candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    position_id INT,
    full_name VARCHAR(100) NOT NULL,
    photo VARCHAR(255),
    platform TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (position_id) REFERENCES positions(id)
);

-- Votes Table
CREATE TABLE votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voter_id INT,
    candidate_id INT,
    position_id INT,
    voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (voter_id) REFERENCES users(id),
    FOREIGN KEY (candidate_id) REFERENCES candidates(id),
    FOREIGN KEY (position_id) REFERENCES positions(id)
);
```

### File Permissions (Linux/Mac)

```bash
# Set proper permissions
chmod 755 /path/to/voting_system
chmod 755 /path/to/voting_system/uploads
chmod 777 /path/to/voting_system/uploads/candidates
chmod 644 /path/to/voting_system/*.php
chmod 644 /path/to/voting_system/config/*.php
```

### Useful SQL Queries

```sql
-- Count total votes
SELECT COUNT(*) FROM votes;

-- Count votes per candidate
SELECT c.full_name, COUNT(v.id) as vote_count
FROM candidates c
LEFT JOIN votes v ON c.id = v.candidate_id
GROUP BY c.id;

-- Check voter turnout
SELECT 
    (SELECT COUNT(DISTINCT voter_id) FROM votes) as voted,
    (SELECT COUNT(*) FROM users WHERE is_admin = 0) as total_voters;

-- Reset all votes (use with caution!)
TRUNCATE TABLE votes;
```

---

**Document Version**: 1.0.0  
**Last Updated**: February 2026  
**Author**: Elziakim Pegar (m1k0yw0rkz)

---

*Thank you for using the Union Voting System!*
