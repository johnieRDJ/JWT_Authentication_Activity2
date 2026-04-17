# JWT Auth REST API

Simple PHP 8 REST API using MySQL, Composer, and `firebase/php-jwt`.

## Requirements

- PHP 8+
- Composer
- MySQL / XAMPP
- Postman
- Firebase JWT library, installed with:

```bash
composer install
```

## Database Setup

Import the SQL file into MySQL:

```bash
C:\xampp\mysql\bin\mysql.exe -u root < sql\jwt_auth.sql
```

The API expects this database connection:

- Database: `jwt_auth_db`
- User: `root`
- Password: empty

You can change those values in `config/database.php`.

## Run

Start Apache and MySQL from the XAMPP Control Panel.

Base URL:

```text
http://localhost/jwt_auth_api
```

## Postman Requests

Import `postman/jwt_auth_api.postman_collection.json`, then run these in order.

### 1. POST Register

URL:

```text
POST http://localhost/jwt_auth_api/register
```

Body:

```json
{
  "fullname": "Juan Dela Cruz",
  "email": "juan@example.com",
  "password": "password123"
}
```

### 2. POST Login

URL:

```text
POST http://localhost/jwt_auth_api/login
```

Body:

```json
{
  "email": "juan@example.com",
  "password": "password123"
}
```

Copy the returned `token`, or use the Postman collection test script which saves it automatically.

### 3. GET Protected

URL:

```text
GET http://localhost/jwt_auth_api/protected
```

Authorization header:

```text
Authorization: Bearer <token>
```

### 4. POST Logout

URL:

```text
POST http://localhost/jwt_auth_api/logout
```

Authorization header:

```text
Authorization: Bearer <token>
```

### 5. GET Protected With Removed Token

URL:

```text
GET http://localhost/jwt_auth_api/protected
```

Remove the `Authorization` header. The API should return:

```json
{
  "status": "error",
  "message": "Authorization header missing"
}
```

If you keep the same token after logout, the API should return:

```json
{
  "status": "error",
  "message": "Token is logged out. Please login again."
}
```
