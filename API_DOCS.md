# EduHub API Documentation

Complete API reference for the EduHub e-learning platform.

## Base URL

```
http://localhost:8000/api
```

## Authentication

Most endpoints require JWT authentication. Include the token in the Authorization header:

```http
Authorization: Bearer {your_jwt_token}
```

### Obtaining a Token

Use the `/login` or `/register` endpoints to obtain a JWT token.

---

## 📑 Table of Contents

1. [Authentication](#authentication-endpoints)
2. [Courses](#course-endpoints)
3. [Lessons](#lesson-endpoints)
4. [Users](#user-endpoints)
5. [Error Responses](#error-responses)

---

## Authentication Endpoints

### 1. Register New User

Register a new student account.

**Endpoint:** `POST /api/register`

**Authentication:** Not required

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "01012345678"
}
```

**Validation Rules:**
- `name`: required, string, max:255
- `email`: required, email, unique:users
- `password`: required, string, min:8, confirmed
- `phone`: nullable, string, max:15

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 21,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student",
      "phone": "01012345678",
      "is_active": true,
      "created_at": "2025-11-04T12:00:00.000000Z"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
  }
}
```

**Error Response (422 Unprocessable Entity):**
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "email": ["The email has already been taken."]
  }
}
```

---

### 2. Login

Authenticate user and obtain JWT token.

**Endpoint:** `POST /api/login`

**Authentication:** Not required

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Validation Rules:**
- `email`: required, email
- `password`: required, string

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 21,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student",
      "is_active": true
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600
  }
}
```

**Error Response (401 Unauthorized):**
```json
{
  "success": false,
  "message": "Invalid credentials",
  "data": null
}
```

---

### 3. Logout

Invalidate the current JWT token.

**Endpoint:** `POST /api/logout`

**Authentication:** Required

**Headers:**
```http
Authorization: Bearer {token}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Logged out successfully",
  "data": null
}
```

---

### 4. Refresh Token

Refresh an expired or soon-to-expire JWT token.

**Endpoint:** `POST /api/refresh`

**Authentication:** Required

**Headers:**
```http
Authorization: Bearer {token}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Token refreshed successfully",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600
  }
}
```

---

### 5. Get Profile

Get authenticated user's profile information.

**Endpoint:** `GET /api/profile`

**Authentication:** Required

**Headers:**
```http
Authorization: Bearer {token}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Profile retrieved successfully",
  "data": {
    "id": 21,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "student",
    "phone": "01012345678",
    "is_active": true,
    "email_verified_at": null,
    "created_at": "2025-11-04T12:00:00.000000Z"
  }
}
```

---

## Course Endpoints

### 1. Get All Courses

Retrieve a paginated list of published courses with optional filtering and sorting.

**Endpoint:** `GET /api/courses`

**Authentication:** Required

**Query Parameters:**
- `filter[category]` (optional) - Filter by category (e.g., "Web Development")
- `filter[difficulty_level]` (optional) - Filter by difficulty (beginner, intermediate, advanced)
- `sort` (optional) - Sort field (prefix with `-` for descending)
  - Examples: `created_at`, `-created_at`, `title`, `-title`
- `page` (optional) - Page number (default: 1)
- `per_page` (optional) - Items per page (default: 10)

**Example Request:**
```http
GET /api/courses?filter[category]=Web Development&sort=-created_at&page=1
Authorization: Bearer {token}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Courses retrieved successfully",
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Laravel Complete Guide",
        "slug": "laravel-complete-guide",
        "description": "Learn Laravel from scratch to advanced level",
        "category": "Web Development",
        "difficulty_level": "intermediate",
        "status": "published",
        "duration_hours": 40,
        "instructor": {
          "id": 2,
          "name": "instructor 1",
          "email": "instructor1@eduhub.com"
        },
        "created_at": "2025-11-04T10:00:00.000000Z"
      },
      {
        "id": 2,
        "title": "React Modern Development",
        "slug": "react-modern-development",
        "description": "Build modern web apps with React and hooks",
        "category": "Frontend",
        "difficulty_level": "beginner",
        "status": "published",
        "duration_hours": 30,
        "instructor": {
          "id": 2,
          "name": "instructor 1"
        },
        "created_at": "2025-11-03T15:30:00.000000Z"
      }
    ],
    "meta": {
      "current_page": 1,
      "last_page": 3,
      "per_page": 10,
      "total": 25
    }
  }
}
```

---

### 2. Enroll in Course

Enroll the authenticated user in a course using a specific pricing plan.

**Endpoint:** `POST /api/courses/{course_id}/enroll`

**Authentication:** Required

**URL Parameters:**
- `course_id` - The ID of the course to enroll in

**Request Body:**
```json
{
  "pricing_plan_id": 1
}
```

**Validation Rules:**
- `pricing_plan_id`: required, integer, exists in pricing_plans table

**Example Request:**
```http
POST /api/courses/1/enroll
Authorization: Bearer {token}
Content-Type: application/json

{
  "pricing_plan_id": 1
}
```

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Enrollment created successfully",
  "data": {
    "id": 15,
    "user_id": 21,
    "course_id": 1,
    "pricing_plan_id": 1,
    "price_paid": 199.00,
    "currency": "USD",
    "payment_status": "completed",
    "payment_method": "Cash",
    "enrolled_at": "2025-11-04T14:20:00.000000Z",
    "progress_percentage": 0,
    "is_active": true
  }
}
```

**Error Responses:**

**404 - Course Not Found:**
```json
{
  "success": false,
  "message": "Course not found or not published",
  "data": null
}
```

**409 - Already Enrolled:**
```json
{
  "success": false,
  "message": "You are already enrolled in this course",
  "data": null
}
```

**422 - Invalid Pricing Plan:**
```json
{
  "success": false,
  "message": "Invalid or inactive pricing plan",
  "data": null
}
```

**422 - Pricing Plan Expired:**
```json
{
  "success": false,
  "message": "This pricing plan has expired",
  "data": null
}
```

---

### 3. Get Course Progress

Get the authenticated user's progress in a specific course.

**Endpoint:** `GET /api/courses/{course_id}/progress`

**Authentication:** Required

**URL Parameters:**
- `course_id` - The ID of the course

**Example Request:**
```http
GET /api/courses/1/progress
Authorization: Bearer {token}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Progress retrieve successfully",
  "data": {
    "course_id": 1,
    "total_lessons": 3,
    "completed_lessons": 2,
    "progress_percentage": 67,
    "lessons": [
      {
        "lesson_id": 1,
        "lesson_title": "Introduction to Laravel",
        "lesson_type": "video",
        "is_completed": true,
        "quiz_score": null,
        "started_at": "2025-11-04T10:00:00.000000Z",
        "completed_at": "2025-11-04T10:45:00.000000Z"
      },
      {
        "lesson_id": 2,
        "lesson_title": "Laravel Routing",
        "lesson_type": "video",
        "is_completed": true,
        "quiz_score": null,
        "started_at": "2025-11-04T11:00:00.000000Z",
        "completed_at": "2025-11-04T11:30:00.000000Z"
      },
      {
        "lesson_id": 3,
        "lesson_title": "Eloquent ORM",
        "lesson_type": "text",
        "is_completed": false,
        "quiz_score": null,
        "started_at": null,
        "completed_at": null
      }
    ]
  }
}
```

**Error Responses:**

**404 - Course Not Found:**
```json
{
  "success": false,
  "message": "Course not found",
  "data": null
}
```

**404 - Not Enrolled:**
```json
{
  "success": false,
  "message": "You are not enrolled in this course",
  "data": null
}
```

---

## Lesson Endpoints

### 1. Complete Lesson

Mark a lesson as completed for the authenticated user.

**Endpoint:** `POST /api/lessons/{lesson_id}/complete`

**Authentication:** Required

**URL Parameters:**
- `lesson_id` - The ID of the lesson to complete

**Request Body:**
```json
{
  "quiz_score": 85
}
```

**Validation Rules:**
- `quiz_score`: nullable, integer, min:0, max:100 (only for quiz-type lessons)

**Example Request:**
```http
POST /api/lessons/3/complete
Authorization: Bearer {token}
Content-Type: application/json

{
  "quiz_score": 85
}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Lesson marked as completed successfully",
  "data": {
    "id": 42,
    "user_id": 21,
    "lesson_id": 3,
    "enrollment_id": 15,
    "is_completed": true,
    "quiz_score": 85,
    "started_at": "2025-11-04T12:00:00.000000Z",
    "completed_at": "2025-11-04T12:30:00.000000Z",
    "lesson": {
      "id": 3,
      "title": "Eloquent ORM",
      "type": "quiz"
    }
  }
}
```

**Note:** If this was the last lesson and the course is now 100% complete, a certificate will be automatically generated and an email notification will be sent.

**Error Responses:**

**403 - Not Enrolled:**
```json
{
  "success": false,
  "message": "You are not enrolled in this course",
  "data": null
}
```

**404 - Lesson Not Found:**
```json
{
  "success": false,
  "message": "Lesson not found",
  "data": null
}
```

**409 - Already Completed:**
```json
{
  "success": false,
  "message": "This lesson is already completed",
  "data": null
}
```

**422 - Prerequisite Not Completed:**
```json
{
  "success": false,
  "message": "You must complete the prerequisite lesson first",
  "data": null
}
```

---

## User Endpoints

### 1. Get User Enrolled Courses

Get all courses that a specific user is enrolled in.

**Endpoint:** `GET /api/users/{user_id}/courses`

**Authentication:** Required

**URL Parameters:**
- `user_id` - The ID of the user

**Example Request:**
```http
GET /api/users/21/courses
Authorization: Bearer {token}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "User courses retrieved successfully",
  "data": [
    {
      "id": 15,
      "course_id": 1,
      "course_title": "Laravel Complete Guide",
      "course_slug": "laravel-complete-guide",
      "enrolled_at": "2025-11-04T14:20:00.000000Z",
      "completed_at": null,
      "progress_percentage": 67,
      "is_active": true,
      "price_paid": 199.00,
      "currency": "USD"
    },
    {
      "id": 16,
      "course_id": 2,
      "course_title": "React Modern Development",
      "course_slug": "react-modern-development",
      "enrolled_at": "2025-11-03T10:00:00.000000Z",
      "completed_at": "2025-11-04T15:30:00.000000Z",
      "progress_percentage": 100,
      "is_active": true,
      "price_paid": 149.00,
      "currency": "USD"
    }
  ]
}
```

---

## Error Responses

All error responses follow a consistent format:

```json
{
  "success": false,
  "message": "Error description",
  "data": null
}
```

### HTTP Status Codes

| Code | Description |
|------|-------------|
| 200 | OK - Request successful |
| 201 | Created - Resource created successfully |
| 400 | Bad Request - Invalid request format |
| 401 | Unauthorized - Authentication required or failed |
| 403 | Forbidden - Not authorized to access resource |
| 404 | Not Found - Resource not found |
| 409 | Conflict - Resource already exists or conflict with current state |
| 422 | Unprocessable Entity - Validation error |
| 429 | Too Many Requests - Rate limit exceeded |
| 500 | Internal Server Error - Server error |

### Common Error Scenarios

#### Validation Error (422)
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

#### Unauthenticated (401)
```json
{
  "success": false,
  "message": "Unauthenticated",
  "data": null
}
```

#### Rate Limit Exceeded (429)
```json
{
  "success": false,
  "message": "Too many requests. Please try again in 60 seconds.",
  "data": null
}
```

---

## Rate Limiting

| User Type | Limit |
|-----------|-------|
| Authenticated | 100 requests per minute |
| Guest | 60 requests per minute |

When rate limit is exceeded, the API returns a `429 Too Many Requests` status with a `Retry-After` header indicating when to retry.

---

## Pagination

List endpoints support pagination with the following structure:

**Request:**
```http
GET /api/courses?page=2&per_page=15
```

**Response:**
```json
{
  "data": [...],
  "meta": {
    "current_page": 2,
    "last_page": 5,
    "per_page": 15,
    "total": 73,
    "from": 16,
    "to": 30
  }
}
```

---

## Filtering and Sorting

### Filtering

Use the `filter` parameter with nested keys:

```http
GET /api/courses?filter[category]=Web Development&filter[difficulty_level]=intermediate
```

### Sorting

Use the `sort` parameter:

```http
# Ascending
GET /api/courses?sort=title

# Descending (prefix with -)
GET /api/courses?sort=-created_at
```

---

## Postman Collection

Import the included `EduHub.postman_collection.json` file into Postman for testing.

### Collection Features:
- Pre-configured base URL
- Automatic token management
- Environment variables setup
- Complete request examples
- Test scripts for automation

### Using the Collection:

1. Import `EduHub.postman_collection.json` into Postman
2. Set up environment variables:
   - `base_url`: http://localhost:8000
   - `token`: (auto-populated after login)
3. Execute the "Login" request first to get a token
4. The token will be automatically used for subsequent requests

---

## Database Schema Reference

### Tables Overview

- **users** - User accounts (students, instructors, admins)
- **courses** - Course catalog
- **lessons** - Course content with sequential ordering
- **enrollments** - User course registrations
- **progress** - Lesson completion tracking
- **pricing_plans** - Course pricing options
- **certificates** - Completion certificates

### Key Relationships

- A **Course** has many **Lessons**
- A **Lesson** may have a **Prerequisite Lesson**
- A **User** has many **Enrollments**
- An **Enrollment** belongs to **User** and **Course**
- **Progress** tracks completion per **User** and **Lesson**

---

## Best Practices

### Authentication
- Always include the JWT token in the Authorization header
- Refresh tokens before they expire
- Logout when ending a session

### Error Handling
- Check the `success` field in responses
- Handle HTTP status codes appropriately
- Display user-friendly error messages

### Performance
- Use pagination for large datasets
- Cache course listings when possible
- Implement request debouncing for search/filter operations

### Security
- Never expose JWT tokens in client-side code
- Use HTTPS in production
- Validate and sanitize all user inputs

---

## Support

For questions or issues:
- Create an issue in the repository
- Email: support@eduhub.com
- Documentation: [README.md](README.md)

---

**Last Updated:** November 4, 2025  
**API Version:** 1.0.0

