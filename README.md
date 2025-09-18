# 📘 Laravel 11 API Authentication Documentation


---

## 🔐 Authentication Endpoints

### 1. Register
- **URL**: `/register`
- **Method**: `POST`
- **Body Parameters**:
  ```json
  {
    "name": "John Doe",
    "email": "john@example.com",
    "password": "secret123",
    "confirm_password": "secret123"
  }
  
- Response:

```json
{
  "success": {
     "token": "your-api-token",
     "name": "John Doe"
   },
  "message": "User Registered Successfully"
}

```

### 2. Login
- **URL**: `/login`
- **Method**: `POST`
- **Body Parameters**:
```json
{
  "email": "john@example.com",
  "password": "secret123"
}
```

- Response:

```json
{
  "success": {
    "token": "your-api-token",
    "name": "John Doe"
  },
  "message": "User Logged Successfully"
}
```

### 3. Forgot Password
- **URL**: `/forgot`
- **Method**: `POST`
- **Body Parameters**:
```json

{
  "email": "john@example.com"
}
```

- Response:

```json
{
  "message": "We have emailed your password reset link!"
}
```

### 4. Reset Password
- **URL**: `/reset`
- **Method**: `POST`
- **Body Parameters**:
```json

{
  "token": "reset-token",
  "email": "john@example.com",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

- Response:

```json
{
  "message": "Your password has been reset!"
}
```


### 5. Get Authenticated User
- **URL**: `/user`
- **Method**: `GET`
- **Headers**:
- Authorization: Bearer your-api-token


- Response:

```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com"
}
```

### 6. Logout
- **URL**: `/logout`
- **Method**: `POST`
- **Headers**:
- Authorization: Bearer your-api-token

- Response:

```json
{
  "message": "Logged out successfully"
}
```
