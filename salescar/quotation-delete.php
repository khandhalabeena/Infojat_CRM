<?php
session_start();
include('assets/config/dbcon.php');

// Check if ID is set in the URL
if (isset($_GET['id'])) {
    $quotation_id = intval($_GET['id']);  // Convert to integer for safety

    // Delete all items related to this quotation first
    $delete_items_query = "DELETE FROM quotation_items WHERE quotation_id = $quotation_id";
    if (mysqli_query($conn, $delete_items_query)) {
        // Now delete the quotation record
        $delete_quotation_query = "DELETE FROM quotations WHERE id = $quotation_id";
        if (mysqli_query($conn, $delete_quotation_query)) {
            // Set success message
            $_SESSION['status'] = "Quotation deleted successfully!";
        } else {
            // If deletion of the quotation fails
            $_SESSION['status'] = "Error: Could not delete quotation.";
        }
    } else {
        // If deletion of quotation items fails
        $_SESSION['status'] = "Error: Could not delete quotation items.";
    }

    // Redirect back to the quotation list page
    header('Location: quotation-list.php');
    exit();
} else {
    // If no ID is provided in the URL
    $_SESSION['status'] = "Error: Quotation ID not provided.";
    header('Location: quotation-list.php');
    exit();
}
?>