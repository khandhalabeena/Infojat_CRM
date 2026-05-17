<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

ob_start();
session_start();
include('assets/config/dbcon.php');

// Use Composer autoloader 
require_once __DIR__ . '/../vendor/autoload.php';

function sanitize_input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

$customer_name = sanitize_input($_POST['customer_name'] ?? '');
$customer_email = sanitize_input($_POST['email'] ?? '');
$customer_code = sanitize_input($_POST['customer_code'] ?? '');
$account_code = sanitize_input($_POST['account_code'] ?? '');
$account_name = sanitize_input($_POST['account_name'] ?? '');
$address = sanitize_input($_POST['address'] ?? '');
$city = sanitize_input($_POST['city'] ?? '');
$state = sanitize_input($_POST['state'] ?? '');
$mobile = sanitize_input($_POST['mobile'] ?? '');

// New bank and financial fields
$beneficiary_name = sanitize_input($_POST['beneficiary_name'] ?? '');
$bank_name = sanitize_input($_POST['bank_name'] ?? '');
$account_number = sanitize_input($_POST['account_number'] ?? '');
$ifsc_code = sanitize_input($_POST['ifsc_code'] ?? '');
$branch = sanitize_input($_POST['branch'] ?? '');
$client_gst_no = sanitize_input($_POST['client_gst_no'] ?? '');
$payment_terms = sanitize_input($_POST['payment_terms'] ?? '');
$delivery = sanitize_input($_POST['delivery'] ?? '');
$quotation_validity = sanitize_input($_POST['quotation_validity'] ?? '');
$remarks = sanitize_input($_POST['remarks'] ?? '');
$sub_total = sanitize_input($_POST['sub_total'] ?? '0');
$freight = sanitize_input($_POST['freight'] ?? '0');
$loading = sanitize_input($_POST['loading'] ?? '0');
$ec = sanitize_input($_POST['ec'] ?? '0');
$discount = sanitize_input($_POST['discount'] ?? '0');
$gst_amount = sanitize_input($_POST['gst_amount'] ?? '0');
$net_amount = sanitize_input($_POST['net_amount'] ?? '0');

$required_customer_fields = [
    'customer_name' => $customer_name,
    'email' => $customer_email,
    'customer_code' => $customer_code,
    'account_code' => $account_code,
    'account_name' => $account_name,
    'address' => $address,
    'city' => $city,
    'state' => $state,
    'mobile' => $mobile
];

foreach ($required_customer_fields as $field => $value) {
    if (empty($value)) {
        $_SESSION['status'] = "Please fill all customer details. Missing: $field";
        header("Location: quotation-create.php");
        exit();
    }
}

if (!isset($_POST['product_ids']) || empty($_POST['product_ids'])) {
    $_SESSION['status'] = "Please select at least one product.";
    header("Location: quotation-create.php");
    exit();
}

$quotation_number = 'QTN-' . strtoupper(uniqid());
$quotation_date = date('d-m-Y');

mysqli_begin_transaction($conn);

try {
    $query = "INSERT INTO quotations (quotation_number, quotation_date, customer_code, customer_name, account_code, account_name, address, city, state, mobile, customer_email, beneficiary_name, bank_name, account_number, ifsc_code, branch, client_gst_no, payment_terms, delivery, quotation_validity, sub_total, freight, loading, ec, gst_amount, net_amount)
            VALUES ('$quotation_number', '$quotation_date', '$customer_code', '$customer_name', '$account_code', '$account_name', '$address', '$city', '$state', '$mobile', '$customer_email', '$beneficiary_name', '$bank_name', '$account_number', '$ifsc_code', '$branch', '$client_gst_no', '$payment_terms', '$delivery', '$quotation_validity', '$sub_total', '$freight', '$loading', '$ec', '$gst_amount', '$net_amount')";
    if (!mysqli_query($conn, $query)) {
        throw new Exception("Error saving quotation: " . mysqli_error($conn));
    }

    $quotation_id = mysqli_insert_id($conn);

    $product_rows = '';
    $total_quantity = 0;
    $net_amount = 0;
    $sno = 1;

    foreach ($_POST['product_ids'] as $product_id) {
        $product_id = sanitize_input($product_id);
        $price = sanitize_input($_POST['price_' . $product_id] ?? '0');
        $quantity = sanitize_input($_POST['quantity_' . $product_id] ?? '0');

        if ($quantity <= 0 || $price <= 0) {
            throw new Exception("Invalid product details for product ID: $product_id");
        }

        // Fetch complete product details
        $product_query = "SELECT * FROM product WHERE id = '$product_id'";
        $product_result = mysqli_query($conn, $product_query);
        if (!$product_result) {
            throw new Exception("Error fetching product details: " . mysqli_error($conn));
        }
        $product = mysqli_fetch_assoc($product_result);

        $subtotal = floatval($price) * floatval($quantity);
        $net_amount += $subtotal;
        $total_quantity += $quantity;

        // Insert into quotation_items
        $item_query = "INSERT INTO quotation_items (quotation_id, product_id, price, quantity, subtotal, total_amount) 
                    VALUES ('$quotation_id', '$product_id', '$price', '$quantity', '$subtotal', '$subtotal')";
        if (!mysqli_query($conn, $item_query)) {
            throw new Exception("Error saving product details: " . mysqli_error($conn));
        }

        // Build product rows (only selected fields)
        $product_rows .= "<tr>
            <td class='center'>{$sno}</td>
            <td class='left'>{$product['name']}</td>
            <td class='left'>{$product['description']}</td>
            <td class='center'><img src='assets/{$product['image']}' style='width: 100px; height: 100px; object-fit: cover;'></td>
            <td class='center'>{$quantity}</td>
            <td class='right'>" . number_format($price, 2) . "</td>
            <td class='right'>" . number_format($subtotal, 2) . "</td>
        </tr>";
        $sno++;
    }

    mysqli_commit($conn);

    $amount_words = ucwords(trim(preg_replace('/\s+/', ' ', convertNumberToWords($net_amount)))) . ' Only';

    ob_start();
    include('quotation-template-full.php');  // template with placeholders
    $html = ob_get_clean();

    $replacements = [
        '{{quotation_number}}' => $quotation_number,
        '{{quotation_date}}' => $quotation_date,
        '{{customer_code}}' => $customer_code,
        '{{customer_name}}' => $customer_name,
        '{{account_code}}' => $account_code,
        '{{account_name}}' => $account_name,
        '{{address}}' => $address,
        '{{city}}' => $city,
        '{{state}}' => $state,
        '{{mobile}}' => $mobile,
        '{{email}}' => $customer_email,
        '{{product_rows}}' => $product_rows,
        '{{total_quantity}}' => $total_quantity,
        '{{net_amount}}' => number_format($net_amount, 2),
        '{{amount_words}}' => $amount_words,
        '{{beneficiary_name}}' => $beneficiary_name,
        '{{bank_name}}' => $bank_name,
        '{{account_number}}' => $account_number,
        '{{ifsc_code}}' => $ifsc_code,
        '{{branch}}' => $branch,
        '{{client_gst}}' => $client_gst_no,
        '{{payment_terms}}' => $payment_terms,
        '{{delivery}}' => $delivery,
        '{{quotation_validity}}' => $quotation_validity,
        '{{remarks}}' => $remarks,
        '{{sub_total}}' => number_format($sub_total, 2),
        '{{freight}}' => number_format($freight, 2),
        '{{loading}}' => number_format($loading, 2),
        '{{ec}}' => number_format($ec, 2),
        '{{discount}}' => number_format($discount, 2),
        '{{gst_amount}}' => number_format($gst_amount, 2),
        '{{total_taxable}}' => number_format($sub_total, 2),
        '{{total_gst}}' => number_format($gst_amount, 2)
    ];

    foreach ($replacements as $key => $value) {
        $html = str_replace($key, $value, $html);
    }

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_left' => 15,
        'margin_right' => 15,
        'margin_top' => 16,
        'margin_bottom' => 16,
        'margin_header' => 9,
        'margin_footer' => 9
    ]);

    $mpdf->WriteHTML($html);
    $mpdf->Output("Quotation-$quotation_id.pdf", "I");
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['status'] = "Error: " . $e->getMessage();
    header("Location: quotation-create.php");
    exit();
}

function convertNumberToWords($number) {
    $hyphen = '-';
    $conjunction = ' and ';
    $separator = ', ';
    $negative = 'negative ';
    $decimal = ' point ';
    $dictionary = [
        0 => 'zero',
        1 => 'one',
        2 => 'two',
        3 => 'three',
        4 => 'four',
        5 => 'five',
        6 => 'six',
        7 => 'seven',
        8 => 'eight',
        9 => 'nine',
        10 => 'ten',
        11 => 'eleven',
        12 => 'twelve',
        13 => 'thirteen',
        14 => 'fourteen',
        15 => 'fifteen',
        16 => 'sixteen',
        17 => 'seventeen',
        18 => 'eighteen',
        19 => 'nineteen',
        20 => 'twenty',
        30 => 'thirty',
        40 => 'forty',
        50 => 'fifty',
        60 => 'sixty',
        70 => 'seventy',
        80 => 'eighty',
        90 => 'ninety',
        100 => 'hundred',
        1000 => 'thousand',
        100000 => 'lakh',
        10000000 => 'crore'
    ];

    if (!is_numeric($number)) return false;
    if ($number < 0) return $negative . convertNumberToWords(abs($number));
    $string = '';

    if ($number < 21) {
        $string = $dictionary[$number];
    } elseif ($number < 100) {
        $tens = ((int) ($number / 10)) * 10;
        $units = $number % 10;
        $string = $dictionary[$tens];
        if ($units) $string .= $hyphen . $dictionary[$units];
    } elseif ($number < 1000) {
        $hundreds = $number / 100;
        $remainder = $number % 100;
        $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
        if ($remainder) $string .= $conjunction . convertNumberToWords($remainder);
    } else {
        foreach ([10000000 => 'crore', 100000 => 'lakh', 1000 => 'thousand'] as $divisor => $word) {
            if ($number >= $divisor) {
                $count = floor($number / $divisor);
                $number %= $divisor;
                $string .= convertNumberToWords($count) . ' ' . $word;
                if ($number > 0) $string .= $separator;
            }
        }
        if ($number > 0) $string .= convertNumberToWords($number);
    }
    return $string;
}
?>
