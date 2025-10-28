# API Documentation - Business Management System

## Base URL
```
http://localhost:8000/api
```

## Authentication
All API endpoints require authentication using Laravel Sanctum. Include the Bearer token in the Authorization header:

```
Authorization: Bearer {token}
```

## Endpoints

### Authentication

#### Register
```http
POST /api/register
```

**Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password",
    "password_confirmation": "password",
    "phone": "+33123456789"
}
```

#### Login
```http
POST /api/login
```

**Body:**
```json
{
    "email": "john@example.com",
    "password": "password"
}
```

#### Logout
```http
POST /api/logout
```

#### Profile
```http
GET /api/profile
```

### Clients

#### List Clients
```http
GET /api/clients
```

**Query Parameters:**
- `search` (string): Search in name, email, phone
- `type` (string): Filter by type (individual, company)
- `per_page` (integer): Number of items per page (default: 15)

#### Get Client
```http
GET /api/clients/{id}
```

#### Create Client
```http
POST /api/clients
```

**Body:**
```json
{
    "name": "Client Name",
    "email": "client@example.com",
    "phone": "+33123456789",
    "address": "123 Main St",
    "city": "Paris",
    "postal_code": "75001",
    "country": "France",
    "type": "individual",
    "siret": "12345678901234",
    "vat_number": "FR12345678901"
}
```

#### Update Client
```http
PUT /api/clients/{id}
```

#### Delete Client
```http
DELETE /api/clients/{id}
```

### Products

#### List Products
```http
GET /api/products
```

**Query Parameters:**
- `search` (string): Search in name, description
- `category` (string): Filter by category
- `low_stock` (boolean): Filter low stock products
- `per_page` (integer): Number of items per page

#### Get Product
```http
GET /api/products/{id}
```

#### Create Product
```http
POST /api/products
```

**Body:**
```json
{
    "name": "Product Name",
    "description": "Product description",
    "price": 99.99,
    "cost": 50.00,
    "stock": 100,
    "min_stock": 10,
    "category": "Electronics",
    "sku": "PROD-001"
}
```

#### Update Product
```http
PUT /api/products/{id}
```

#### Delete Product
```http
DELETE /api/products/{id}
```

### Quotes

#### List Quotes
```http
GET /api/quotes
```

#### Get Quote
```http
GET /api/quotes/{id}
```

#### Create Quote
```http
POST /api/quotes
```

#### Update Quote
```http
PUT /api/quotes/{id}
```

#### Delete Quote
```http
DELETE /api/quotes/{id}
```

#### Change Quote Status
```http
POST /api/quotes/{id}/change-status
```

**Body:**
```json
{
    "status": "sent"
}
```

#### Convert Quote to Invoice
```http
GET /api/quotes/{id}/convert-to-invoice
```

### Invoices

#### List Invoices
```http
GET /api/invoices
```

#### Get Invoice
```http
GET /api/invoices/{id}
```

#### Create Invoice
```http
POST /api/invoices
```

#### Update Invoice
```http
PUT /api/invoices/{id}
```

#### Delete Invoice
```http
DELETE /api/invoices/{id}
```

#### Change Invoice Status
```http
POST /api/invoices/{id}/change-status
```

#### Mark Invoice as Paid
```http
POST /api/invoices/{id}/mark-as-paid
```

#### Invoice Statistics
```http
GET /api/invoices-statistics
```

### Orders

#### List Orders
```http
GET /api/orders
```

#### Get Order
```http
GET /api/orders/{id}
```

#### Create Order
```http
POST /api/orders
```

#### Update Order
```http
PUT /api/orders/{id}
```

#### Delete Order
```http
DELETE /api/orders/{id}
```

#### Change Order Status
```http
POST /api/orders/{id}/change-status
```

#### Mark Order as Completed
```http
POST /api/orders/{id}/mark-as-completed
```

#### Order Statistics
```http
GET /api/orders-statistics
```

### Deliveries

#### List Deliveries
```http
GET /api/deliveries
```

#### Get Delivery
```http
GET /api/deliveries/{id}
```

#### Create Delivery
```http
POST /api/deliveries
```

#### Update Delivery
```http
PUT /api/deliveries/{id}
```

#### Delete Delivery
```http
DELETE /api/deliveries/{id}
```

#### Change Delivery Status
```http
POST /api/deliveries/{id}/change-status
```

#### Mark Delivery as Delivered
```http
POST /api/deliveries/{id}/mark-as-delivered
```

#### Delivery Statistics
```http
GET /api/deliveries-statistics
```

### Employees

#### List Employees
```http
GET /api/employees
```

#### Get Employee
```http
GET /api/employees/{id}
```

#### Create Employee
```http
POST /api/employees
```

#### Update Employee
```http
PUT /api/employees/{id}
```

#### Delete Employee
```http
DELETE /api/employees/{id}
```

#### Change Employee Status
```http
POST /api/employees/{id}/change-status
```

#### Get Employee Salaries
```http
GET /api/employees/{id}/salaries
```

#### Add Employee Salary
```http
POST /api/employees/{id}/add-salary
```

#### Employee Statistics
```http
GET /api/employees-statistics
```

### Salaries

#### List Salaries
```http
GET /api/salaries
```

#### Get Salary
```http
GET /api/salaries/{id}
```

#### Create Salary
```http
POST /api/salaries
```

#### Update Salary
```http
PUT /api/salaries/{id}
```

#### Delete Salary
```http
DELETE /api/salaries/{id}
```

### Payments

#### List Payments
```http
GET /api/payments
```

#### Get Payment
```http
GET /api/payments/{id}
```

#### Create Payment
```http
POST /api/payments
```

#### Update Payment
```http
PUT /api/payments/{id}
```

#### Delete Payment
```http
DELETE /api/payments/{id}
```

#### Payment Statistics
```http
GET /api/payments-statistics
```

#### Payments by Client
```http
GET /api/clients/{client_id}/payments
```

#### Payments by Invoice
```http
GET /api/invoices/{invoice_id}/payments
```

### Global Search

#### Search
```http
GET /api/search
```

**Query Parameters:**
- `q` (string): Search query
- `type` (string): Filter by type (clients, products, quotes, invoices, orders)

## Response Format

### Success Response
```json
{
    "success": true,
    "data": {
        // Response data
    },
    "message": "Success message"
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

### Paginated Response
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            // Items
        ],
        "first_page_url": "http://localhost:8000/api/endpoint?page=1",
        "from": 1,
        "last_page": 10,
        "last_page_url": "http://localhost:8000/api/endpoint?page=10",
        "links": [
            // Pagination links
        ],
        "next_page_url": "http://localhost:8000/api/endpoint?page=2",
        "path": "http://localhost:8000/api/endpoint",
        "per_page": 15,
        "prev_page_url": null,
        "to": 15,
        "total": 150
    }
}
```

## Status Codes

- `200` - OK
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Unprocessable Entity
- `500` - Internal Server Error

## Rate Limiting

API requests are rate limited to 60 requests per minute per user.

## Examples

### Creating a Client
```bash
curl -X POST http://localhost:8000/api/clients \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+33123456789",
    "type": "individual"
  }'
```

### Searching Products
```bash
curl -X GET "http://localhost:8000/api/products?search=laptop&low_stock=true" \
  -H "Authorization: Bearer {token}"
```

### Getting Dashboard Statistics
```bash
curl -X GET http://localhost:8000/api/dashboard \
  -H "Authorization: Bearer {token}"
```






