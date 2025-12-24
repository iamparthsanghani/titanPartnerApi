# Titan Group Partners API

A production-ready, enterprise-grade PHP REST API for managing services with pagination support. Built following industry best practices and security standards.

## 🚀 Features

- **Secure & Production-Ready**: Implements security best practices including input validation, SQL injection prevention, and secure headers
- **RESTful Design**: Clean, intuitive API endpoints following REST principles
- **Pagination Support**: Efficient pagination with metadata for frontend integration
- **Error Handling**: Comprehensive error handling with proper HTTP status codes
- **Configuration Management**: Environment-based configuration for different deployment environments
- **CORS Support**: Configurable Cross-Origin Resource Sharing (CORS) headers
- **Code Quality**: Enterprise-level code structure with separation of concerns, following SOLID principles
- **Documentation**: Comprehensive inline documentation and API documentation

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher / MariaDB 10.3 or higher
- PDO extension enabled
- Web server (Apache/Nginx) or PHP built-in server

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone https://github.com/iamparthsanghani/titanPartnerApi.git
cd titanPartnerApi
```

### 2. Configure Environment Variables

Copy the example environment file and configure it:

```bash
cp env.example .env
```

Edit `.env` file with your database credentials:

```env
DB_HOST=localhost
DB_NAME=titan_group
DB_USER=your_username
DB_PASS=your_password
DB_CHARSET=utf8mb4

APP_NAME=Titan Group Partners API
APP_VERSION=v1
APP_ENV=development

CORS_ALLOWED_ORIGINS=*
CORS_ALLOWED_METHODS=GET, OPTIONS
CORS_ALLOWED_HEADERS=Content-Type, Authorization
```

### 3. Database Setup

Create the database and table:

```sql
CREATE DATABASE titan_group;
USE titan_group;

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO services (service, description) VALUES
('Web Development', 'Custom web application development'),
('Mobile App Development', 'iOS and Android app development'),
('Cloud Services', 'Cloud infrastructure and deployment'),
('Consulting', 'Technical consulting services'),
('Support', '24/7 technical support');
```

### 4. Configure Web Server

#### Apache

Ensure `mod_rewrite` is enabled and create/update `.htaccess`:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
```

#### Nginx

```nginx
location / {
    try_files $uri $uri/ /items.php?$query_string;
}
```

## 📖 API Documentation

### Base URL

```
http://your-domain.com/api/
```

### Endpoints

#### Get Services (Paginated)

Retrieve a paginated list of services.

**Endpoint:** `GET /items.php`

**Query Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `page` | integer | No | 1 | Page number (minimum: 1) |
| `limit` | integer | No | 5 | Items per page (1-100) |

**Example Request:**

```bash
curl "http://your-domain.com/api/items.php?page=1&limit=10"
```

**Success Response (200 OK):**

```json
{
    "success": true,
    "api": "Titan Group Partners API",
    "version": "v1",
    "timestamp": "2025-01-27T10:30:00+00:00",
    "pagination": {
        "currentPage": 1,
        "limit": 10,
        "totalRecords": 25,
        "totalPages": 3,
        "hasNextPage": true,
        "hasPreviousPage": false
    },
    "data": [
        {
            "id": 1,
            "service": "Web Development",
            "description": "Custom web application development"
        },
        {
            "id": 2,
            "service": "Mobile App Development",
            "description": "iOS and Android app development"
        }
    ]
}
```

**Error Responses:**

**400 Bad Request** - Invalid pagination parameters:
```json
{
    "success": false,
    "api": "Titan Group Partners API",
    "version": "v1",
    "timestamp": "2025-01-27T10:30:00+00:00",
    "message": "Page must be a positive integer"
}
```

**405 Method Not Allowed** - Invalid HTTP method:
```json
{
    "success": false,
    "api": "version": "v1",
    "timestamp": "2025-01-27T10:30:00+00:00",
    "message": "Method not allowed"
}
```

**500 Internal Server Error** - Server/database error:
```json
{
    "success": false,
    "api": "Titan Group Partners API",
    "version": "v1",
    "timestamp": "2025-01-27T10:30:00+00:00",
    "message": "Failed to retrieve services"
}
```

## 🏗️ Project Structure

```
api/
├── config/
│   ├── config.php          # Application configuration & environment loading
│   └── database.php        # Database connection handler (Singleton pattern)
├── src/
│   ├── Response.php        # HTTP response handler with standardized formatting
│   ├── Validator.php       # Input validation and sanitization
│   ├── ServiceRepository.php  # Data access layer (Repository pattern)
│   └── ServiceController.php  # Request handling logic (Controller pattern)
├── items.php               # Main API endpoint (entry point)
├── .gitignore             # Git ignore rules
├── env.example            # Environment variables template
└── README.md              # This file
```

## 🔒 Security Features

- **SQL Injection Prevention**: All database queries use prepared statements with parameter binding
- **Input Validation**: Comprehensive validation of all user inputs
- **Security Headers**: X-Content-Type-Options, X-Frame-Options, X-XSS-Protection, HSTS
- **CORS Protection**: Configurable CORS headers to control cross-origin access
- **Error Handling**: Sensitive information not exposed in error messages in production
- **Environment-Based Config**: Sensitive credentials stored in environment variables, not in code

## 🎯 Code Quality Features

- **Separation of Concerns**: Clear separation between configuration, data access, business logic, and presentation
- **Design Patterns**: Singleton (Database), Repository (Data Access), Controller (Request Handling)
- **SOLID Principles**: Single Responsibility, Open/Closed, Dependency Inversion
- **Type Safety**: Type hints and strict type checking
- **Error Handling**: Comprehensive try-catch blocks with proper error logging
- **Documentation**: PHPDoc comments for all classes and methods
- **DRY Principle**: Reusable components and utilities

## 🧪 Testing

### Using PHP Built-in Server

```bash
cd api
php -S localhost:8000
```

### Test the API

```bash
# Get first page with default limit
curl http://localhost:8000/items.php

# Get specific page with custom limit
curl http://localhost:8000/items.php?page=2&limit=10

# Test invalid parameters
curl http://localhost:8000/items.php?page=-1
```

## 🚀 Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Configure proper `CORS_ALLOWED_ORIGINS` (avoid using `*`)
- [ ] Use strong database credentials
- [ ] Enable HTTPS/SSL
- [ ] Set up proper error logging
- [ ] Configure web server properly
- [ ] Set appropriate file permissions
- [ ] Remove or secure `.env` file (ensure it's in `.gitignore`)

### Environment Variables

| Variable | Description | Example |
|----------|-------------|---------|
| `DB_HOST` | Database host | `localhost` |
| `DB_NAME` | Database name | `titan_group` |
| `DB_USER` | Database username | `root` |
| `DB_PASS` | Database password | `password123` |
| `DB_CHARSET` | Database charset | `utf8mb4` |
| `APP_NAME` | Application name | `Titan Group Partners API` |
| `APP_VERSION` | API version | `v1` |
| `APP_ENV` | Environment (development/production) | `production` |
| `CORS_ALLOWED_ORIGINS` | Allowed CORS origins | `https://example.com` or `*` |
| `CORS_ALLOWED_METHODS` | Allowed HTTP methods | `GET, OPTIONS` |
| `CORS_ALLOWED_HEADERS` | Allowed headers | `Content-Type, Authorization` |

## 📝 Code Improvements Made

### Original Code Issues Fixed:

1. **Security Vulnerabilities**:
   - Hardcoded database credentials → Environment variables
   - No input validation → Comprehensive validation
   - Missing security headers → Full security header implementation
   - Weak error handling → Production-safe error handling

2. **Code Structure**:
   - Monolithic code → Separation of concerns (MVC-like structure)
   - No design patterns → Singleton, Repository, Controller patterns
   - Mixed responsibilities → Single Responsibility Principle

3. **Best Practices**:
   - No configuration management → Environment-based configuration
   - Basic error handling → Comprehensive exception handling
   - No code organization → Professional directory structure
   - Missing documentation → Complete PHPDoc comments

4. **Production Readiness**:
   - No logging → Error logging implemented
   - No CORS configuration → Flexible CORS setup
   - Basic pagination → Enhanced pagination with metadata
   - No validation → Input validation and sanitization

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is open source and available under the MIT License.

## 👤 Author

**Parth Sanghani**

- GitHub: [@iamparthsanghani](https://github.com/iamparthsanghani)

## 🙏 Acknowledgments

- Built with best practices and security standards in mind
- Following PHP-FIG PSR standards where applicable
- Enterprise-grade architecture and code quality

---

**Note**: This API has been refactored to production-grade standards with emphasis on security, maintainability, and scalability.

