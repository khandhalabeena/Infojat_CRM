<?php
session_start();
include('assets/config/dbcon.php');

if (!isset($_GET['id'])) {
    die("Quotation ID missing");
}
$quotation_id = intval($_GET['id']);

$quote_res = mysqli_query($conn, "SELECT * FROM quotations WHERE id = $quotation_id");
if (mysqli_num_rows($quote_res) == 0) {
    die("Quotation not found");
}
$quotation = mysqli_fetch_assoc($quote_res);

$item_query = mysqli_query($conn, "
    SELECT qi.*, p.name, p.image, p.gst_percentage 
    FROM quotation_items qi
    JOIN product p ON p.id = qi.product_id
    WHERE qi.quotation_id = $quotation_id
");

$items = [];
while ($item = mysqli_fetch_assoc($item_query)) {
    $items[] = $item;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quotation PDF</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            padding: 20px;
            font-family: 'Arial';
        }
        .img-thumbnail {
            height: 150px;
            object-fit: contain;
        }
        .table th, .table td {
            vertical-align: middle !important;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="text-right no-print mb-3">
        <a href="quotation-list.php" class="btn btn-secondary">Back</a>
    </div>

    <h2 class="mb-4">Quotation Details</h2>

    <p><strong>Quotation Number:</strong> <?php echo $quotation['quotation_number']; ?></p>
    <p><strong>Quotation Date:</strong> <?php echo date('d-m-Y', strtotime($quotation['quotation_date'])); ?></p>
    <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($quotation['customer_name']); ?></p>
    <p><strong>Customer Email:</strong> <?php echo htmlspecialchars($quotation['customer_email']); ?></p>

    <hr>

    <h4>Product Images</h4>
    <div class="row">
        <?php foreach ($items as $item): ?>
            <div class="col-3 text-center mb-3">
                <img src="assets/<?php echo $item['image']; ?>" class="img-fluid img-thumbnail" alt="<?php echo $item['name']; ?>">
                <p class="mt-1"><?php echo htmlspecialchars($item['name']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <hr>

    <h4>Product Details</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Price (₹)</th>
                <th>GST (%)</th>
                <th>GST Amt (₹)</th>
                <th>Quantity</th>
                <th>Subtotal (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grandTotal = 0;
            $gstTotal = 0;
            foreach ($items as $item):
                $price = $item['price'];
                $quantity = $item['quantity'];
                $gst_percentage = $item['gst_percentage'];
                $gst_amount = ($price * $gst_percentage) / 100;
                $subtotal = ($price + $gst_amount) * $quantity;
                $grandTotal += $subtotal;
                $gstTotal += $gst_amount * $quantity;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>₹<?php echo number_format($price, 2); ?></td>
                <td><?php echo $gst_percentage; ?>%</td>
                <td>₹<?php echo number_format($gst_amount, 2); ?></td>
                <td><?php echo $quantity; ?></td>
                <td>₹<?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="5" class="text-right">Total GST</th>
                <th>₹<?php echo number_format($gstTotal, 2); ?></th>
            </tr>
            <tr>
                <th colspan="5" class="text-right">Grand Total</th>
                <th>₹<?php echo number_format($grandTotal, 2); ?></th>
            </tr>
        </tbody>
    </table>

</body>
</html>
