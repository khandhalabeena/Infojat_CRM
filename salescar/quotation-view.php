<?php
session_start();
include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');
include('assets/config/dbcon.php');

if (!isset($_GET['id'])) {
    echo "Quotation ID missing";
    exit;
}

$quotation_id = intval($_GET['id']);

$quote_res = mysqli_query($conn, "SELECT * FROM quotations WHERE id = $quotation_id");
if (mysqli_num_rows($quote_res) == 0) {
    echo "Quotation not found";
    exit;
}
$quotation = mysqli_fetch_assoc($quote_res);

$item_query = mysqli_query($conn, "
    SELECT qi.*, p.name, p.image, p.gst_percentage 
    FROM quotation_items qi
    JOIN product p ON p.id = qi.product_id
    WHERE qi.quotation_id = $quotation_id
");

if (!$item_query) {
    die('Query Failed: ' . mysqli_error($conn));
}

$items = [];
while ($item = mysqli_fetch_assoc($item_query)) {
    $items[] = $item;
}

function formatIndianCurrency($number) {
    return '₹' . number_format($number, 2);
}
?>

<style>
@media print {
    .no-print { display: none !important; }
}

.quotation-container {
    background: #ffffff;
    border: 2px solid #000000;
    padding: 20px;
    width: 100%;
    max-width: 1000px;
    margin: 0 auto 20px auto;
    font-family: Arial, sans-serif;
    color: #000000;
}

.quotation-container h2, .quotation-container p {
    margin: 0;
    padding: 10px 0;
}

.quotation-table, .customer-details-table, .terms-table {
    border-collapse: collapse;
    width: 100%;
    margin-bottom: 10px;
    border: 2px solid #000000;
}

.quotation-table th, .quotation-table td,
.customer-details-table td,
.terms-table th, .terms-table td {
    border: 1px solid #000000;
    padding: 5px;
    text-align: center;
    font-size: 12px;
}

.quotation-table th, .terms-table th {
    background-color: #f2f2f2;
    font-weight: bold;
}

.section-title {
    font-weight: bold;
    margin-top: 20px;
    border-bottom: 2px solid #000000;
    padding-bottom: 5px;
    font-size: 16px;
}

.terms-table th {
    width: 20%;
    background-color: #f2f2f2;
    font-weight: bold;
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF() {
    const element = document.getElementById('quotation-area');
    const opt = {
        margin: 0,
        filename: 'Quotation_<?php echo $quotation['quotation_number']; ?>.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, scrollY: 0 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
    };
    html2pdf().set(opt).from(element).save();
}
</script>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Quotation</h1>
                </div>
                <div class="col-sm-6">
                    <a href="quotation-list.php" class="btn btn-primary float-right no-print">Back</a>
                    <a href="#" onclick="downloadPDF()" class="btn btn-success float-right no-print mr-2">Download PDF</a>
                </div>
            </div>
        </div>
    </div>

    <div id="quotation-area">
        <div class="quotation-container">
            <h2 style="text-align:center; font-size: 24px;">QUOTATION</h2>
            <p style="text-align:center; font-size: 18px;">JAQUAR & CO., PVT. LTD.</p>
        </div>

        <div class="quotation-container">
            <table class="customer-details-table" width="100%">
                <tr>
                    <td><strong>Quote Number:</strong> <?php echo htmlspecialchars($quotation['quotation_number'] ?? 'CPQ-776985'); ?></td>
                    <td><strong>Quote Date:</strong> <?php echo date('d-m-Y', strtotime($quotation['quotation_date'] ?? '2024-12-02')); ?></td>
                </tr>
                <tr>
                    <td colspan="2"><strong>CUSTOMER DETAILS</strong></td>
                </tr>
                <tr>
                    <td><strong>Customer Code:</strong> <?php echo htmlspecialchars($quotation['customer_code'] ?? '853993'); ?></td>
                    <td><strong>Customer Name:</strong> <?php echo htmlspecialchars($quotation['customer_name'] ?? 'Milanbhai Thakkar'); ?></td>
                </tr>
                <tr>
                    <td><strong>Account Code:</strong> <?php echo htmlspecialchars($quotation['account_code'] ?? 'G13128'); ?></td>
                    <td><strong>Account Name:</strong> <?php echo htmlspecialchars($quotation['account_name'] ?? 'END CUSTOMER AH-MEDABAD'); ?></td>
                </tr>
                <tr>
                    <td><strong>Address:</strong> <?php echo htmlspecialchars($quotation['address'] ?? ''); ?></td>
                    <td><strong>Contact Person:</strong> <?php echo htmlspecialchars($quotation['contact_person'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td><strong>City:</strong> <?php echo htmlspecialchars($quotation['city'] ?? 'AHMEDABAD'); ?></td>
                    <td><strong>Mobile:</strong> <?php echo htmlspecialchars($quotation['mobile'] ?? '9099060158'); ?></td>
                </tr>
                <tr>
                    <td><strong>State:</strong> <?php echo htmlspecialchars($quotation['state'] ?? 'GUJARAT'); ?></td>
                    <td><strong>Email:</strong> <?php echo htmlspecialchars($quotation['email'] ?? 'shrihardisplay2011@gmail.com'); ?></td>
                </tr>
            </table>
        </div>

        <div class="quotation-container">
            <div class="section-title">Quotation Details</div>
            <table class="quotation-table">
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
                    $count = 6; // Start from 6 as per PDF
                    $totalQty = $totalMRP = $totalTaxable = $totalGST = $netAmt = 0;
                    foreach ($items as $item):
                        $mrp = 0; // Placeholder since MRP is not in query
                        $gstAmt = ($item['price'] * $item['gst_percentage'] / 100);
                        $total = ($item['price'] + $gstAmt) * $item['quantity'];
                        $totalQty += $item['quantity'];
                        $totalMRP += $mrp;
                        $totalTaxable += $item['price'] * $item['quantity'];
                        $totalGST += $gstAmt * $item['quantity'];
                        $netAmt += $total;
                    ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo htmlspecialchars($item['category'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($item['product_id']); ?></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><img src="assets/<?php echo $item['image'] ?? ''; ?>" width="50"></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo formatIndianCurrency($mrp); ?></td>
                        <td><?php echo formatIndianCurrency($item['price']); ?></td>
                        <td><?php echo formatIndianCurrency($item['price'] * $item['quantity']); ?></td>
                        <td><?php echo $item['gst_percentage']; ?>%</td>
                        <td><?php echo formatIndianCurrency($gstAmt * $item['quantity']); ?></td>
                        <td><?php echo formatIndianCurrency($total); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="5"><strong>Total</strong></td>
                        <td><?php echo $totalQty; ?></td>
                        <td><?php echo formatIndianCurrency($totalMRP); ?></td>
                        <td>-</td>
                        <td><?php echo formatIndianCurrency($totalTaxable); ?></td>
                        <td>-</td>
                        <td><?php echo formatIndianCurrency($totalGST); ?></td>
                        <td><?php echo formatIndianCurrency($netAmt); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="quotation-container">
            <div class="section-title">Mandatory Terms & Conditions for Quotation</div>
            <table class="terms-table">
                <tr>
                    <th>1. Quotation Validity</th>
                    <td>- The quotation will be valid TILL 15 DAYS</td>
                </tr>
                <tr>
                    <th>2. Purchase Order (PO) Issuance</th>
                    <td>
                        - The Purchase Order (PO) must be issued within Quotation validity period to the Dealer authorised by the Company.<br>
                        - Copy of the PO must be sent to the Company as well without fail within same timeline as mentioned above.<br>
                        - PO Email or correspondence must be sent from your Authorised Person's email ID Only.
                    </td>
                </tr>
                <tr>
                    <th>3. Price Validity</th>
                    <td>- The Agreed Rate will be validity for maximum period of 30 Days from date of issuance of Purchase Order.</td>
                </tr>
                <tr>
                    <th>4. Delivery Schedule</th>
                    <td>- Delivery schedule must be given within price validity period as mentioned above.<br>- It means order must be scheduled for delivery within 30 Days from date of the Purchase order.</td>
                </tr>
                <tr>
                    <th>5. Change of Delivery Schedule</th>
                    <td>- Delivery can be rescheduled at 15 days prior notice, in writing, before original schedule date.<br>- The revised schedule date, if any, must fall within price validity period.</td>
                </tr>
                <tr>
                    <th>6. Terms of Supply of Goods</th>
                    <td>- Goods will be supplied by the Dealer (ADM/IRDSD/RI/ASD) Authorised by the Company.</td>
                </tr>
                <tr>
                    <th>7. Terms of payment</th>
                    <td>- 100% advance payment is must with Purchase Order (PO).<br>- Payment must be made to the concerned Dealer within stipulated timeline to ensure uninterrupted supply.</td>
                </tr>
                <tr>
                    <th>8. Communication</th>
                    <td>- All Communication/Correspondence must be made in writing. Verbal commitments are not admissible.</td>
                </tr>
                <tr>
                    <th>9. Warranty</th>
                    <td>- All products are covered under standard warranty policy of the company applicable for the product.<br>- Warranty certificate can be obtained from our website www.jacuar.com after registration.</td>
                </tr>
                <tr>
                    <th>10. Additional Terms Applicable for Shower Enclosure only</th>
                    <td>
                        - Delivery period for Shower Enclosure:<br>
                        1. Minimum 20 Days from the receipt of PO if quantity >=75 Units;<br>
                        2. Minimum 25 Days from the receipt of PO if quantity <75 Units.<br>
                        3. No modification / Cancellation possible after PO is given.<br>
                        - Company's authorized service provider will install the product.<br>
                        - Installation charges: If any, to be paid to the Authorised Service Provider.<br>
                        - Service personnel takes necessary care while installing a product, notwithstanding, company or service personnel will not be held responsible for any tile/stone breakage during installation.<br>
                        - The technician should be informed about any concealed /hidden piping/item behind the wall and surrounding or installation site at the time of final measurement to prevent any damage to pipe etc.<br>
                        - Dedicated Storage space with lock and key to be provided at site to avoid any theft / damage, if required.<br>
                        - Lift Service is to be provided or made available for use to carry product to installation site.<br>
                        - Suitable electrical connection is to be provided for efficient working of power tools required for installation
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>