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

| Method | Endpoint | Description | Authentication |
|---|---|---|---|
| POST | `/register` | Register a new user | No |
| POST | `/login` | Log in a user | No |
| POST | `/logout` | Log out the current user | Yes |
| GET | `/user` | Get authenticated user details | Yes |

### Notes

| Method | Endpoint | Description | Authentication |
|---|---|---|---|
| GET | `/notes` | Retrieve notes | Yes |
| POST | `/notes` | Create a note | Yes |
| GET | `/notes/{id}` | Retrieve a specific note | Yes |
| PUT | `/notes/{id}` | Update a note | Yes |
| DELETE | `/notes/{id}` | Delete a note | Yes |
