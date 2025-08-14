CREATE DATABASE ca_portal;
USE ca_portal;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    otp VARCHAR(6),
    otp_expiry DATETIME,
    verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


-- Requests Table
CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    status ENUM('Pending','In Progress','Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- Notifications Table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    page_link VARCHAR(255) NOT NULL
);

-- Example service entries
INSERT INTO services (name, description, page_link) VALUES
('Income Tax Filing', 'File your income tax returns quickly and accurately.', 'service_income_tax.php'),
('GST Registration', 'Register your business for GST in a hassle-free manner.', 'service_gst_registration.php'),
('Company Incorporation', 'Incorporate your company with all legal requirements.', 'service_company_incorporation.php');
ALTER TABLE users ADD profile_pic VARCHAR(255) DEFAULT NULL;
-- Income Tax Filing table
CREATE TABLE income_tax_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    full_name VARCHAR(100),
    pan_number VARCHAR(15),
    email VARCHAR(100),
    mobile VARCHAR(15),
    annual_income DECIMAL(12,2),
    deductions DECIMAL(12,2),
    taxable_income DECIMAL(12,2),
    tax_payable DECIMAL(12,2),
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- GST Registration table
CREATE TABLE gst_registration_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    business_name VARCHAR(150),
    owner_name VARCHAR(100),
    email VARCHAR(100),
    mobile VARCHAR(15),
    business_turnover DECIMAL(12,2),
    gst_state VARCHAR(50),
    gst_category VARCHAR(50),
    gst_fee DECIMAL(12,2),
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Company Incorporation table
CREATE TABLE company_incorporation_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    company_name VARCHAR(150),
    director_name VARCHAR(100),
    email VARCHAR(100),
    mobile VARCHAR(15),
    capital DECIMAL(12,2),
    incorporation_fee DECIMAL(12,2),
    total_cost DECIMAL(12,2),
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE documents ADD title VARCHAR(255) AFTER file_name;
ALTER TABLE documents 
    ADD title VARCHAR(255) AFTER user_id,
    ADD category VARCHAR(50) AFTER title,
    ADD file_path VARCHAR(255) AFTER category;
