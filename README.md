# Hotel Reservation API 🏨

A robust RESTful API built with **Laravel 12** for managing hotel accommodations and bookings. This project is fully containerized and features a "Zero-Touch" setup process.

## 🚀 Execution Guide (Project Setup)

This project leverages Docker and a custom Entrypoint script to automate the required setup steps.

### 1. Install Dependencies (composer install)
Simply execute the following command to start the project:
```bash
docker compose up -d

```

*(The automated script will detect if the `vendor` folder is missing and run `composer install` automatically in the background).*

### 2. Environment Configuration (.env)

The setup script automatically copies `.env.example` to `.env`. The database and queue configurations are already pre-set for the Docker environment.

**Action Required for Emails:** To enable real email dispatching for booking confirmations, open the `.env` file and update the Mail settings with your SMTP credentials:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME="your_email@gmail.com"
MAIL_PASSWORD="your_app_password"
MAIL_ENCRYPTION=ssl

```

### 3. Run Migrations & Seeders

Handled automatically! After starting the containers (`docker compose up -d`), the entrypoint script waits for the MySQL database to be fully ready, then automatically executes `php artisan migrate` and `php artisan db:seed` to populate the 30 hotels and rooms.

### 4. Run Queue Worker

Handled automatically! The `docker-compose.yml` file includes a dedicated `queue` container that automatically runs `php artisan queue:work` in the background. It will process all booking confirmation emails without any manual intervention.

### 5. Running Tests

The project includes comprehensive Feature Tests covering booking logic, overlapping constraints, job dispatching, and Admin access control. To execute the test suite, run:

```bash
docker compose exec app php artisan test

```

---

## 📡 Core API Endpoints

* **GET** `/api/hotels` - List all hotels with available rooms
* **GET** `/api/hotels/{hotel}/rooms` - List all rooms in a hotel
* **POST** `/api/bookings` - Create a new booking (Guest)
* **PUT** `/api/bookings/{booking}` - Update booking status (Requires Admin Sanctum Token)
* **DELETE** `/api/bookings/{booking}` - Delete a booking (Requires Admin Sanctum Token)

## 🌟 Architectural Highlights & Bonus Features

To ensure scalability, maintainability, and clean code, this project implements several enterprise-level design patterns and Laravel best practices:

* **Service & Repository Pattern:** Business logic is entirely decoupled from the controllers. Repositories handle all database queries (e.g., checking room availability), while Service classes manage the core business rules (e.g., booking calculations).
* **Form Request Validation:** All incoming API requests are strictly validated using dedicated Form Request classes (`StoreBookingRequest`, `UpdateBookingRequest`), keeping the controllers extremely thin and clean.
* **Policies & Gates:** Implemented robust Role-Based Access Control (RBAC). Guests can create bookings, but sensitive actions like updating status or deleting a booking are strictly protected via Laravel Policies (Admin only).
* **API Resources:** Output data is consistently formatted using API Resources (`BookingResource`, `HotelResource`), preventing the exposure of sensitive database fields and ensuring a standardized JSON structure.
* **Comprehensive Feature Testing:** Automated tests are written to verify the critical paths of the application, including overlapping booking prevention, queue job dispatching, and access control validation.
