-- Simple schema based on uploaded ER diagram. Adapt as needed.
drop database heritage_db;
CREATE DATABASE IF NOT EXISTS heritage_db;
USE heritage_db;

-- users
CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  address VARCHAR(255),
  phone VARCHAR(30),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255)
);

-- tours
CREATE TABLE IF NOT EXISTS tours (
  tour_id INT AUTO_INCREMENT PRIMARY KEY,
  tour_name VARCHAR(150),
  description TEXT
);

-- packages (per tour) contains hotels, transport, cost
CREATE TABLE IF NOT EXISTS packages (
  package_id INT AUTO_INCREMENT PRIMARY KEY,
  tour_id INT,
  package_name VARCHAR(150),
  total_amount DECIMAL(10,2),
  hotel_info VARCHAR(255),
  transport_info VARCHAR(255),
  FOREIGN KEY (tour_id) REFERENCES tours(tour_id) ON DELETE CASCADE
);

-- guides
CREATE TABLE IF NOT EXISTS guides (
  guide_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  phone VARCHAR(50)
);

-- transports
CREATE TABLE IF NOT EXISTS transports (
  transport_id INT AUTO_INCREMENT PRIMARY KEY,
  mode VARCHAR(50),
  vehicle_id VARCHAR(50),
  availability_status TINYINT DEFAULT 1
);

-- bookings
CREATE TABLE IF NOT EXISTS bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  package_id INT,
  guide_id INT NULL,
  transport_id INT NULL,
  number_of_persons INT,
  start_date DATE,
  end_date DATE,
  booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id),
  FOREIGN KEY (package_id) REFERENCES packages(package_id),
  FOREIGN KEY (guide_id) REFERENCES guides(guide_id),
  FOREIGN KEY (transport_id) REFERENCES transports(transport_id)
);

-- payments
CREATE TABLE IF NOT EXISTS payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT,
  amount DECIMAL(10,2),
  status VARCHAR(50),
  payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
);

-- sample data
INSERT INTO tours (tour_name, description) VALUES
('Heritage Rajasthan', 'Explore forts and palaces of Rajasthan'),
('Spiritual South India', 'Temples and backwaters tour');

INSERT INTO packages (tour_id, package_name, total_amount, hotel_info, transport_info) VALUES
(1, 'Rajasthan Classic - 5 days', 25000.00, '3-star hotels included', 'AC coach included'),
(1, 'Rajasthan Budget - 3 days', 15000.00, 'Budget stays', 'Non-AC bus'),
(2, 'South India Temples - 6 days', 30000.00, '4-star hotels', 'Flight + local transport');

INSERT INTO guides (name, phone) VALUES
('Amit Sharma', '9876543210'),
('Sita Devi', '9123456780');

INSERT INTO transports (mode, vehicle_id, availability_status) VALUES
('AC Coach', 'AC123', 1),
('Non-AC Bus', 'BUS45', 1);

-- places (sites visited under a package)
CREATE TABLE IF NOT EXISTS places (
  place_id INT AUTO_INCREMENT PRIMARY KEY,
  package_id INT,
  place_name VARCHAR(200),
  description VARCHAR(500),
  FOREIGN KEY (package_id) REFERENCES packages(package_id) ON DELETE CASCADE
);

-- sample places for packages
INSERT INTO places (package_id, place_name, description) VALUES
(1, 'Amber Fort', 'Historic fort near Jaipur with stunning architecture'),
(1, 'City Palace, Jaipur', 'Royal residence with museums and courtyards'),
(2, 'Jaisalmer Fort', 'Desert fort with sandstone structures'),
(3, 'Meenakshi Temple', 'Famous temple complex in Madurai'),
(3, 'Backwaters of Alleppey', 'Houseboat experience on Kerala backwaters');

-- sample users
INSERT INTO users (name,address,phone,email,password) VALUES
('Rajiv Chandra', 'Delhi, India', '9810012345', 'rajiv@example.com', '$2y$10$examplehash1'),
('Anita Verma', 'Mumbai, India', '9820012345', 'anita@example.com', '$2y$10$examplehash2');

-- sample bookings (assumes packages 1,2,3 exist, guides 1-2, transports 1-2)
INSERT INTO bookings (user_id, package_id, guide_id, transport_id, number_of_persons, start_date, end_date, booking_date) VALUES
(1, 1, 1, 1, 2, '2025-01-10', '2025-01-14', '2024-11-15 10:00:00'),
(2, 3, 2, 2, 4, '2025-03-05', '2025-03-10', '2024-12-01 12:30:00');

-- sample payments corresponding to above bookings
INSERT INTO payments (booking_id, amount, status, payment_date) VALUES
(1, 25000.00, 'Paid', '2024-11-15 10:05:00'),
(2, 30000.00, 'Paid', '2024-12-01 12:35:00');
