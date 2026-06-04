-- =============================================
-- Livora Platform — Database Setup
-- Run this in your MySQL client or phpMyAdmin
-- =============================================

CREATE DATABASE IF NOT EXISTS livora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE livora;

-- Users table (supports roles: user, maid, cook)
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  UNIQUE NOT NULL,
    password    VARCHAR(255)  NOT NULL,
    role        ENUM('user','maid','cook') DEFAULT 'user',
    phone       VARCHAR(20),
    city        VARCHAR(100),
    bio         TEXT,
    avatar      VARCHAR(255)  DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Roommate listings
CREATE TABLE IF NOT EXISTS roommates (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    title        VARCHAR(200) NOT NULL,
    city         VARCHAR(100) NOT NULL,
    area         VARCHAR(150),
    rent         DECIMAL(10,2) NOT NULL,
    room_type    ENUM('private','shared','studio','1bhk','2bhk','3bhk') DEFAULT 'private',
    preferences  TEXT,
    amenities    TEXT,
    gender_pref  ENUM('any','male','female') DEFAULT 'any',
    available    TINYINT(1) DEFAULT 1,
    image        VARCHAR(255) DEFAULT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Maid & Cook services
CREATE TABLE IF NOT EXISTS services (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT DEFAULT NULL,
    name         VARCHAR(150) NOT NULL,
    type         ENUM('maid','cook') NOT NULL,
    city         VARCHAR(100) NOT NULL,
    area         VARCHAR(150),
    price        DECIMAL(10,2) NOT NULL,
    price_type   ENUM('per_hour','per_day','per_month') DEFAULT 'per_month',
    experience   INT DEFAULT 0 COMMENT 'years of experience',
    description  TEXT,
    skills       TEXT,
    availability TEXT,
    rating       DECIMAL(3,2) DEFAULT 0.00,
    image        VARCHAR(255) DEFAULT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Bookings / Contact requests
CREATE TABLE IF NOT EXISTS bookings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    sender_id     INT NOT NULL,
    receiver_id   INT DEFAULT NULL,
    service_id    INT DEFAULT NULL,
    roommate_id   INT DEFAULT NULL,
    message       TEXT NOT NULL,
    contact_email VARCHAR(150),
    contact_phone VARCHAR(20),
    status        ENUM('pending','accepted','rejected','completed') DEFAULT 'pending',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Messages / Chat
CREATE TABLE IF NOT EXISTS messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    sender_id   INT NOT NULL,
    receiver_id INT NOT NULL,
    message     TEXT NOT NULL,
    is_read     TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- Seed Data (Sample listings)
-- =============================================

INSERT INTO users (name, email, password, role, city, bio) VALUES
('Admin User',   'admin@livora.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Mumbai',    'Platform admin'),
('Priya Sharma', 'priya@livora.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maid', 'Delhi',     'Experienced house help with 5 years of service.'),
('Ravi Kumar',   'ravi@livora.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cook', 'Bangalore', 'Professional cook specializing in North & South Indian cuisine.'),
('Anjali Singh', 'anjali@livora.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Mumbai',    'Looking for a 2BHK roommate near Andheri.'),
('Mohit Verma',  'mohit@livora.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maid', 'Pune',     'Reliable maid for deep cleaning and daily help.'),
('Sunita Rao',   'sunita@livora.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cook', 'Hyderabad', 'Specializes in Andhra and Continental dishes.');

-- All seed passwords are: password

INSERT INTO roommates (user_id, title, city, area, rent, room_type, preferences, amenities, gender_pref) VALUES
(4, 'Spacious 2BHK near Andheri Metro',        'Mumbai',    'Andheri West',   12000, '2bhk',    'Non-smoker, working professional preferred', 'WiFi, AC, Geyser, Parking',         'any'),
(1, 'Private Room in Koramangala Flat',         'Bangalore', 'Koramangala',     8500, 'private', 'IT professional, vegetarian preferred',     'WiFi, Gym, Power backup',           'male'),
(4, 'Affordable Shared Room in Powai',          'Mumbai',    'Powai',           5500, 'shared',  'Students or freshers welcome',              'WiFi, Kitchen access, Water purifier','female'),
(1, 'Studio Apartment in Cyber City',           'Gurugram',  'DLF Cyber City', 15000, 'studio',  'Working professional, no pets',             'Fully furnished, AC, Security',     'any'),
(1, 'Cozy 1BHK in Baner',                       'Pune',      'Baner',           9000, '1bhk',    'Vegetarian preferred, clean habits',        'WiFi, Geyser, Covered parking',     'female'),
(1, '3BHK Flat Share in Jubilee Hills',         'Hyderabad', 'Jubilee Hills',  10000, '3bhk',    'Professionals only, no smoking',            'WiFi, 24hr water, Generator backup','any');

INSERT INTO services (user_id, name, type, city, area, price, price_type, experience, description, skills, availability) VALUES
(2, 'Priya Sharma',  'maid', 'Delhi',     'South Delhi',   8000,  'per_month', 5,  'Experienced maid for full home cleaning, utensils, mopping, and laundry.', 'Cleaning, Utensils, Laundry, Ironing',      'Mon-Sat, 8AM-2PM'),
(5, 'Mohit Verma',   'maid', 'Pune',      'Kothrud',       6500,  'per_month', 3,  'Reliable daily maid available for morning or evening shifts.',           'Sweeping, Mopping, Utensils, Dusting',      'Flexible timings'),
(6, 'Sunita Rao',    'cook', 'Hyderabad', 'Banjara Hills', 10000, 'per_month', 7,  'Expert in Andhra, North Indian and Continental cooking. Very hygienic.',  'Andhra, North Indian, Continental, Baking',  'Mon-Sun, 7AM-10AM'),
(3, 'Ravi Kumar',    'cook', 'Bangalore', 'Indiranagar',   12000, 'per_month', 8,  'Professional cook for families and bachelors. Can prepare 4 meals/day.',  'North Indian, South Indian, Chinese, Rotis', 'Flexible, live-in option available'),
(1, 'Deepika Nair',  'maid', 'Mumbai',    'Malad',         7500,  'per_month', 4,  'Trusted maid for household cleaning and baby care assistance.',           'Cleaning, Baby care, Cooking basics',        'Morning shift, 6AM-12PM'),
(1, 'Arjun Reddy',   'cook', 'Chennai',   'Velachery',     9500,  'per_month', 6,  'Skilled cook offering breakfast, lunch and dinner. South Indian expert.', 'South Indian, Tamil Nadu specials, Snacks',  'Daily, 6AM-9PM'),
(1, 'Kavita Joshi',  'maid', 'Gurugram',  'Sector 56',     7000,  'per_month', 2,  'Part-time maid for small apartments and bachelors.',                     'Dusting, Mopping, Utensils',                 'Morning or evening slot'),
(1, 'Meena Patel',   'cook', 'Pune',      'Viman Nagar',   11000, 'per_month', 9,  'Experienced cook, vegetarian specialist, also prepares tiffin services.', 'Gujarati, Rajasthani, Vegetarian, Tiffin',   'Daily, 7AM-11AM');
