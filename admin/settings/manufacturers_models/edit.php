<?php

/*
File: edit.php
Description: This file is responsible for editing manufacturers in the system. It validates the submitted manufacturer name, ensuring it does not exceed 255 characters and contains only alphabetical characters and spaces. The page also checks if the new manufacturer name is different from the previous one to avoid duplicate names. If the name is different, it checks if the new name already exists in the database. If it does not exist, it updates the manufacturer's name in the database. Success or error messages are set in the session for display on the user interface, and the user is redirected to the Manage Manufacturers & Models page after processing.
*/

// Start the PHP session
session_start();

// Check if the form to edit a manufacturer has been submitted
if (isset($_POST["edit_manufacturer_button"], $_POST["manufacturer"], $_POST["previous_manufacturer"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $manufactuerId = $_POST["edit_manufacturer_button"];
        $manufacturer = $_POST["manufacturer"];
        $previousManufacturer = $_POST["previous_manufacturer"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to update manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";

        // Check if the manufacturer id is a valid identifier key
        if (!is_identifier_key($manufactuerId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the manufacturer name is no longer than 255 characters
        if (strlen($manufacturer) > 255) {
            // If failed validation throw exception
            // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
            throw new Exception("Sorry, the manufacturer name cannot exceed 255 characters. Please shorten your first name and try again.");
        }

        // Check if the manufacturer name is a valid name and does not contain only white spaces
        if (!is_name($manufacturer) || only_whitespaces($manufacturer)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid manufacturer name. Names must contain only alpabetical characters and spaces.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to update manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../lib/database/cars.php") || !is_readable("../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to update manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../lib/database/cars.php";

        // Check if the manufacturer name and previous manufacturer name are the same
        if ($manufacturer !== $previousManufacturer) {
            // If they are not the same

            // Check if the manufactuer name already exists
            $manufacturerExists = check_manufacturer_exists($database, $manufacturer);

            // If the manufactuer name already exists
            if ($manufacturerExists) {
                // Throw an exception, because you cannot have duplicate manufacturer names
                throw new Exception("Sorry, a manufacturer has been found with this manufacturer name, please enter another name and try again.");
            }

            // Update the manufacturer name in the database
            $manufacturerEditted = edit_manufacturer($database, $manufactuerId, $manufacturer);

            // Check if the manufactuer has been updated successfully
            if (!$manufacturerEditted) {
                // If failed throw exception
                throw new Exception("Failed to add manufacturer. Please try again or contact your system administrator if this issue persists.");
            }
        }

        // If they are the same ignore the request

        // Set the success notification
        $_SESSION["show_success_notification"] = "Manufacturer has been updated successfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_manufacturer_error"] = $error->getMessage();
        $_SESSION["manufacturer_id"] = $manufactuerId;
        $_SESSION["manufacturer_manufacturer"] = $manufacturer;
        $_SESSION["manufacturer_previous_manufacturer"] = $previousManufacturer;
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Manage Manufacturers & Models");
}

// Redirect the user to the manufacturers and models page
header("Location: index.php");

// Exit the script
exit;

?>
