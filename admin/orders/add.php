<?php

/*
File: add.php
Description: This file handles the addition of an order to the system. It validates the order details submitted via POST request, creates the order in the database, updates the status of the car, and sets success or error messages in the session for display on the user interface. After processing, the user is redirected to the orders page.
*/

// Start the PHP session
session_start();

// Check if the form to add an order has been submitted
if (isset($_POST["add_order_button"], $_POST["order_date"], $_POST["customer"], $_POST["car"], $_POST["price"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $orderDate = $_POST["order_date"];
        $customerId = $_POST["customer"];
        $carId = $_POST["car"];
        $finalSalePrice = $_POST["price"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../lib/validation.php";

        // Check if the order date is a valid date and not in the future
        if (!is_date($orderDate)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the order date must be before " . date("Y-m-d") . ". Please ensure the date is valid and try again.");
        }

        // Check if the customer id is a valid identifier key
        if (!is_identifier_key($customerId)) {
            // If failed validation throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the car id is a valid identifier key
        if (!is_identifier_key($carId)) {
            // If failed validation throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Check if the final sale price is a numeric value
        if (!is_numeric($finalSalePrice)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the sale price must be a number value. Please enter a valid number for the sale price and try again.");
        }
        
        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check if the orders.php file exists and is readable
        if (!file_exists("../../lib/database/orders.php") || !is_readable("../../lib/database/orders.php")) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the orders.php file
        include "../../lib/database/orders.php";
        
        // Check if the cars.php file exists and is readable
        if (!file_exists("../../lib/database/cars.php") || !is_readable("../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../lib/database/cars.php";
        
        // Start the database transaction
        // PDO::beginTransaction function reference: Php.net. (2024). PHP: PDO::beginTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.begintransaction.php [Accessed 16 May 2024].
        $database->beginTransaction();

        // Add the order to the database
        $orderAdded = add_order($database, $orderDate, $customerId, $carId);

        // Check if the order has been added successfully
        if (!$orderAdded) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Update the cars final sale price and status in the database
        $carEditted = edit_car_status($database, $carId, 3, $finalSalePrice);

        // Check if the car has been updated successfully
        if (!$carEditted) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Commit the changes to the database
        // PDO::commit function reference: Php.net. (2024). PHP: PDO::commit - Manual. [online] Available at: https://www.php.net/manual/en/pdo.commit.php [Accessed 16 May 2024].
        $database->commit();
        
        // Set success notification
        $_SESSION["show_success_notification"] = "Order has been created successfully!"; 
    } catch (Exception $error) {
        // Check to see if the system is connected to a database and if it is currently in a transaction
        // PDO::inTransaction function reference: Php.net. (2024). PHP: PDO::inTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.intransaction.php [Accessed 16 May 2024].
        if (isset($database) && $database->inTransaction()) {
            // If it is then rollback any recent changes
            // PDO::rollback function reference: Php.net. (2024). PHP: PDO::rollBack - Manual. [online] Available at: https://www.php.net/manual/en/pdo.rollback.php [Accessed 16 May 2024].
            $database->rollBack();
        }
        
        // Store error message in session
        $_SESSION["add_order_error"] = $error->getMessage();
        $_SESSION["order_date"] = $orderDate;
        $_SESSION["order_customer"] = $customerId;
        $_SESSION["order_car"] = $carId;
        $_SESSION["order_sale_price"] = $finalSalePrice;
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