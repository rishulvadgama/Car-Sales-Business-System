<?php

/*
File: edit.php
Description: This file handles the editing of an existing order in the system. It validates the submitted order details, including the order date, customer, car, and final sale price. The page also manages the status updates for the previous car associated with the order and the newly selected car. After processing, success or error messages are set in the session for display on the user interface, and the user is redirected to the orders page.
*/

// Start the PHP session
session_start();

// Check if the form to edit an order has been submitted
if (isset($_POST["edit_order_button"], $_POST["order_date"], $_POST["customer"], $_POST["car"], $_POST["price"], $_POST["previous_car"], $_POST["previous_car_label"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $orderId = $_POST["edit_order_button"];
        $orderDate = $_POST["order_date"];
        $customerId = $_POST["customer"];
        $carId = $_POST["car"];
        $finalSalePrice = $_POST["price"];
        $previousCarId = $_POST["previous_car"];
        $previousCarLabel = $_POST["previous_car_label"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../lib/validation.php";

        // Check if the order if is a valid identifier key
        if (!is_identifier_key($orderId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }
    
        // Check if the order date is a valid date and not in the future
        if (!is_date($orderDate)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the order date must be before " . date("Y-m-d") . ". Please ensure the date is valid and try again.");
        }

        // Check if the customer id is a valid identifier key
        if (!is_identifier_key($customerId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the car id is a valid identifier key
        if (!is_identifier_key($carId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Check if the order sale price is a numeric value
        if (!is_numeric($finalSalePrice)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the sale price must be a number value. Please enter a valid number for the sale price and try again.");
        }

        // Check if the previous car id is a valid identifier key
        if (!is_identifier_key($previousCarId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check if the orders.php file exists and is readable
        if (!file_exists("../../lib/database/orders.php") || !is_readable("../../lib/database/orders.php")) {
            // If failed throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the orders.php file
        include "../../lib/database/orders.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../lib/database/cars.php") || !is_readable("../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../lib/database/cars.php";

        // Start the database transaction
        // PDO::beginTransaction function reference: Php.net. (2024). PHP: PDO::beginTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.begintransaction.php [Accessed 16 May 2024].
        $database->beginTransaction();

        // Update the order on the database
        $orderEditted = edit_order($database, $orderId, $orderDate, $customerId, $carId);

        // Check if the order has been updated successfully
        if (!$orderEditted) {
            // If failed throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }

        // Update the previous cars status and final sale price on the database
        $previousCarEditted = edit_car_status($database, $previousCarId, 2, 0);

        // Check if the previous car has been updated successfully
        if (!$previousCarEditted) {
            // If failed throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }

        // Update the new car status and final sale price on the database
        $carEditted = edit_car_status($database, $carId, 3, $finalSalePrice);

        // Check if the new car has been updated successfully
        if (!$carEditted) {
            // If failed throw exception
            throw new Exception("Failed to update order. Please try again or contact your system administrator if this issue persists.");
        }

        // Commit the changes to the database
        // PDO::commit function reference: Php.net. (2024). PHP: PDO::commit - Manual. [online] Available at: https://www.php.net/manual/en/pdo.commit.php [Accessed 16 May 2024].
        $database->commit();
        
        // Set success notification
        $_SESSION["show_success_notification"] = "Order has been updated successfully!"; 
    } catch (Exception $error) {

        // Check to see if the system is connected to a database and if it is currently in a transaction
        // PDO::inTransaction function reference: Php.net. (2024). PHP: PDO::inTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.intransaction.php [Accessed 16 May 2024].
        if (isset($database) && $database->inTransaction()) {
            // If it is then rollback any recent changes
            // PDO::rollback function reference: Php.net. (2024). PHP: PDO::rollBack - Manual. [online] Available at: https://www.php.net/manual/en/pdo.rollback.php [Accessed 16 May 2024].
            $database->rollBack();
        }
        
        // Store error message in session
        $_SESSION["edit_order_error"] = $error->getMessage();

        $_SESSION["order_id"] = $orderId;
        $_SESSION["order_date"] = $orderDate;
        $_SESSION["order_customer"] = $customerId;
        $_SESSION["order_car"] = $carId;
        $_SESSION["order_sale_price"] = $finalSalePrice;
        $_SESSION["order_previous_car"] = $previousCarId;
        $_SESSION["order_previous_car_label"] = $previousCarLabel;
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
