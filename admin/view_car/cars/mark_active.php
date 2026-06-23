<?php

/*
File: mark_active.php
Description: This file handles the editing of cars status to active in the system. It validates the car details submitted via POST request, updates the car record in the database, and sets success or error messages in the session for display on the user interface. After processing, the user is redirected to the view car page.
*/

// Start the PHP session
session_start();

// Check if the form to mark a car as active has been submitted
if (isset($_POST["mark_car_active_button"], $_POST["target_sale_price"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $carId = $_POST["mark_car_active_button"];
        $targetSalePrice = $_POST["target_sale_price"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to mark car as active. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";

        // Check if the car id is a valid identifier key
        if (!is_identifier_key($carId)) {
            // If failed validation throw exception
            throw new Exception("Failed to mark car as active. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the target sale price of the car is a numeric value
        if (!is_numeric($targetSalePrice)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the target sale price must be a number value. Please enter a valid number for the target sale price and try again.");
        }

        // Check if the target sale price is greater than 0
        if ($targetSalePrice <= 0) {
            // If failed validation throw exception
            throw new Exception("Sorry, a car can only be marked as active if the target sale price has been set. Please set a target sale price for this car and try again.");
        }   
    
        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to mark car as active. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../lib/database/cars.php") || !is_readable("../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to mark car as active. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../lib/database/cars.php";

        // Edit the cars status to active in the database
        $carStatusEditted = edit_car_status($database, $carId, 2);

        // Check if the car has been updated successfully
        if (!$carStatusEditted) {
            // If failed throw exception
            throw new Exception("Failed to mark car as active. Please try again or contact your system administrator if this issue persists.");
        }

        // Set the success notification
        $_SESSION["show_success_notification"] = "Car has been marked as active successfully!"; 
    } catch (Exception $error) {
        // Store the error message in session
        $_SESSION["mark_car_active_error"] = $error->getMessage();
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("../index.php") || !is_readable("../index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: View Car");
}

// Redirect the user to the view car page
header("Location: ../index.php");

// Exit the script
exit;

?>