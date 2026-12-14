# SmartLib Portal

A database-driven library management and book reservation portal built with PHP, MySQL, HTML, CSS, JavaScript, jQuery and AJAX.

## Local setup with XAMPP

1. Copy the `SmartLibraryPortal` folder into `C:\xampp\htdocs\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Click **Import**, choose `SmartLibraryPortal/database/smart_library.sql`, and run it.
5. If MySQL credentials differ from `root` with an empty password, update `SmartLibraryPortal/config/database.php`.
6. Open `http://localhost/SmartLibraryPortal/setup.php` once to create the seed librarian account.
7. Open `http://localhost/SmartLibraryPortal/login.php`.

## Seed librarian account

- Email: `librarian@smartlib.local`
- Password: `Admin@123`

Student accounts can be created from `http://localhost/SmartLibraryPortal/register.php`.

## Key workflows

- Students browse and search books, borrow available copies, reserve unavailable copies, update profiles and view fines.
- Librarians manage inventory and categories, review students, approve reservations, record returns and process fine payments.
- Borrowing has a five-active-book limit. Fines are calculated at $5.00 per overdue day.
- Passwords use `password_hash()`; sessions, prepared statements and CSRF tokens protect application operations.

## Database

The SQL file creates the `smart_library` database and all required tables, foreign keys and sample categories/books:

`Users`, `Students`, `Categories`, `Books`, `BorrowTransactions`, `Reservations`, `Returns`, `Fines`, and `FinePayments`.

## Testing checklist

1. Register a student and confirm the membership ID.
2. Sign in and browse/search the catalogue.
3. Borrow a book and verify the available copy count decreases.
4. Borrow a second or reserve an unavailable book.
5. Sign in as librarian and approve the reservation or record a return.
6. Verify overdue fine calculation and simulated payment receipt.
7. Edit/delete a book and confirm inventory and validation behavior.
