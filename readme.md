# Appointment Management API

This project provides a RESTful API for managing doctors, patients, and appointments with token-based authentication.

## Requirements

- Laravel
- PHP >= 7.2.5
- OpenSSL PHP Extension
- PDO PHP Extension
- Mbstring PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- BCMath PHP Extension

## Demo

You can try the live demo : [https://phclsystem.com/healthcare-appointment/)

## Demo login info

user: test@test.com | password: test123

https://github.com/dearkaran123/healthcare-appointment

## API POSTMAN Collection Healthcare Appointment API Live.postman_collection.json

## Installation

```
git clone https://github.com/dearkaran123/healthcare-appointment.git healthcare-appointment
cd healthcare-appointment
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

## API Endpoints

This projects exposes some API endpoints. You could request those endpoints with the `api_token` passed as query parameters, like this- `/api/tags?api_token=YOUR_API_KEY`. You can also pass the token as a Authorization Bearer token. The API key could be obtained from `/api/auth/token` endpoint. Available endpoints are-

---

## Base URL


## Authentication

The API uses **Bearer Token authentication**.

### Get Access Token or Login
**Endpoint**

POST /api/auth/token

**Request**
```json
{
  "email": "user@example.com",
  "password": "password"
}

Response

{
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
}

Usage
Include the token in all protected requests:

Authorization: Bearer YOUR_TOKEN

API Endpoints
1. Create Appointment

Endpoint

POST /appointments


Headers

Authorization: Bearer {token}
Content-Type: application/json


Request

{
  "doctor_id": 1,
  "patient_id": 3,
  "appointment_date": "2025-12-20 10:30:00",
  "notes": "Regular checkup"
}


Response

{
  "id": 12,
  "doctor_id": 1,
  "patient_id": 3,
  "appointment_date": "2025-12-20 10:30:00",
  "status": "pending",
  "created_at": "2025-12-17 10:00:00"
}

2. Confirm Appointment

Endpoint

PUT /appointments/{id}/confirm


Response

{
  "message": "Appointment confirmed"
}

3. Cancel Appointment

Appointments can only be cancelled 24 hours before scheduled time

Endpoint

PUT /appointments/{id}/cancel


Response (Success)

{
  "message": "Appointment cancelled successfully"
}


Response (Error)

{
  "message": "Appointments can only be cancelled 24 hours before scheduled time"
}

4. List Appointments

Endpoint

GET /appointments


Response

[
  {
    "id": 1,
    "doctor": "Dr. Smith",
    "patient": "John Doe",
    "appointment_date": "2025-12-18 11:00:00",
    "status": "confirmed"
  }
]

Error Handling
Status Code	Meaning
200	Success
401	Unauthorized
404	Resource Not Found
409	Conflict (Double Booking)
422	Validation Error

# Laravel Blog

