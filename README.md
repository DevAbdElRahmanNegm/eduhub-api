# EduHub - E-Learning Platform API

A robust RESTful API for an e-learning platform built with Laravel, featuring comprehensive course management, student progress tracking, and flexible pricing models.

## 🚀 Features

- **JWT Authentication** - Secure token-based authentication
- **Course Management** - Complete CRUD operations for courses and lessons
- **Sequential Learning** - Lessons with prerequisites and ordered completion
- **Progress Tracking** - Real-time tracking of student progress
- **Auto Certification** - Automatic certificate generation upon course completion
- **Flexible Pricing** - Support for one-time, subscription, and bundle pricing models
- **Performance Optimized** - Caching, database indexes, and N+1 query prevention
- **Rate Limiting** - 100 requests/minute for authenticated users
- **Repository Pattern** - Clean architecture with separation of concerns
- **Error Handling** - Comprehensive custom exceptions with proper HTTP status codes

## 📋 Requirements

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Laravel 10.x

## 🛠️ Installation

### 1. Clone the Repository
```bash
git clone https://github.com/DevAbdElRahmanNegm/eduhub-api
cd EduHub
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

### 4. Configure Database
Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eduhub
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Import Database
**Option 1: Using SQL File**
```bash
mysql -u root -p eduhub < database.sql
```

**Option 2: Run Migrations & Seeders**
```bash
php artisan migrate
php artisan db:seed
```

### 6. Storage Link (Optional)
```bash
php artisan storage:link
```

### 7. Start Development Server
```bash
php artisan serve
```

The API will be available at: `http://localhost:8000`

## 📚 Documentation

For complete API documentation with all endpoints, request/response examples, and Postman collection, see:

📖 **[API_DOCS.md](API_DOCS.md)**

## 🔑 Default Credentials

After seeding the database, you can use these credentials:

### Admin Account
```
Email: admin@eduhub.com
Password: password
```

### Instructor Accounts
```
Email: instructor1@eduhub.com
Password: password

Email: instructor2@eduhub.com
Password: password
```

### Sample Students
20 student accounts are created automatically (check database after seeding)

## 📁 Project Structure

```
app/
├── Console/           # Artisan commands
├── Enums/            # Enum classes for status values
├── Exceptions/       # Custom exception classes
│   └── Enrollment/   # Enrollment-related exceptions
├── Http/
│   ├── Controllers/  # API controllers
│   ├── Middleware/   # Custom middleware
│   ├── Requests/     # Form validation requests
│   └── Resources/    # API response resources
├── Models/           # Eloquent models
├── Notifications/    # Notification classes
├── Repositories/     # Repository pattern implementation
│   └── Interfaces/   # Repository interfaces
├── Services/         # Business logic layer
└── Traits/           # Reusable traits

database/
├── migrations/       # Database migrations
└── seeders/         # Database seeders

routes/
└── api.php          # API routes definition
```

## 🗄️ Database Schema

### Core Tables

- **users** - Students, instructors, and admins
- **courses** - Course information with categories and difficulty levels
- **lessons** - Course lessons with ordering and prerequisites
- **enrollments** - Student course enrollments with payment tracking
- **progress** - Lesson completion tracking per student
- **pricing_plans** - Flexible pricing options per course
- **certificates** - Auto-generated completion certificates

### Relationships

- User hasMany Courses (as instructor)
- User hasMany Enrollments
- Course hasMany Lessons
- Course hasMany PricingPlans
- Lesson belongsTo Course
- Lesson belongsTo Lesson (prerequisite)
- Enrollment belongsTo User
- Enrollment belongsTo Course
- Progress belongsTo User, Lesson, Enrollment

## 🏗️ Architecture

### Repository Pattern
All database queries are abstracted through repositories, making the code more testable and maintainable.

### Service Layer
Business logic is separated from controllers into dedicated service classes:
- `CourseService` - Course and enrollment logic
- `LessonService` - Lesson completion logic
- `UserService` - User management and authentication
- `CourseCompletionService` - Certificate generation and notifications
- `ProgressService` - Progress tracking calculations

### Custom Exceptions
Domain-specific exceptions provide clear error messages:
- `CourseNotFoundException`
- `AlreadyEnrolledException`
- `NotEnrolledException`
- `LessonAlreadyCompletedException`
- `PrerequisiteNotCompletedException`
- `InvalidPricingPlanException`
- `PricingPlanExpiredException`

### Resource Classes
API responses are transformed through resource classes for consistent output format.

## 🎯 Key Features Explained

### Sequential Lesson Completion
- Lessons have an `order` field and optional `prerequisite_lesson_id`
- Students must complete prerequisite lessons before advancing
- Validation is enforced at the service layer

### Automatic Certification
- Certificate is auto-generated when a student completes 100% of lessons
- Unique certificate number is assigned
- Email notification is sent to the student

### Caching Strategy
- Course listings are cached for 5 minutes
- Cache is invalidated on new enrollments
- Reduces database queries for frequently accessed data

### Rate Limiting
- Authenticated users: 100 requests/minute
- Guest users: 60 requests/minute
- Configured in `RouteServiceProvider`

### Database Optimization
- Indexes on frequently queried columns
- Eager loading to prevent N+1 queries
- Foreign key constraints for data integrity

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 📦 Postman Collection

Import the included `EduHub.postman_collection.json` file into Postman to test all API endpoints.

The collection includes:
- Pre-configured environment variables
- Authentication token auto-capture
- Complete request examples for all endpoints

## 🔐 Security Features

- JWT token-based authentication
- Password hashing with bcrypt
- SQL injection prevention via Eloquent ORM
- CSRF protection for web routes
- Rate limiting to prevent abuse
- Input validation on all requests

## 🚦 Rate Limits

| User Type | Limit |
|-----------|-------|
| Authenticated | 100 requests/minute |
| Guest | 60 requests/minute |

## 📈 Performance Features

- **Caching**: Course listings cached for 5 minutes
- **Database Indexes**: Strategic indexes on foreign keys and filter columns
- **Eager Loading**: Prevents N+1 query problems
- **Query Optimization**: Repository pattern with optimized queries
- **Pagination**: All list endpoints support pagination

## 🐛 Debugging

Enable debug mode in `.env`:
```env
APP_DEBUG=true
```

Check logs:
```bash
tail -f storage/logs/laravel.log
```

## 📝 Code Standards

- PSR-12 coding standard
- Repository pattern for data access
- Service classes for business logic
- Resource classes for API responses
- Custom exceptions for error handling

## 📄 License

This project is licensed under the MIT License.

## 👥 Authors

- **Developer Name** - AbdElRahman Negm

## 🙏 Acknowledgments

- Laravel Framework
- JWT-Auth Package (tymon/jwt-auth)
- Laravel Sanctum

## 📞 Support

For support and questions:
- Create an issue in the repository
- Email: abdelrahman.negm98@gmail.com

---

**Happy Coding! 🚀**

