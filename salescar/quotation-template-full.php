<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Calibri, Arial, sans-serif;
            font-size: 13px;
            color: #000;
            position: relative;
            margin: 0;
            padding: 0;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 100%;
            background-image: url('D:/xampp/htdocs/Infojat_CRM/salescar/images/airsunbanner1.jpg');


            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            filter: blur(3px);
            -webkit-filter: blur(3px);
            z-index: -1;
            opacity: 0.7;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 10px;
            background-color: rgba(255, 255, 255, 0.95);
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #dbe5f1;
            font-weight: bold;
            text-align: center;
        }

        .section-header {
            background: #305496;
            color: #fff;
            font-weight: bold;
            padding: 8px;
            text-transform: uppercase;
            font-size: 14px;
            text-align: center;
            margin-top: 12px;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .left {
            text-align: left;
        }
    </style>
</head>

<body>

    <!-- Company Header -->
    <table style="width:100%; margin-bottom:10px; border:none;">
        <tr>
            <td style="border:none; vertical-align:middle;">
   <?php
echo '<img src="http://localhost/infojat_crm/salescar/images/airsunlogo.png" alt="AIRSUN Logo" style="height:60px;">';
?>

    <span style="font-size:16px; font-weight:bold; vertical-align:middle;">AIRSUN WATER EXPERT LLP</span>
</td>

        </tr>
    </table>

    <!-- Title -->
    <table style="width:100%; margin-bottom:10px; border:none;">
        <tr>
            <td style="text-align:center; font-size:18px; font-weight:bold; text-transform:uppercase; border:none;">
                Quotation
            </td>
        </tr>
    </table>

    <!-- Quote Info -->
    <table>
        <tr>
            <td><b>Client Name: </b> {{customer_name}}</td>
            
            <td style="text-align:right;"><b>Quote Date :</b></td>
            <td style="text-align:right;">{{quotation_date}}</td>
        </tr>
        <tr>
            <td><b>Mobile no:</b> {{mobile}}</td>
            <td style="text-align:right;"><b>Quote No :</b></td>
            <td style="text-align:right;">{{quotation_number}}</td>
        </tr>
        <tr>
            <td><b>Email ID:</b> {{email}}</td>
            <td style="text-align:right;"><b>Reference:</b></td>
            <td style="text-align:right;">{{account_name}}</td>
        </tr>
        <tr>
            <td colspan="3"><b>Address :</b> {{address}}</td>
        </tr>
    </table>

    <!-- Quotation Details -->
    <div class="section-header">Quotation Details</div>
    <table>
        <thead>
            <tr>
                <th>SR.NO.</th>
                <th>MODEL</th>
                <th>PRODUCT DESCRIPTIONS</th>
                <th>IMAGE</th>
                <th>QTY</th>
                <th>RATE</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            {{product_rows}}
        </tbody>
    </table>

    <!-- Final Summary + Bank & GST Details -->
    <div class="section-header">Quotation Summary</div>
    <table>
        <tr>
            <td style="width:50%; padding:0;">
                <table style="width:100%; margin:0;">
                    <tr>
                        <th style="background: #305496; color: #fff; font-weight: bold; text-align: center; padding: 8px; text-transform: uppercase; font-size: 14px;">Remarks</th>
                    </tr>
                    <tr>
                        <td>{{remarks}}Please note that all prices are exclusive of applicable taxes. Delivery will be made within the specified time frame upon receipt of advance payment. </td>
                    </tr>
                    <tr>
                        <th style="background: #305496; color: #fff; font-weight: bold; text-align: center; padding: 8px; text-transform: uppercase; font-size: 14px;">Bank Details</th>
                    </tr>
                    <tr>
                        <td><b>GST NO :</b> ABQFA7570E1ZB</td>
                    </tr>
                    <tr>
                        <td><b>Beneficiary Name :</b> {{beneficiary_name}}</td>
                    </tr>
                    <tr>
                        <td><b>Bank :</b> {{bank_name}}</td>
                    </tr>
                    <tr>
                        <td><b>Branch :</b> {{branch}}</td>
                    </tr>
                    <tr>
                        <td><b>A/C NO :</b> {{account_number}}</td>
                    </tr>
                    <tr>
                        <td><b>IFSC CODE :</b> {{ifsc_code}}</td>
                    </tr>
                </table>
            </td>
            <td style="width:50%; padding:0;">
                <table style="width:100%; margin:0;">
                    <tr>
                        <td><b>SUB TOTAL</b></td>
                        <td style="text-align:right;">{{sub_total}}</td>
                    </tr>
                    <tr>
                        <td><b>FREIGHT</b></td>
                        <td style="text-align:right;">{{freight}}</td>
                    </tr>
                    <tr>
                        <td><b>LOADING</b></td>
                        <td style="text-align:right;">{{loading}}</td>
                    </tr>
                    <tr>
                        <td><b>E & C</b></td>
                        <td style="text-align:right;">{{ec}}</td>
                    </tr>
                    <tr>
                        <td><b>DISCOUNT</b></td>
                        <td style="text-align:right;">{{discount}}</td>
                    </tr>
                    <tr>
                        <td><b>TOTAL TAXABLE AMOUNT</b></td>
                        <td style="text-align:right;">{{total_taxable}}</td>
                    </tr>
                    <tr>
                        <td><b>GST AMOUNT</b></td>
                        <td style="text-align:right;">{{gst_amount}}</td>
                    </tr>
                    <tr>
                        <td><b>NET AMOUNT</b></td>
                        <td style="text-align:right;">{{net_amount}}</td>
                    </tr>
                    <tr>
                        <td><b>Amount (in words):</b></td>
                        <td style="text-align:right;">{{amount_words}}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Terms & Conditions -->
    <div class="section-header">Terms & Conditions</div>
    <table>
        <tr>
            <td><b>Payment Terms :</b> 100% advance with PO</td>
        </tr>
        <tr>
            <td><b>Delivery :</b> 1 to 6 week from the date of advance*</td>
        </tr>
        <tr>
            <td><b>Quotation Validity :</b> {{quotation_validity}}</td>
        </tr>
        <tr>
            <td>Plumbing + Electrical work by client scope</td>
        </tr>
    </table>

    <!-- Customer Contact -->
    <!-- <div class="section-header">CUSTOMER CONTACT DETAILS</div>
    <table>
        <tr>
            <th style="width:33%; text-align:left;">Consultant Name :</th>
            <th style="width:33%; text-align:left;">Email :</th>
            <th style="width:34%; text-align:left;">Contact Number :</th>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table> -->

</body>
</html>
