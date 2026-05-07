-- Sports Centre Management System
-- Database: sports_centre_db

DROP DATABASE IF EXISTS sports_centre_db;
CREATE DATABASE sports_centre_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sports_centre_db;

-- =============================
-- 1) TABLE CREATION (DDL)
-- =============================

CREATE TABLE roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(30) NOT NULL UNIQUE
);

-- Supertype table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_sha VARCHAR(64) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(role_id)
);

CREATE TABLE membership_plans (
    plan_id INT AUTO_INCREMENT PRIMARY KEY,
    plan_name VARCHAR(50) NOT NULL,
    duration_months INT NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

-- Subtype 1 of users
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    plan_id INT NOT NULL,
    membership_start DATE NOT NULL,
    membership_end DATE NOT NULL,
    status ENUM('active', 'expired', 'frozen') DEFAULT 'active',
    CONSTRAINT fk_members_user FOREIGN KEY (user_id) REFERENCES users(user_id),
    CONSTRAINT fk_members_plan FOREIGN KEY (plan_id) REFERENCES membership_plans(plan_id)
);

CREATE TABLE sports (
    sport_id INT AUTO_INCREMENT PRIMARY KEY,
    sport_name VARCHAR(50) NOT NULL UNIQUE,
    is_indoor TINYINT(1) DEFAULT 1
);

CREATE TABLE courts (
    court_id INT AUTO_INCREMENT PRIMARY KEY,
    sport_id INT NOT NULL,
    court_name VARCHAR(60) NOT NULL,
    capacity INT NOT NULL,
    hourly_fee DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_courts_sport FOREIGN KEY (sport_id) REFERENCES sports(sport_id)
);

-- Subtype 2 of users
CREATE TABLE staff (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    position_title VARCHAR(60) NOT NULL,
    salary DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_staff_user FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    court_id INT NOT NULL,
    reservation_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    reservation_status ENUM('booked', 'completed', 'cancelled') DEFAULT 'booked',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_res_member FOREIGN KEY (member_id) REFERENCES members(member_id),
    CONSTRAINT fk_res_court FOREIGN KEY (court_id) REFERENCES courts(court_id)
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'card', 'transfer') NOT NULL,
    payment_date DATE NOT NULL,
    CONSTRAINT fk_pay_res FOREIGN KEY (reservation_id) REFERENCES reservations(reservation_id)
);

-- =============================
-- 2) SAMPLE DATA (DML INSERT)
-- =============================

INSERT INTO roles (role_name) VALUES
('admin'),
('member'),
('staff');

INSERT INTO membership_plans (plan_name, duration_months, price) VALUES
('Monthly Basic', 1, 40.00),
('Quarterly Plus', 3, 105.00),
('Annual Pro', 12, 360.00);

INSERT INTO users (role_id, full_name, email, password_sha, phone) VALUES
(1, 'Ayse Yilmaz', 'admin@sports.local', SHA2('Admin123!', 256), '555-1001'),
(2, 'Emre Demir', 'emre@sports.local', SHA2('Member123!', 256), '555-1002'),
(2, 'Zeynep Kaya', 'zeynep@sports.local', SHA2('Member123!', 256), '555-1003'),
(2, 'Can Arslan', 'can@sports.local', SHA2('Member123!', 256), '555-1004'),
(3, 'Mert Acar', 'mert@sports.local', SHA2('Staff123!', 256), '555-1005');

INSERT INTO members (user_id, plan_id, membership_start, membership_end, status) VALUES
(2, 1, '2026-05-01', '2026-06-01', 'active'),
(3, 2, '2026-04-01', '2026-07-01', 'active'),
(4, 3, '2026-01-15', '2027-01-15', 'active');

INSERT INTO staff (user_id, position_title, salary) VALUES
(5, 'Tennis Coach', 1800.00);

INSERT INTO sports (sport_name, is_indoor) VALUES
('Tennis', 0),
('Basketball', 1),
('Swimming', 1),
('Badminton', 1);

INSERT INTO courts (sport_id, court_name, capacity, hourly_fee) VALUES
(1, 'Court A', 4, 25.00),
(1, 'Court B', 4, 25.00),
(2, 'Basket Hall 1', 12, 50.00),
(4, 'Badminton Arena', 4, 20.00);

INSERT INTO reservations (member_id, court_id, reservation_date, start_time, end_time, reservation_status) VALUES
(1, 1, '2026-05-10', '10:00:00', '11:00:00', 'booked'),
(2, 3, '2026-05-11', '18:00:00', '19:30:00', 'completed'),
(3, 4, '2026-05-12', '09:00:00', '10:00:00', 'booked');

INSERT INTO payments (reservation_id, amount, payment_method, payment_date) VALUES
(1, 25.00, 'card', '2026-05-10'),
(2, 75.00, 'transfer', '2026-05-11'),
(3, 20.00, 'cash', '2026-05-12');

-- =============================
-- 3) REQUIRED 5 SELECT QUERIES
-- =============================

-- Q1) Subquery:
-- List members whose total payment amount is above the average payment.
SELECT u.full_name, SUM(p.amount) AS total_paid
FROM users u
JOIN members m ON u.user_id = m.user_id
JOIN reservations r ON m.member_id = r.member_id
JOIN payments p ON r.reservation_id = p.reservation_id
GROUP BY u.full_name
HAVING SUM(p.amount) > (
    SELECT AVG(amount) FROM payments
);

-- Q2) JOIN:
-- Show reservation details with member name, sport, and court.
SELECT r.reservation_id, u.full_name AS member_name, s.sport_name, c.court_name, r.reservation_date
FROM reservations r
JOIN members m ON r.member_id = m.member_id
JOIN users u ON m.user_id = u.user_id
JOIN courts c ON r.court_id = c.court_id
JOIN sports s ON c.sport_id = s.sport_id
ORDER BY r.reservation_date;

-- Q3) GROUP BY:
-- Count how many reservations exist per sport branch.
SELECT s.sport_name, COUNT(*) AS reservation_count
FROM reservations r
JOIN courts c ON r.court_id = c.court_id
JOIN sports s ON c.sport_id = s.sport_id
GROUP BY s.sport_name
ORDER BY reservation_count DESC;

-- Q4) Date function:
-- Show reservations in May 2026 using MONTH() and YEAR().
SELECT reservation_id, reservation_date, start_time, end_time
FROM reservations
WHERE MONTH(reservation_date) = 5
  AND YEAR(reservation_date) = 2026;

-- Q5) Character/String function:
-- List members in uppercase and show first 3 chars of their email.
SELECT UPPER(full_name) AS member_name_upper, LEFT(email, 3) AS email_prefix
FROM users
WHERE role_id = 2;
