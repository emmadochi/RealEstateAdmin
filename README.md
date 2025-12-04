# Real Estate Admin Portal

Multi-Department Internal Admin Portal for Real Estate Company

## 🚀 Technology Stack

- **Backend:** PHP 8+ with MVC Architecture
- **Database:** MySQL 8 with MySQLi (prepared statements)
- **Frontend:** HTML5, Bootstrap 5, jQuery, AJAX
- **Security:** CSRF protection, password hashing, input sanitization

## 📁 Project Structure

```
/
├── app/
│   ├── core/          # Core classes (Database, BaseModel, BaseController, Router, View)
│   ├── controllers/   # Application controllers
│   ├── models/        # Data models (extend BaseModel)
│   ├── views/         # View templates
│   ├── middleware/    # Route middleware
│   └── utilities/     # Utility classes (Security, Validator, FileUpload)
├── config/            # Configuration files
├── public/            # Web root (index.php, .htaccess)
├── routes/            # Route definitions
├── assets/            # CSS, JS, images
├── uploads/           # User-uploaded files
└── database/          # Migrations and seeds
```

## 🛠️ Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd realEstate-admin-portal
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure database**
   - Update `config/database.php` with your database credentials
   - Create the database: `realestate_portal`

4. **Set permissions**
   ```bash
   chmod -R 755 uploads/
   ```

5. **Configure web server**
   - Point document root to `/public` directory
   - Ensure mod_rewrite is enabled (Apache)
   - For XAMPP: Access via `http://localhost/5million/realEstate%20adimin%20portal/public`

## 🔧 Configuration

### Database Configuration
Edit `config/database.php`:
```php
return [
    'host' => 'localhost',
    'username' => 'your_username',
    'password' => 'your_password',
    'database' => 'realestate_portal',
];
```

### Application Configuration
Edit `config/config.php` to set:
- Base URL
- Timezone
- Upload limits
- Allowed file types

## 📝 Development

### Core Components

The application uses reusable core components to avoid code repetition:

- **BaseModel:** All models extend this for automatic CRUD operations
- **BaseController:** All controllers extend this for common methods
- **Database:** Singleton pattern for database connections
- **Router:** Clean URL routing with middleware support
- **Security:** CSRF tokens, input sanitization, password hashing
- **Validator:** Reusable validation system
- **FileUpload:** Secure file upload handler
- **View:** Layout system with helper functions

### Adding a New Module

1. Create Model (extends BaseModel)
   ```php
   class Property extends BaseModel {
       protected $table = 'properties';
   }
   ```

2. Create Controller (extends BaseController)
   ```php
   class PropertyController extends BaseController {
       public function index() {
           $property = new Property();
           $properties = $property->findAll();
           $this->render('properties/index', ['properties' => $properties]);
       }
   }
   ```

3. Create Views in `app/views/`

4. Add routes in `routes/web.php`

## 🔐 Security Features

- ✅ CSRF protection on all forms
- ✅ Prepared statements for all database queries
- ✅ Input sanitization (XSS prevention)
- ✅ Password hashing (bcrypt)
- ✅ Secure session management
- ✅ File upload validation
- ✅ Role-based access control (RBAC)

## 📊 Modules

- **Authentication & User Management**
- **Dashboard** (role-specific)
- **Property Management**
- **Marketing & Leads**
- **Media Unit**
- **Accounting & Finance**
- **Project/Field Unit**
- **Staff & Units Management**
- **Reporting & Analytics**

## 🧪 Testing

```bash
# Run tests (when implemented)
vendor/bin/phpunit
```

## 📄 License

Proprietary - Internal Use Only

## 👥 Development Team

Built with best practices and reusable components to minimize code duplication.

---

**Status:** Phase 1 (Foundation) - In Progress

