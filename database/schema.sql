CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('home','agri') NOT NULL,
    description TEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NULL,
    image VARCHAR(255) NULL,
    in_stock TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(120) NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    client_type ENUM('Home','Farmer','Company','School','Government Agency') NOT NULL DEFAULT 'Home',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NULL,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    service_id INT NOT NULL,
    client_type VARCHAR(30) NOT NULL,
    booking_date DATE NOT NULL,
    location VARCHAR(200) NOT NULL,
    details TEXT NULL,
    status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL,
    FOREIGN KEY (service_id) REFERENCES services(id)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    phone VARCHAR(15) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    checkout_request_id VARCHAR(100) NULL,
    mpesa_receipt VARCHAR(30) NULL,
    status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id)
);
INSERT INTO services (name, category, description) VALUES
('House Pest Control', 'home', 'Cockroaches, mice, rats, bedbugs, spiders, termites and other household pests.'),
('Seats Cleaning', 'home', 'Sofa and seat deep cleaning for homes, offices and vehicles.'),
('Carpet Cleaning', 'home', 'Thorough carpet cleaning that removes stains, dust and germs.'),
('Lawn Maintenance', 'home', 'Mowing, trimming and general compound upkeep.'),
('Agronomy Consultancy', 'agri', 'Advice on crop selection, soil, weeds, pests and better yields.'),
('Farm Pest Control', 'agri', 'Control of rodents, termites and other pests on your farm.');
