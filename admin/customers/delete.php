<?php

/*
File: delete.php
Description: This file handles the deletion of a customer from the system. It validates the customer ID submitted via POST request and checks if the customer has any existing orders. If no orders exist, the customer is deleted from the database. Error messages are stored in the session for display on the user interface. After processing, the user is redirected to the customers page.
*/

// Start the PHP session
session_start();

// Check if the form to delete a customer has been submitted
if (isset($_POST["delete_customer_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve the customer ID from the POST request
        $customerId = $_POST["delete_customer_button"];

        // Check to see if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../lib/validation.php";

        // Check if the customer id is a valid identifier key
        if (!is_identifier_key($customerId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Check to see if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check to see if the customers.php file exists and is readable
        if (!file_exists("../../lib/database/customers.php") || !is_readable("../../lib/database/customers.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the customers.php file
        include "../../lib/database/customers.php";

        // Check to see if the orders.php file exists and is readable
        if (!file_exists("../../lib/database/orders.php") || !is_readable("../../lib/database/orders.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the orders.php file
        include "../../lib/database/orders.php";

        // Fetch all of the orders associated with the customer id
        $orders = fetch_customer_orders($database, $customerId);

        // Check if the customer has orders in the system. Customers cannot be deleted from the system if they have orders
        // Count function reference: Php.net. (2024). PHP: count - Manual. [online] Available at: https://www.php.net/manual/en/function.count.php [Accessed 16 May 2024].
        if (count($orders) > 0) {
            // If they have orders throw exception
            throw new Exception("Unable to delete customer. This customer has existing orders in the system. Please delete the orders associated with this customer before attempting to delete the customer.");
        }

        // If the customer does not have any orders in the system
        // Delete the customer from the database
        $customerDeleted = delete_customer($database, $customerId);

        // Check if the customer has been deleted successfully
        if (!$customerDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete customer. This might be due to the customer being linked to a customer user account, please confirm they do not have a user account and try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Customer has been deleted successfully!"; 
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["delete_customer_error"] = $error->getMessage();
        $_SESSION["customer_id"] = $customerId;
    }
} 

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Dashboard");
}

// Redirect the user to the customers page
header("Location: index.php");

// Exit the script
exit;

?>