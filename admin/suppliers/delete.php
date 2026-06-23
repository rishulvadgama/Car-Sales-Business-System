<?php

/*
File: delete.php
Description: This file handles the deletion of a supplier from the system. It validates the supplier ID submitted via POST request and checks if the supplier has any existing expenses. If no expenses exist, the supplier is deleted from the database. Error messages are stored in the session for display on the user interface. After processing, the user is redirected to the supplier page.
*/

// Start the PHP session
session_start();

// Check if the form to delete a supplier has been submitted
if (isset($_POST["delete_supplier_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $supplierId = $_POST["delete_supplier_button"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../lib/validation.php";

        // Check if the supplier id is a valid identifier key
        if (!is_identifier_key($supplierId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check if the suppliers.php file exists and is readable
        if (!file_exists("../../lib/database/suppliers.php") || !is_readable("../../lib/database/suppliers.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the suppliers.php file
        include "../../lib/database/suppliers.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../lib/database/cars.php") || !is_readable("../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../lib/database/cars.php";

        // Fetch all expenses associated with the supplier from the database
        $expenses = fetch_supplier_expenses($database, $supplierId);

        // Check if the supplier has expenses
        if (count($expenses) > 0) {
            // If the supplier has expenses in the database, throw exception, because it cannot be deleted if they are linked to any expenses
            throw new Exception("Unable to delete supplier. This supplier has existing expenses in the system. Please delete the expenses associated with this supplier before attempting to delete the supplier.");
        }

        // Delete the supplier from the database
        $supplierDeleted = delete_supplier($database, $supplierId);

        // Check if the supplier has been deleted successfully
        if (!$supplierDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Supplier has been deleted successfully!"; 
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["delete_supplier_error"] = $error->getMessage();
        $_SESSION["supplier_id"] = $supplierId;
    }
} 

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Suppliers");
}

// Redirect the user to the suppliers page
header("Location: index.php");

// Exit the script
exit;

?>

