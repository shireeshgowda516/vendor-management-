CREATE DATABASE IF NOT EXISTS vendorpulse_db;
USE vendorpulse_db;

CREATE TABLE IF NOT EXISTS vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_code VARCHAR(24) NOT NULL UNIQUE,
    business_name VARCHAR(150) NOT NULL,
    contact_person VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    gst_or_reg VARCHAR(40) NOT NULL,
    category VARCHAR(80) NOT NULL,
    supply_region VARCHAR(100) NOT NULL,
    payment_terms VARCHAR(40) NOT NULL,
    capabilities TEXT NOT NULL,
    other_capability VARCHAR(255) DEFAULT '',
    notes TEXT,
    doc_path VARCHAR(255) DEFAULT '',
    doc_original_name VARCHAR(255) DEFAULT '',
    status ENUM('Pending', 'Approved', 'Suspended') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
