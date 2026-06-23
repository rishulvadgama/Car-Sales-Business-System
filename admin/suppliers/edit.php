<?php

/*
File: edit.php
Description: This file handles the editing of supplier information in the system. It validates the supplier details submitted via POST request, updates the supplier record in the database, and sets success or error messages in the session for display on the user interface. After processing, the user is redirected to the supplier page.
*/

// Start the PHP session
session_start();

// Check if the form to edit a supplier has been submitted
if (isset($_POST["edit_supplier_button"], $_POST["name"], $_POST["phone_number"], $_POST["email_address"], $_POST["postal_address"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        // Ucwords function reference: Php.net. (2024). PHP: ucwords - Manual. [online] Available at: https://www.php.net/manual/en/function.ucwords.php [Accessed 16 May 2024].
        $supplierId = $_POST["edit_supplier_button"];
        $name = ucwords($_POST["name"]);
        $phoneNumber = $_POST["phone_number"];
        $emailAddress = $_POST["email_address"];
        $postalAddress = ucwords($_POST["postal_address"]);

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to edit supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../lib/validation.php";

        // Check if the supplier id is a valid identifier key
        if (!is_identifier_key($supplierId)) {
            // If failed validation throw exception
            throw new Exception("Failed to edit supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the supplier name does not exceed 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($name) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, supplier name cannot exceed 255 characters. Please shorten your first name and try again.");
        }

        // Check if the supplier name is a valid name and does not contain only white spaces
        if (!is_name($name) || only_whitespaces($name)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid supplier name. Names must contain only alpabetical characters and spaces.");
        }

        // Check if the phone number is a valid UK phone number
        if (!is_phone_number($phoneNumber) && $phoneNumber) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid UK phone number. Phone numbers must start with '01', '02' or '07' and must be 11 digits long.");
        }

        // Check if the email address is a valid email address
        if (!is_email_address($emailAddress) && $emailAddress) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid email address. Email addresses should be in the format 'example@example.com' and must not exceed 255 characters.");
        }

        // Check if the postal address is a valid postal address
        if (!is_postal_address($postalAddress) && $postalAddress) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid postal address. Postal addresses should only contain letters, numbers, and spaces and must not exceed 255 characters.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to edit supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check if the suppliers.php file exists and is readable
        if (!file_exists("../../lib/database/suppliers.php") || !is_readable("../../lib/database/suppliers.php")) {
            // If failed throw exception
            throw new Exception("Failed to edit supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the suppliers.php file
        include "../../lib/database/suppliers.php";

        // Edit the supplier information on the database
        $supplierEditted = edit_supplier($database, $supplierId, $name, $phoneNumber, $emailAddress, $postalAddress);

        // Check if the supplier has been updated successfully
        if (!$supplierEditted) {
            // If failed throw exception
            throw new Exception("Failed to edit supplier. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Supplier has been updated successfully!"; 
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_supplier_error"] = $error->getMessage();
        $_SESSION["supplier_id"] = $supplierId;
        $_SESSION["supplier_name"] = $name;
        $_SESSION["supplier_phone_number"] = $phoneNumber;
        $_SESSION["supplier_email_address"] = $emailAddress;
        $_SESSION["supplier_postal_address"] = $postalAddress;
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

