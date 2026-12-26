## Project Overview

The Notes API is a RESTful API built with Laravel that allows registered users to create, retrieve, update, and delete their personal notes. Users can also filter and sort their notes to manage and organise them efficiently.

The API uses Laravel Sanctum for authentication and ensures that users can access and manage only their own notes.

## Authentication

This API uses Laravel Sanctum for token-based authentication.

Users can register or log in to receive an authentication token. The token must be included in the `Authorization` header of every request to access protected endpoints.

The API uses Bearer token authentication to verify users and restrict access to their personal notes.

### Example Request

```http
GET /api/notes
Authorization: Bearer YOUR_AUTH_TOKEN
Accept: application/json
```

When a user logs out, their current access token is revoked, preventing it from being used for subsequent authenticated requests.

## API Endpoints

All endpoints are prefixed with `/api`.

### Authentication

| Method | Endpoint    | Description                    | Authentication |
| ------ | ----------- | ------------------------------ | -------------- |
| POST   | `/register` | Register a new user            | No             |
| POST   | `/login`    | Log in a user                  | No             |
| POST   | `/logout`   | Log out the current user       | Yes            |
| GET    | `/user`     | Get authenticated user details | Yes            |

### Notes

| Method | Endpoint      | Description              | Authentication |
| ------ | ------------- | ------------------------ | -------------- |
| GET    | `/notes`      | Retrieve notes           | Yes            |
| POST   | `/notes`      | Create a note            | Yes            |
| GET    | `/notes/{id}` | Retrieve a specific note | Yes            |
| PUT    | `/notes/{id}` | Update a note            | Yes            |
| DELETE | `/notes/{id}` | Delete a note            | Yes            |

## Installation and Setup

### Prerequisites

Make sure you have the following installed:

- PHP
- Composer
- MySQL
- Laravel
- Git

### Steps

1. Clone the repository:

```bash
git clone https://github.com/ajay020/laravel-notes-api.git
```

2. Navigate to the project directory:

```bash
cd laravel-notes-api
```

3. Install dependencies:

```bash
composer install
```

4. Create your environment file:

```bash
cp .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Configure your database credentials in the `.env` file.

7. Run database migrations:

```bash
php artisan migrate
```

8. Start the development server:

```bash
php artisan serve
```

## Features

- User registration and login.
- Token-based authentication using Laravel Sanctum.
- Create, retrieve, update, and delete notes.
- Retrieve only notes belonging to the authenticated user.
- Filter notes using supported query parameters.
- Sort notes by creation date (latest or oldest).
- Paginate notes to manage large result sets.
- Validate incoming requests using Laravel Form Requests.
- Return structured JSON responses using API Resources.
- Automated feature tests for authentication, validation, and authorization.

## Sample API Requests

### 1. Register a User

**POST** `/api/register`

Request body:

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

### 2. Login

**POST** `/api/login`

Request body:

```json
{
    "email": "john@example.com",
    "password": "password"
}
```

The API returns an authentication token upon successful login.

### 3. Create a Note

**POST** `/api/notes`

Headers:

```http
Authorization: Bearer YOUR_AUTH_TOKEN
Accept: application/json
```

Request body:

```json
{
    "title": "My First Note",
    "content": "This is my first note."
}
```

### 4. Retrieve Notes

**GET** `/api/notes`

Headers:

```http
Authorization: Bearer YOUR_AUTH_TOKEN
Accept: application/json
```

### 5. Update a Note

**PUT** `/api/notes/{id}`

Request body:

```json
{
    "title": "Updated Note",
    "content": "Updated note content."
}
```

### 6. Delete a Note

**DELETE** `/api/notes/{id}`

Headers:

```http
Authorization: Bearer YOUR_AUTH_TOKEN
Accept: application/json
```
