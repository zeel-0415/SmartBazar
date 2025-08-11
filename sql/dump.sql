CREATE DATABASE vendor_app;
USE vendor_app;

CREATE TABLE vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    category VARCHAR(100),
    description TEXT,
    location VARCHAR(100),
    phone VARCHAR(20),
    upi_id VARCHAR(100),
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    visits INT DEFAULT 0,
    rating FLOAT DEFAULT 0
);

INSERT INTO vendors (name, category, description, location, phone, upi_id, image_path) VALUES
('Sharma Tea Stall', 'Food & Beverages', 'Fresh tea and snacks', 'Mira Road', '919876543210', 'sharma@upi', 'uploads/vendor1.jpg'),
('Ravi Fruits', 'Fruits', 'Organic seasonal fruits', 'Bhayandar East', '919812345678', 'ravi@upi', 'uploads/vendor2.jpg'),
('Meena Boutique', 'Clothing', 'Traditional and modern wear', 'Mira Road', '919823456789', 'meena@upi', 'uploads/vendor3.jpg'),
('Suresh Electronics', 'Electronics', 'Mobile accessories and repair', 'Bhayandar West', '919834567890', 'suresh@upi', 'uploads/vendor4.jpg');
