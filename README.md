# Wallet Service API (Laravel)

A RESTful **Wallet Service API** built with **Laravel**, designed to simulate basic wallet operations such as creating wallets, depositing funds, withdrawing funds, transferring money between wallets, and viewing balances and transaction history.

This project was implemented as a **technical task**, focusing on:
- Correct business logic
- Data integrity
- Atomic operations
- Clean API structure
- Production-aware design

No authentication is required.



##  Features

- Create and list wallets
- Deposit and withdraw funds (idempotent)
- Transfer funds between wallets (atomic & double-entry)
- Retrieve wallet balances
- View transaction history with filters and pagination
- Monetary precision using integer values (minor units)
- Health check endpoint
- Consistent JSON responses
- Centralized error handling



##  Tech Stack

- PHP 8.x
- Laravel 10+
- MySQL / PostgreSQL
- Eloquent ORM
- REST API (JSON)



## Setup Instructions

### 1. Clone the repository
```bash
git clone https://github.com/TasneemWahdan/wallet-service
cd wallet-service
```

### 2. Install depenedencies
```bash
composer install
```

### 3. Environment setup
```bash
cp .env.example .env
php artisan key:generate
```
Create a new database, then configure your database credentials in .env file

### 4. Run migrations
```bash
php artisan migrate
```

### 5. Run the application
```bash
php artisan serve
```

The API will be available at:
http://127.0.0.1:8000/api

Note: this is the {{url}} variable used in the created Postman collection.



## API Endpoints

### Health Check
```bash
GET /api/health
```

Response:
```json
{
  "status": "ok"
}
```

### Wallets
#### Create Wallet
```bash
POST /api/wallets
```

Request body:
```json
{
  "owner_name": "Alice",
  "currency": "USD"
}
```

Response (201):
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "owner_name": "Alice",
    "currency": "USD",
    "balance": 0
  }
}
```

#### List Wallets (with optional filters)
```bash
GET /api/wallets?owner_name=ali&currency=USD
```

#### Get Wallet Details
```bash
GET /api/wallets/{id}
```

#### Get Wallet Balance
```bash
GET /api/wallets/{id}/balance
```

### Deposits & Withdrawals
#### Deposit (Idempotent)
```bash
POST /api/wallets/{id}/deposit
```

Headers:

Idempotency-Key: unique-key-123


Body:
```json
{
  "amount": 1000
}
```

#### Withdraw
```bash
POST /api/wallets/{id}/withdraw
```

#### Transfers
```bash
POST /api/transfers
```

Headers:

Idempotency-Key: transfer-key-123

Body:

```json
{
  "from_wallet_id": 1,
  "to_wallet_id": 2,
  "amount": 500
}
```

Rules:

-Transfers only allowed between wallets with the same currency

-Self-transfers are rejected

-Insufficient balance is rejected

-Operation is fully atomic

-Double-entry transactions are recorded


### Transaction History
```bash
GET /api/wallets/{id}/transactions
```

Optional query parameters:

- type (deposit, withdraw, transfer_in, transfer_out)

- from (date)

- to (date)

- Pagination



#### Business Rules

- Monetary precision: All amounts are stored as integers (minor units)

- No negative balances allowed

- Atomic operations using database transactions

- Double-entry accounting for transfers

- Idempotency enforced using Idempotency-Key

- Timestamps recorded for wallets and transactions




## Error Handling

All API errors follow a consistent JSON format.

Example: Not Found
```json
{
  "status": "error",
  "message": "Wallet not found"
}
```

Validation Error
```json
{
  "status": "error",
  "message": "Validation failed",
  "errors": {
    "amount": ["The amount must be at least 1."]
  }
}
```

**Note:** Errors are handled globally in app/Exceptions/Handler.php.




## Testing

A Postman collection
https://lunar-trinity-201421.postman.co/workspace/My-Workspace~380e4cfb-8b01-4489-8415-70a2d14c84b5/collection/19732106-b4a39f97-862c-490a-ad67-0e86b5cf62a7?action=share&creator=19732106
is included to test:

- Wallet creation

- Deposits & withdrawals

- Transfers

- Idempotency behavior

- Error scenarios



## Possible Improvements

- Authentication & authorization
- Notify sender and reciever about deposits, withdraws, and transfers
- Soft deletes for wallets










