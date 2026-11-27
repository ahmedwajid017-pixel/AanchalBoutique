# Aanchal Boutique – Support Ticket Management System

## Project Overview

Aanchal Boutique is a support ticket management system designed to help a boutique manage customer queries, complaints, and support requests in one place.

This project is built using Laravel and MySQL. It uses sample data to demonstrate ticket management and database relationships.

## Database Structure

The project contains four main database entities:

- **Users:** Stores owners, staff members, and customers.
- **Categories:** Stores ticket categories such as Order Issues, Payment Issues, and Delivery Issues.
- **Tickets:** Stores customer support requests, including subject, description, status, priority, and ticket number.
- **Ticket Notes:** Stores notes and updates related to support tickets.

## Database Relationships

- One User can create many Tickets.
- One Category can contain many Tickets.
- One Ticket belongs to one User.
- One Ticket belongs to one Category.
- One Ticket can have many Ticket Notes.
- One User can write many Ticket Notes.

### Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ TICKETS : creates
    CATEGORIES ||--o{ TICKETS : categorizes
    TICKETS ||--o{ TICKET_NOTES : has
    USERS ||--o{ TICKET_NOTES : writes

    USERS {
        bigint id PK
        string name
        string email
        string role
    }

    CATEGORIES {
        bigint id PK
        string name
        text description
    }

    TICKETS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string ticket_number
        string subject
        string status
        string priority
    }

    TICKET_NOTES {
        bigint id PK
        bigint ticket_id FK
        bigint user_id FK
        text note
        boolean is_internal
    }
```

## Technologies Used

- PHP
- Laravel
- MySQL
- Docker
- Laravel Eloquent ORM

## Installation and Setup

Clone the repository and install dependencies:

```bash
composer install
```

Copy the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Start Docker containers:

```bash
docker compose up -d
```

Run database migrations:

```bash
docker compose exec laravel.test php artisan migrate
```

Seed sample data:

```bash
docker compose exec laravel.test php artisan db:seed
```

For a fresh development database, migrations and seeding can also be run together:

```bash
docker compose exec laravel.test php artisan migrate:fresh --seed
```

**Note:** `migrate:fresh` deletes existing database tables and their data.

## Sample Data

The database has been seeded with:

| Entity | Records |
|---|---:|
| Users | 10 |
| Categories | 5 |
| Tickets | 50 |
| Ticket Notes | 118 |

## Relationship Testing

Eloquent relationships were tested using Laravel Tinker. Tests confirmed that tickets can retrieve their associated users, categories, and notes, and that users and categories can retrieve their related ticket counts.