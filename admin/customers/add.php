<?php

/*
File: add.php
Description: This file handles the addition of a customer to the system. It validates the form data submitted by the user and adds the customer to the database if the data is valid. If any validation errors occur or if the addition fails, appropriate error messages are stored in the session for display on the user interface. After processing, the user is redirected to the customers page.
*/

// Start the PHP session
session_start();

// Check if the form to add a customer has been submitted
if (isset($_POST["add_customer_button"], $_POST["first_name"], $_POST["last_name"], $_POST["phone_number"], $_POST["email_address"], $_POST["postal_address"])) {   
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        // Ucwords function reference: Php.net. (2024). PHP: ucwords - Manual. [online] Available at: https://www.php.net/manual/en/function.ucwords.php [Accessed 16 May 2024].
        $firstName = ucwords($_POST["first_name"]); // Capitalize the first name
        $lastName = ucwords($_POST["last_name"]); // Capitalize the last name
        $phoneNumber = $_POST["phone_number"];
        $emailAddress = $_POST["email_address"];
        $postalAddress = ucwords($_POST["postal_address"]);

        // Check to see if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to add customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../lib/validation.php";

        // Check if the first name is no longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($firstName) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, your first name cannot exceed 255 characters. Please shorten your first name and try again.");
        }

        // Check if the first name is a valid name and does not contain only white spaces
        if (!is_name($firstName) || only_whitespaces($firstName)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid first name. Names must contain only alpabetical characters and spaces.");
        }
        
        // Check if the last name is no longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($lastName) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, your last name cannot exceed 255 characters. Please shorten your first name and try again.");
        }

        // Check if the first name is a valid name and does not contain only white spaces
        if (!is_name($lastName) || only_whitespaces($lastName)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid last name. Names must contain only alpabetical characters and spaces.");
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

        // Check if the postal address is a valid email address
        if (!is_postal_address($postalAddress) && $postalAddress) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid postal address. Postal addresses should only contain letters, numbers, and spaces and must not exceed 255 characters.");
        }

        // Check to see if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to add customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";
        
        // Check to see if the customers.php file exists and is readable
        if (!file_exists("../../lib/database/customers.php") || !is_readable("../../lib/database/customers.php")) {
            // If failed throw exceptio
            throw new Exception("Failed to add customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the customers.php file
        include "../../lib/database/customers.php";

        // Add the customer to the database
        $customerAdded = add_customer($database, $firstName, $lastName, $phoneNumber, $emailAddress, $postalAddress);

        // Check to see if the customer has been added
        if (!$customerAdded) {
            // If failed throw exception
            throw new Exception("Failed to add customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Customer has been added successfully!"; 
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["add_customer_error"] = $error->getMessage();
        $_SESSION["customer_first_name"] = $firstName;
        $_SESSION["customer_last_name"] = $lastName;
        $_SESSION["customer_phone_number"] = $phoneNumber;
        $_SESSION["customer_email_address"] = $emailAddress;
        $_SESSION["customer_postal_address"] = $postalAddress;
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
