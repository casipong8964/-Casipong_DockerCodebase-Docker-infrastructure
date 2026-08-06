-- =========================================================
-- DATABASE 1: hotel_db  (Main System — Hotel Booking CRUD)
-- =========================================================
CREATE DATABASE IF NOT EXISTS hotel_db;
USE hotel_db;

CREATE TABLE IF NOT EXISTS bookings (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    guest_name           VARCHAR(100) NOT NULL,
    room_type            VARCHAR(50)  NOT NULL,
    checkin_date         DATE NOT NULL,
    checkout_date        DATE NOT NULL,
    status               ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
    assigned_staff_id    INT NULL,        -- comes from the Microservice API (employee_db.id)
    assigned_staff_name  VARCHAR(100) NULL, -- denormalized snapshot for easy display
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO bookings (guest_name, room_type, checkin_date, checkout_date, status, assigned_staff_id, assigned_staff_name)
VALUES
    ('Maria Santos',  'Deluxe Room', '2026-08-10', '2026-08-13', 'Confirmed', 1, 'Juan Dela Cruz'),
    ('John Reyes',    'Suite',       '2026-08-15', '2026-08-18', 'Pending',   2, 'Ana Lim'),
    ('Carla Mendoza', 'Standard Room','2026-08-20','2026-08-21', 'Confirmed', 3, 'Mark Tan');

-- =========================================================
-- DATABASE 2: employee_db  (Microservice — Employee API)
-- =========================================================
CREATE DATABASE IF NOT EXISTS employee_db;
USE employee_db;

CREATE TABLE IF NOT EXISTS employees (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    position   VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL
);

INSERT INTO employees (name, position, department, email) VALUES
    ('Juan Dela Cruz', 'Front Desk Officer', 'Guest Services', 'juan.delacruz@hotel.com'),
    ('Ana Lim',         'Concierge',          'Guest Services', 'ana.lim@hotel.com'),
    ('Mark Tan',        'Housekeeping Lead',  'Housekeeping',   'mark.tan@hotel.com'),
    ('Rosa Fernandez',  'Duty Manager',       'Management',     'rosa.fernandez@hotel.com'),
    ('Paolo Cruz',      'Bellhop',            'Guest Services', 'paolo.cruz@hotel.com');

-- =========================================================
-- Grants — appuser needs access to BOTH databases since
-- the shared PHP container talks to both systems.
-- =========================================================
GRANT ALL PRIVILEGES ON hotel_db.*    TO 'appuser'@'%';
GRANT ALL PRIVILEGES ON employee_db.* TO 'appuser'@'%';
FLUSH PRIVILEGES;
