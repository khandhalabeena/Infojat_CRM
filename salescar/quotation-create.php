<?php
ob_start();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');
include('assets/config/dbcon.php');
// Then your code
if (!isset($_SESSION['selected_products']) || empty($_SESSION['selected_products'])) {
    $_SESSION['status'] = "Invalid access to quotation create!";
    header("Location: product.php");
    exit();
}

$selectedProducts = $_SESSION['selected_products'];
?>






<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create Quotation</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Create Quotation</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="container">
        <div class="card">
            <div class="card-header">
                <h2>Create Quotation</h2>
            </div>
            <div class="card-body">
                <form action="quotation-save.php" method="POST">
                    <h4 class="mb-3">Customer Details</h4>
                    <div class="row">
                        <div class="col-md-4">
                            <label>Customer Code:</label>
                            <input type="text" name="customer_code" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Customer Name:</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Account Code:</label>
                            <input type="text" name="account_code" class="form-control" required>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Account Name:</label>
                            <input type="text" name="account_name" class="form-control" required>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Address:</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label>City:</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label>State:</label>
                            <input type="text" name="state" class="form-control" required>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Mobile:</label>
                            <input type="text" name="mobile" class="form-control" required>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Email:</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>

                    <h4 class="mt-4">Bank Details</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Beneficiary Name:</label>
                            <input type="text" name="beneficiary_name" class="form-control" placeholder="Enter Beneficiary Name" required>
                        </div>
                        <div class="col-md-6">
                            <label>Bank Name:</label>
                            <input type="text" name="bank_name" class="form-control" placeholder="Enter Bank Name" required>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>A/C NO:</label>
                            <input type="text" name="account_number" class="form-control" placeholder="Enter Account Number" required>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>IFSC CODE:</label>
                            <input type="text" name="ifsc_code" class="form-control" placeholder="Enter IFSC Code" required>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>Branch:</label>
                            <input type="text" name="branch" class="form-control" placeholder="Enter Branch Name" required>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>Client GST No:</label>
                            <input type="text" name="client_gst_no" class="form-control" placeholder="Enter Client GST Number" required>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>Payment Terms:</label>
                            <input type="text" name="payment_terms" class="form-control" placeholder="Enter Payment Terms" required>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>Delivery:</label>
                            <input type="text" name="delivery" class="form-control" placeholder="Enter Delivery Terms" required>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>Quotation Validity:</label>
                            <input type="text" name="quotation_validity" class="form-control" placeholder="Enter Quotation Validity" required>
                        </div>
                    </div>

                    <h4 class="mt-4">Selected Products</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Group Name / Area Name</th>
                                    <th>Cat No.</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Qty</th>
                                    <th>MRP</th>
                                    <th>Rate/Unit</th>
                                    <th>Taxable Amount</th>
                                    <th>GST%</th>
                                    <th>GST Amt.</th>
                                    <th>Total Amt.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $serial = 1;
                                $total_subtotal = 0;
                                $total_gst_amount = 0;
                                $total_net_amount = 0;
                                
                                foreach ($selectedProducts as $product_id) {
                                    $query = mysqli_query($conn, "SELECT * FROM product WHERE id = '$product_id'");
                                    $product = mysqli_fetch_assoc($query);

                                    $qty = 1;
                                    $gst_percentage = $product['gst_percentage'];
                                    $rate = $product['price'];
                                    $taxable = $rate * $qty;
                                    $gst_amount = ($taxable * $gst_percentage) / 100;
                                    $total_amount = $taxable + $gst_amount;
                                    
                                    $total_subtotal += $taxable;
                                    $total_gst_amount += $gst_amount;
                                    $total_net_amount += $total_amount;
                                ?>
                                <tr>
                                    <td><?= $serial++ ?></td>
                                    <td><?= $product['category'] ?></td>
                                    <td><?= $product['product_code'] ?></td>
                                    <td><?= $product['description'] ?></td>
                                    <td><img src="assets/<?= $product['image'] ?>" width="60"></td>
                                    <td><input type="number" name="quantity_<?= $product['id'] ?>" value="1" min="1" class="form-control" required></td>
                                    <td><?= number_format($product['mrp'] ?? $rate, 2) ?></td>
                                    <td><?= number_format($rate, 2) ?></td>
                                    <td><?= number_format($taxable, 2) ?></td>
                                    <td><?= $gst_percentage ?>%</td>
                                    <td><?= number_format($gst_amount, 2) ?></td>
                                    <td><?= number_format($total_amount, 2) ?></td>
                                </tr>
                                <input type="hidden" name="product_ids[]" value="<?= $product['id'] ?>">
                                <input type="hidden" name="price_<?= $product['id'] ?>" value="<?= $rate ?>">
                                <input type="hidden" name="gst_percentage_<?= $product['id'] ?>" value="<?= $gst_percentage ?>">
                                <input type="hidden" name="gst_amount_<?= $product['id'] ?>" value="<?= $gst_amount ?>">
                                <input type="hidden" name="mrp_<?= $product['id'] ?>" value="<?= $product['mrp'] ?? $rate ?>">
                                <input type="hidden" name="product_name_<?= $product['id'] ?>" value="<?= $product['product_name'] ?? '' ?>">

                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <h4 class="mt-4">Financial Summary</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <label>SUB TOTAL:</label>
                            <input type="text" name="sub_total" class="form-control" value="<?= number_format($total_subtotal, 2) ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label>FREIGHT:</label>
                            <input type="number" name="freight" class="form-control" value="0" min="0" step="0.01">
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>LOADING:</label>
                            <input type="number" name="loading" class="form-control" value="0" min="0" step="0.01">
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>E & C:</label>
                            <input type="number" name="ec" class="form-control" value="0" min="0" step="0.01">
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>GST AMOUNT:</label>
                            <input type="text" name="gst_amount" class="form-control" value="<?= number_format($total_gst_amount, 2) ?>" readonly>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label>NET AMOUNT:</label>
                            <input type="text" name="net_amount" class="form-control" value="<?= number_format($total_net_amount, 2) ?>" readonly>
                        </div>
                        <div class="col-md-12 mt-2">
                            <label>Amount (in words):</label>
                            <input type="text" name="amount_words" class="form-control" placeholder="Amount will be calculated automatically" readonly>
                        </div>
                    </div>

                    <button type="submit" name="save_quotation" class="btn btn-primary">Save Quotation</button>
                    <a href="product.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </section>

</div>

<script>
// Function to calculate totals dynamically
function calculateTotals() {
    let subTotal = 0;
    let gstAmount = 0;
    let netAmount = 0;
    
    // Calculate from product table
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const quantity = parseFloat(row.querySelector('input[type="number"]')?.value || 0);
        const rate = parseFloat(row.querySelector('td:nth-child(8)')?.textContent?.replace(/,/g, '') || 0);
        const gstPercent = parseFloat(row.querySelector('td:nth-child(10)')?.textContent?.replace('%', '') || 0);
        
        if (quantity > 0 && rate > 0) {
            const taxable = quantity * rate;
            const gst = (taxable * gstPercent) / 100;
            const total = taxable + gst;
            
            subTotal += taxable;
            gstAmount += gst;
            netAmount += total;
        }
    });
    
    // Add additional charges
    const freight = parseFloat(document.querySelector('input[name="freight"]')?.value || 0);
    const loading = parseFloat(document.querySelector('input[name="loading"]')?.value || 0);
    const ec = parseFloat(document.querySelector('input[name="ec"]')?.value || 0);
    
    netAmount += freight + loading + ec;
    
    // Update form fields
    document.querySelector('input[name="sub_total"]').value = subTotal.toFixed(2);
    document.querySelector('input[name="gst_amount"]').value = gstAmount.toFixed(2);
    document.querySelector('input[name="net_amount"]').value = netAmount.toFixed(2);
    
    // Update amount in words
    document.querySelector('input[name="amount_words"]').value = convertNumberToWords(Math.round(netAmount)) + ' Only';
}

// Function to convert number to words (simplified version)
function convertNumberToWords(num) {
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    const teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    
    if (num === 0) return 'Zero';
    if (num < 10) return ones[num];
    if (num < 20) return teens[num - 10];
    if (num < 100) return tens[Math.floor(num / 10)] + (num % 10 ? ' ' + ones[num % 10] : '');
    if (num < 1000) return ones[Math.floor(num / 100)] + ' Hundred' + (num % 100 ? ' ' + convertNumberToWords(num % 100) : '');
    if (num < 100000) return convertNumberToWords(Math.floor(num / 1000)) + ' Thousand' + (num % 1000 ? ' ' + convertNumberToWords(num % 1000) : '');
    if (num < 10000000) return convertNumberToWords(Math.floor(num / 100000)) + ' Lakh' + (num % 100000 ? ' ' + convertNumberToWords(num % 100000) : '');
    return convertNumberToWords(Math.floor(num / 10000000)) + ' Crore' + (num % 10000000 ? ' ' + convertNumberToWords(num % 10000000) : '');
}

// Add event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Calculate totals on page load
    calculateTotals();
    
    // Add event listeners for quantity changes
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', calculateTotals);
    });
    
    // Add event listeners for additional charges
    ['freight', 'loading', 'ec'].forEach(field => {
        const input = document.querySelector(`input[name="${field}"]`);
        if (input) {
            input.addEventListener('input', calculateTotals);
        }
    });
});
</script>

<?php include('includes/footer.php'); ?>
<?php include('includes/script.php'); ?>
