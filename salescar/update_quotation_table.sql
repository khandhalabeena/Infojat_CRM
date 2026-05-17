-- SQL script to add new columns to quotations table
-- Run this script in your MySQL database to add the new fields

ALTER TABLE quotations 
ADD COLUMN beneficiary_name VARCHAR(255),
ADD COLUMN bank_name VARCHAR(255),
ADD COLUMN account_number VARCHAR(255),
ADD COLUMN ifsc_code VARCHAR(255),
ADD COLUMN branch VARCHAR(255),
ADD COLUMN client_gst_no VARCHAR(255),
ADD COLUMN payment_terms VARCHAR(255),
ADD COLUMN delivery VARCHAR(255),
ADD COLUMN quotation_validity VARCHAR(255),
ADD COLUMN sub_total DECIMAL(10,2) DEFAULT 0.00,
ADD COLUMN freight DECIMAL(10,2) DEFAULT 0.00,
ADD COLUMN loading DECIMAL(10,2) DEFAULT 0.00,
ADD COLUMN ec DECIMAL(10,2) DEFAULT 0.00,
ADD COLUMN gst_amount DECIMAL(10,2) DEFAULT 0.00,
ADD COLUMN net_amount DECIMAL(10,2) DEFAULT 0.00;

-- Note: All fields are now manual entry fields with no default values
-- Users will need to enter bank details and other information for each quotation
