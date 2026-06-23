<?php

/*
File: add.php
Description: This file is responsible for adding manufacturers to the system. It validates the submitted manufacturer name, ensuring it does not exceed 255 characters and contains only alphabetical characters and spaces. The page also checks if the manufacturer already exists in the database before adding it. Success or error messages are set in the session for display on the user interface, and the user is redirected to the Manage Manufacturers & Models page after processing.
*/

// Start the PHP session
session_start();

// Check if the form to add a manufacturer has been submitted
if (isset($_POST["add_manufacturer_button"], $_POST["manufacturer"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $manufacturer = $_POST["manufacturer"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to add manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";
        
        // Check if the manufacturer name does not exceed 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($manufacturer) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, the manufacturer name cannot exceed 255 characters. Please shorten your first name and try again.");
        }

        // Check if the manufacturer is a valid name and does not contain only white spaces
        if (!is_name($manufacturer) || only_whitespaces($manufacturer)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid manufacturer name. Names must contain only alpabetical characters and spaces.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to add manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";
        
        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../lib/database/cars.php") || !is_readable("../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to add manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../lib/database/cars.php";

        // Check if the manufacturer name already exists in the database
        $manufacturerExists = check_manufacturer_exists($database, $manufacturer);

        // If the manufacturer name exists
        if ($manufacturerExists) {
            // Throw exception
            throw new Exception("Sorry, a manufacturer has been found with this manufacturer name, please enter another name and try again.");
        }

        // Add the manufacturer to the database
        $manufacturerAdded = add_manufacturer($database, $manufacturer);

        // Check if the manufacturer has been added successfully
        if (!$manufacturerAdded) {
            // If failed throw exception
            throw new Exception("Failed to add manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Manufacturer has been added successfully!"; 
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["add_manufacturer_error"] = $error->getMessage();
        $_SESSION["manufacturer_manufacturer"] = $manufacturer;
    }
} 

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Manage Manufacturers & Models");
}

// Redirect the user to the manufacturer & models page
header("Location: index.php");

// Exit the script
exit;

?>
