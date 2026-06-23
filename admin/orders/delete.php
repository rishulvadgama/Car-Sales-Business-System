<?php

/*
File: delete.php
Description: This file is responsible for handling the deletion of an order from the system. It validates the order and car identifiers submitted via POST request, deletes the order from the database, changes the status of the associated car, and sets success or error messages in the session for display on the user interface. After processing, the user is redirected to the orders page.
*/

// Start the PHP session
session_start();

// Check if the form to delete an order has been submitted
if (isset($_POST["delete_order_button"], $_POST["car"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $orderId = $_POST["delete_order_button"];
        $carId = $_POST["car"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../lib/validation.php";
        
        // Check if the order id is a valid identifier key
        if (!is_identifier_key($orderId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete order. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the order id is a valid identifier key
        if (!is_identifier_key($carId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete order. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check if the orders.php file exists and is readable
        if (!file_exists("../../lib/database/orders.php") || !is_readable("../../lib/database/orders.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the orders.php file
        include "../../lib/database/orders.php";

        /// Check if the cars.php file exists and is readable
        if (!file_exists("../../lib/database/cars.php") || !is_readable("../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../lib/database/cars.php";

        // Start the database transaction
        // PDO::beginTransaction function reference: Php.net. (2024). PHP: PDO::beginTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.begintransaction.php [Accessed 16 May 2024].
        $database->beginTransaction();
        
        // Delete the order from the database
        $orderDeleted = delete_order($database, $orderId);

        // Check if the order has been deleted successfully
        if (!$orderDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete order. Please try again or contact your system administrator if this issue persists.");
        }
        // Update the cars status and final sale price in the database
        $carEditted = edit_car_status($database, $carId, 2, 0);

        // Check if the car has been updated successfully
        if (!$carEditted) {
            // If failed throw exception
            throw new Exception("Failed to delete order. Please try again or contact your system administrator if this issue persists.");
        }

        // Commit the changes to the database
        // PDO::commit function reference: Php.net. (2024). PHP: PDO::commit - Manual. [online] Available at: https://www.php.net/manual/en/pdo.commit.php [Accessed 16 May 2024].
        $database->commit();

        // Set the success notification
        $_SESSION["show_success_notification"] = "Order has been deleted successfully!"; 
    } catch (Exception $error) {
        // Check to see if the system is connected to a database and if it is currently in a transaction
        // PDO::inTransaction function reference: Php.net. (2024). PHP: PDO::inTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.intransaction.php [Accessed 16 May 2024].
        if (isset($database) && $database->inTransaction()) {
            // PDO::rollback function reference: Php.net. (2024). PHP: PDO::rollBack - Manual. [online] Available at: https://www.php.net/manual/en/pdo.rollback.php [Accessed 16 May 2024].
            // If it is then rollback any recent changes
            $database->rollBack();
        }
        
        // Store error message in session
        $_SESSION["delete_order_error"] = $error->getMessage();
        $_SESSION["order_id"] = $orderId;
        $_SESSION["order_car"] = $carId;
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Orders");
}

// Redirect the user to the orders page
header("Location: index.php");

// Exit the script
exit;

?>
