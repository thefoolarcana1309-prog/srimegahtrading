-- 1. Create users table
CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_phonenum VARCHAR(20) NOT NULL UNIQUE,
    user_name VARCHAR(100) NOT NULL,
    user_password VARCHAR(255) NOT NULL,
    user_role ENUM('admin','promoter') DEFAULT 'promoter',
    user_status ENUM('active','inactive','banned') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Create freegift table
CREATE TABLE freegift (
    freegift_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    freegift_name VARCHAR(100) NOT NULL,
    freegift_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Create sale table
CREATE TABLE sale (
    sale_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    freegift_id INT UNSIGNED,
    bill_num VARCHAR(50) NOT NULL UNIQUE,
    sale_price DECIMAL(10, 2) NOT NULL,
    imei_num VARCHAR(15) NOT NULL,
    sale_status ENUM('pending', 'rejected', 'resubmit', 'approved', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Foreign Keys
    FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (freegift_id) REFERENCES freegift(freegift_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Create category table
CREATE TABLE category (
    category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    category_description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6. Create product table
CREATE TABLE product (
    product_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    prod_variant VARCHAR(100),     -- e.g. 128GB, 256GB
    prod_color VARCHAR(50),        -- e.g. Black, Blue, Red
    prod_model VARCHAR(100),       -- e.g. iPhone 15 Pro, Galaxy S24
    brand_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Foreign Keys
    FOREIGN KEY (category_id) REFERENCES category(category_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (brand_id) REFERENCES brand(brand_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- 7. Create stock table
CREATE TABLE stock (
    stock_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    imei_num VARCHAR(15) NOT NULL UNIQUE, -- IMEI typically 15 digits
    kiosk_id INT UNSIGNED NOT NULL,
    status ENUM('available', 'sold', 'defective') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Foreign Keys
    FOREIGN KEY (product_id) REFERENCES product(product_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (kiosk_id) REFERENCES kiosk(kiosk_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 8. Create branch table
-- Create branch table without kiosk_id foreign key
CREATE TABLE branch (
    branch_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    branch_name VARCHAR(100) NOT NULL UNIQUE,
    branch_loc VARCHAR(255) NOT NULL, -- Location description (e.g., address or city)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Create kiosk table with foreign key to branch
CREATE TABLE kiosk (
    kiosk_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kiosk_name VARCHAR(100) NOT NULL UNIQUE,
    branch_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Foreign Key
    FOREIGN KEY (branch_id) REFERENCES branch(branch_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Insert dummy data into branch table
INSERT INTO branch (branch_name, branch_loc) VALUES
('KB Mall', '123 Jalan City, Kuala Lumpur, Malaysia'),
('Pasir Mas', '45 Sunway Avenue, Petaling Jaya, Malaysia'),
('AEON Mall', '78 Georgetown Road, Penang, Malaysia'),
('Pasir Mas', '12 Jalan Premium, Johor Bahru, Malaysia');

-- Insert dummy data into kiosk table
INSERT INTO kiosk (kiosk_name, branch_id) VALUES
('Kiosk A1 - KB Mall', 1),
('Kiosk A2 - KB Mall', 1),
('Kiosk B1 - Pasir Mas', 2),
('Kiosk C1 - Penang', 3),
('Kiosk D1 - Aeon', 4),
('Kiosk D2 - Aeon', 4);