<?php

/*
File: add.php
Description: This file handles the addition of a car to the system. It validates the car details submitted via POST request, uploads the car image, adds the car record to the database, and sets success or error messages in the session for display on the user interface. After processing, the user is redirected to the dashboard page.
*/

// Start the PHP session
session_start();

// Check if the form to add a car has been submitted
if (isset($_POST["add_car_button"], $_POST["manufacturer"], $_POST["model"], $_POST["year"], $_POST["registration_number"], $_POST["mileage"], $_POST["fuel_type"], $_POST["purchase_price"], $_POST["purchase_date"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $manufacturerId = $_POST["manufacturer"];
        $modelId = $_POST["model"];
        $year = $_POST["year"];
        // Strtoupper function reference: Php.net. (2024). PHP: strtoupper - Manual. [online] Available at: https://www.php.net/manual/en/function.strtoupper.php [Accessed 16 May 2024].
        $registrationNumber = strtoupper($_POST["registration_number"]); // Convert the string to uppercase
        $mileage = $_POST["mileage"];
        $fuelTypeId = $_POST["fuel_type"];
        $purchasePrice = $_POST["purchase_price"];
        $purchaseDate = $_POST["purchase_date"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to add car. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Include the validation.php file
        include "../../lib/validation.php";

        // Check if the manufacturer id and model id are valid identifier keys
        if (!is_identifier_key($manufacturerId) || !is_identifier_key($modelId)) {
            // If failed validation throw exception
            throw new Exception("Failed to add car. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Check if the year is a valid year
        if (!is_year($year)) {
            // If failed validation throw exception
            throw new Exception("Sorry, The production year must be between 1900 and " . date("Y") . ". Please make sure the year falls within this range and try again.");
        } 
        
        // Check if the registration number is a valid registration number
        if (!is_registration_number($registrationNumber)) {
            // If failed validation throw exception
            throw new Exception("Sorry, your registration number must contain only alphabetical and numerical characters, and should not exceed 7 characters in length. Please ensure your registration number meets these criteria and try again");
        }

        // Check if the mileage is a valid integer and numeric value
        if (!is_int(intval($mileage))) {
            // If failed validation throw exception
            throw new Exception("Sorry, the mileage must be entered as a whole number. Please ensure the mileage is a whole number and try again.");
        }

        // Check if the fuel type id is a valid identifier key
        if (!is_identifier_key($fuelTypeId)) {
            // If failed validation throw exception
            throw new Exception("Failed to add car. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Check if the purchase price is a numeric value
        if (!is_numeric($purchasePrice)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the purchase price must be a number value. Please enter a valid number for the purchase price and try again.");
        }
        
        // Check if the purchase date is a valid date and not in the future
        if (!is_date($purchaseDate)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the purchase date must be before " . date("Y-m-d") . ". Please ensure the date is valid and try again.");
        }
        
        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to add car. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../lib/database/cars.php") || !is_readable("../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to add car. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../lib/database/cars.php";

        // Check to see if the image_handling.php file exists and is readable
        if (!file_exists("../../lib/image_handling.php") || !is_readable("../../lib/image_handling.php")) {
            // If failed throw exception
            throw new Exception("Failed to add car. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the image_handling.php file
        include "../../lib/image_handling.php";

        // Upload the cars profile picture to the web server
        $fileUploaded = upload_image("profile_picture", "../../assets/car_profile_pictures/");
        
        // Check if the file has been uploaded successfully
        if (!$fileUploaded) {
            // If failed throw exception
            throw new Exception("Failed to add car. Please try again or contact your system administrator if this issue persists.");
        }

        // If the file upload has completed successfully the function will return the file name
        // Set the fileName variable
        $fileName = $fileUploaded;
        
        // Add the car to the database
        $carAdded = add_car($database, $manufacturerId, $modelId, $year, $registrationNumber, $mileage, $fuelTypeId, $fileName, $purchasePrice, $purchaseDate);
        
        // Check if the car has been added successfully
        if (!$carAdded) {
            // If failed throw exception
            throw new Exception("Failed to add car. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Set success notification
        $_SESSION["show_success_notification"] = "Car has been added successfully!"; 
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["add_car_error"] = $error->getMessage();
        $_SESSION["car_manufacturer"] = $manufacturerId;
        $_SESSION["car_model"] = $modelId;
        $_SESSION["car_year"] = $year;
        $_SESSION["car_registration_number"] = $registrationNumber;
        $_SESSION["car_mileage"] = $mileage;
        $_SESSION["car_fuel_type"] = $fuelTypeId;
        $_SESSION["car_purchase_price"] = $purchasePrice;
        $_SESSION["car_purchase_date"] = $purchaseDate;
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Dashboard");
}

// Redirect the user to the dashboard page
header("Location: index.php");

// Exit the script
exit;

?>