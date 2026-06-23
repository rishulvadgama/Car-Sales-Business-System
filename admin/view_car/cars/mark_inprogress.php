<?php

/*
File: mark_inprogress.php
Description: This file handles the editing of cars status to inprogress in the system. It validates the car details submitted via POST request, updates the car record in the database, and sets success or error messages in the session for display on the user interface. After processing, the user is redirected to the view car page.
*/

// Start the PHP session
session_start();

// Check if the form to mark a car as inprogress has been submitted
if (isset($_POST["mark_car_inprogress_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $carId = $_POST["mark_car_inprogress_button"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to mark car as in-progress. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";

        // Check if the car id is a valid identifier key
        if (!is_identifier_key($carId)) {
            // If failed validation throw exception
            throw new Exception("Failed to mark car as in-progress. Please try again or contact your system administrator if this issue persists.");
        }   

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to mark car as in-progress. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../lib/database/cars.php") || !is_readable("../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to mark car as in-progress. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../lib/database/cars.php";

        // Edit the car status to inprogress in the database
        $carStatusEditted = edit_car_status($database, $carId, 1);

        // Check if the car has been updated successfully
        if (!$carStatusEditted) {
            // If failed throw exception
            throw new Exception("Failed to mark car as in-progress. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Car has been marked as in-progress successfully!"; 
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["mark_car_inprogress_error"] = $error->getMessage();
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