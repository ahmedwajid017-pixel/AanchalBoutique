# Aanchal Boutique – Support Ticket Management System

## Project Overview

Aanchal Boutique is a support ticket management system designed to help a boutique manage customer queries, complaints, and support requests in one place.

The project is built using Laravel, PHP, and MySQL. It uses generated sample data to demonstrate ticket management, database relationships, agent functionality, and public ticket tracking.

## Technologies Used

- PHP
- Laravel
- MySQL
- Docker
- Laravel Eloquent ORM
- Blade Templates
- Tailwind CSS

## Database Structure

The project includes the following main database entities:

- **Users:** Stores owners, agents, and customers.
- **Categories:** Stores ticket categories such as Order Issues, Payment Issues, and Delivery Issues.
- **Tickets:** Stores customer support requests, including subject, description, status, priority, and ticket number.
- **Ticket Notes:** Stores notes and updates related to support tickets.
- **Ticket Status Histories:** Records ticket status changes, including the previous status, new status, user, and timestamp.

## Database Relationships

- One User can create many Tickets.
- One Category can contain many Tickets.
- One Ticket belongs to one User.
- One Ticket belongs to one Category.
- One Ticket can have many Ticket Notes.
- One User can write many Ticket Notes.
- One Agent can be assigned many Tickets.
- One Ticket can have many Status History records.

### Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ TICKETS : creates
    CATEGORIES ||--o{ TICKETS : categorizes
    USERS ||--o{ TICKETS : assigned_to
    TICKETS ||--o{ TICKET_NOTES : has
    USERS ||--o{ TICKET_NOTES : writes
    TICKETS ||--o{ TICKET_STATUS_HISTORIES : tracks
    USERS ||--o{ TICKET_STATUS_HISTORIES : records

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
        bigint assigned_to FK
        string ticket_number
        string subject
        string status
        string priority
        string public_token
        timestamp sla_deadline
    }

    TICKET_NOTES {
        bigint id PK
        bigint ticket_id FK
        bigint user_id FK
        text note
        boolean is_internal
    }

    TICKET_STATUS_HISTORIES {
        bigint id PK
        bigint ticket_id FK
        bigint user_id FK
        string old_status
        string new_status
    }
```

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

**Note:** `migrate:fresh` deletes existing database tables and their data. Use it only when a fresh development database is intended.

## Sample Data

The database contains generated sample records:

| Entity | Records |
|---|---:|
| Users | 10 |
| Categories | 5 |
| Tickets | 50 |
| Ticket Notes | 119 |

## Relationship Testing

Eloquent relationships were tested using Laravel Tinker. Tests confirmed that tickets can retrieve their associated users, categories, and notes, while users and categories can retrieve their related ticket records.

# Task 2: Agent Dashboard and Ticket Management

## Overview

Developed an agent dashboard to help support agents manage their assigned customer support tickets.

### Features

- Agent login and authentication.
- View assigned tickets only.
- View ticket details and customer information.
- Update ticket status with validation.
- Record status changes with user and timestamp.
- Add internal notes.
- Restrict dashboard access to users with the agent role.

### Database Updates

- Added `assigned_to` column to the tickets table.
- Created `ticket_status_histories` table.
- Added Eloquent relationships for assigned agents and status history.

### Main Routes

| Method | Route | Purpose |
|---|---|---|
| GET | `/login` | Agent login |
| POST | `/login` | Process agent login |
| GET | `/agent/tickets` | View assigned tickets |
| GET | `/agent/tickets/{ticket}` | View ticket details |
| PUT | `/agent/tickets/{ticket}` | Update ticket status |
| POST | `/agent/tickets/{ticket}/notes` | Add internal notes |
| POST | `/logout` | Logout |

### Demo Credentials

- Agent 1: `wuckert.jaydon@example.net`
- Agent 2: `wcr
# Task 4: SLA Timers and Queued Escalation Emails

## Overview

Implemented SLA tracking to help support agents respond to customer tickets within defined time limits. The system calculates deadlines according to ticket priority and automatically queues escalation emails when an active ticket is approaching its SLA deadline.

## SLA Response Time Limits

Each ticket priority has a different response time:

| Priority | SLA Response Time |
|---|---:|
| Urgent | 2 hours |
| High | 4 hours |
| Medium | 12 hours |
| Low | 24 hours |

The SLA deadline is calculated automatically when a new ticket is created.

## Escalation Features

- Automatically calculate SLA deadlines based on ticket priority.
- Check active tickets approaching their SLA deadline.
- Identify tickets with deadlines within the next hour.
- Send escalation notifications to assigned agents.
- Prevent duplicate escalation emails using an escalation timestamp.
- Record queued escalation activities in Laravel logs.

## Scheduled Command

The following Artisan command checks tickets approaching their SLA deadlines:

```bash
php artisan app:check-sla-breaches
```

The command is registered to run automatically every hour in `routes/console.php`:

```php
Schedule::command('app:check-sla-breaches')->hourly();
```

## Queued Email Notifications

Escalation emails are implemented using Laravel Mailables and Redis queues.

Main files:

- `app/Mail/SlaEscalationMail.php`
- `resources/views/emails/sla-escalation.blade.php`
- `app/Console/Commands/CheckSlaBreaches.php`

Mailtrap SMTP is used to test email delivery without sending real customer emails.

## Redis Queue Configuration

The project uses Redis as its queue connection.

Relevant `.env` settings:

```env
QUEUE_CONNECTION=redis
REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PORT=6379
```

Configure Mailtrap SMTP credentials in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
```

Use your own Mailtrap credentials and never commit actual credentials to GitHub.

## Running Background Services

Start the Docker services:

```bash
docker compose up -d
```

Check running services:

```bash
docker compose ps
```

The project includes separate Docker services for:

- `scheduler`: Runs Laravel's scheduled tasks.
- `queue`: Processes queued email notifications.
- `redis`: Stores queued jobs.

Check scheduled tasks:

```bash
docker compose exec laravel.test php artisan schedule:list
```

Check failed queue jobs:

```bash
docker compose exec laravel.test php artisan queue:failed
```

View application logs:

```bash
docker compose exec laravel.test tail -n 50 storage/logs/laravel.log
```

## Testing

The SLA escalation workflow was tested by creating an urgent ticket with a deadline within the next hour.

The scheduled command detected the ticket and queued an escalation email for its assigned agent. The Redis queue worker processed the email successfully, and the notification was received in the Mailtrap inbox.

This verifies priority-based SLA calculation, scheduled checking, queued email processing, and escalation logging.

## Task 4 Outcome

The SLA tracking and escalation functionality helps agents identify tickets approaching their response deadlines. Automated scheduled checks and background email processing reduce the risk of customer support requests being overlooked.