# Quotation Fields Update Documentation

## Overview
This update adds comprehensive bank details and financial summary fields to the quotation system. The new fields provide complete payment and delivery information for professional quotations.

## New Fields Added

### Bank Details Section
1. **Beneficiary Name** - Name of the account holder (manual entry)
2. **Bank Name** - Name of the bank (manual entry)
3. **A/C NO** - Account number (manual entry)
4. **IFSC CODE** - Bank IFSC code (manual entry)
5. **Branch** - Bank branch name (manual entry)
6. **Client GST No** - Client's GST number (manual entry)

### Terms & Conditions
7. **Payment Terms** - Payment conditions (manual entry)
8. **Delivery** - Delivery timeline (manual entry)
9. **Quotation Validity** - Validity period (manual entry)

### Financial Summary
10. **SUB TOTAL** - Total taxable amount (auto-calculated)
11. **FREIGHT** - Freight charges (user input)
12. **LOADING** - Loading charges (user input)
13. **E & C** - Engineering & Commissioning charges (user input)
14. **GST AMOUNT** - Total GST amount (auto-calculated)
15. **NET AMOUNT** - Final amount including all charges (auto-calculated)
16. **Amount (in words)** - Net amount written in words (auto-generated)

## Files Modified

### 1. quotation-create.php
- Added Bank Details section with 6 new fields (including Client GST No)
- Added Financial Summary section with 7 new fields
- Implemented dynamic calculation JavaScript
- Added real-time total calculation
- Added amount-to-words conversion
- Removed default values - all fields now require manual entry

### 2. quotation-save.php
- Added sanitization for all new fields
- Updated database INSERT query to include new columns
- Added field replacements for PDF template
- Enhanced error handling for new fields

### 3. quotation-template-full.php
- Updated PDF template to use dynamic field values
- Replaced hardcoded values with template variables
- Maintained professional formatting

### 4. Database Schema (update_quotation_table.sql)
- Added 16 new columns to quotations table (including client_gst_no)
- Removed default values - all fields require manual entry
- Included data type specifications

## Installation Instructions

### Step 1: Update Database
Run the SQL script to add new columns to your quotations table:

```sql
-- Execute the contents of update_quotation_table.sql
-- This will add all necessary columns with default values
```

### Step 2: Verify Files
Ensure all modified files are in place:
- `salescar/quotation-create.php` (updated)
- `salescar/quotation-save.php` (updated)
- `salescar/quotation-template-full.php` (updated)
- `salescar/update_quotation_table.sql` (new)

### Step 3: Test Functionality
1. Create a new quotation
2. Verify all fields are displayed correctly
3. Test dynamic calculations
4. Generate PDF to confirm template updates

## Features

### Dynamic Calculations
- **Real-time Updates**: Totals recalculate automatically when quantities or charges change
- **GST Calculation**: Automatic GST calculation based on product rates
- **Amount in Words**: Automatic conversion of numbers to words
- **Additional Charges**: Support for freight, loading, and E&C charges

### User Experience
- **Manual Entry**: All bank details and terms require manual entry for each quotation
- **Validation**: All fields are required and validated
- **Responsive Design**: Fields are organized in a clean, responsive layout
- **Professional Output**: PDF maintains professional appearance
- **Client GST Support**: Dedicated field for client GST number

### Data Management
- **Database Storage**: All fields are stored in the database
- **Backward Compatibility**: Existing quotations remain functional
- **Manual Entry**: No default values - each quotation requires complete information

## Usage

### Creating a Quotation
1. Select products as usual
2. Fill in customer details
3. Enter bank details (all fields required)
4. Enter client GST number
5. Enter payment terms, delivery, and validity
6. Enter additional charges (freight, loading, E&C)
7. Review calculated totals
8. Save quotation

### PDF Output
The generated PDF includes:
- Complete bank details
- Payment terms and delivery information
- Detailed financial breakdown
- Professional formatting

## Technical Details

### JavaScript Functions
- `calculateTotals()`: Calculates all financial totals
- `convertNumberToWords()`: Converts numbers to words
- Event listeners for real-time updates

### Database Columns Added
```sql
beneficiary_name VARCHAR(255)
bank_name VARCHAR(255)
account_number VARCHAR(255)
ifsc_code VARCHAR(255)
branch VARCHAR(255)
client_gst_no VARCHAR(255)
payment_terms VARCHAR(255)
delivery VARCHAR(255)
quotation_validity VARCHAR(255)
sub_total DECIMAL(10,2)
freight DECIMAL(10,2)
loading DECIMAL(10,2)
ec DECIMAL(10,2)
gst_amount DECIMAL(10,2)
net_amount DECIMAL(10,2)
```

## Support
For any issues or questions regarding these updates, please refer to the code comments or contact the development team.

## Version
- **Version**: 1.0
- **Date**: Current
- **Compatibility**: PHP 7.4+, MySQL 5.7+
