<?php

/*
File: add.php
Description: This file is responsible for adding models to the system. It validates the submitted model name, ensuring it does not exceed 255 characters and contains only alphabetical characters and spaces. The page also checks if the model already exists in the database before adding it. Success or error messages are set in the session for display on the user interface, and the user is redirected to the Manage Models page after processing.
*/

// Start the PHP session
session_start();

// Check if the form to add a model has been submitted
if (isset($_POST["add_model_button"], $_POST["model"], $_POST["manufacturer"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        // Ucwords function reference: Php.net. (2024). PHP: ucwords - Manual. [online] Available at: https://www.php.net/manual/en/function.ucwords.php [Accessed 16 May 2024].
        $model = ucwords($_POST["model"]);
        $manufacturerId = $_POST["manufacturer"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to add model. Please try again or contact your system administrator if this issue persists.");
        }   

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the manufacturer id is a valid identifer key
        if (!is_identifier_key($manufacturerId)) {
            // If failed validation throw exception
            throw new Exception("Failed to add model. Please try again or contact your system administrator if this issue persists.");
        } 

        // Check if the mode name does not exceed 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($model) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, the model name cannot exceed 255 characters. Please shorten your model name and try again.");
        }

        // Check if the model name is valid and does not contain only white spaces
        if (!is_model($model) || only_whitespaces($model)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid model name. Names must contain only alpabetical characters and spaces.");
        }
        
        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to add model. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the cars.php exists and is readable
        if (!file_exists("../../../../lib/database/cars.php") || !is_readable("../../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to add model. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../../lib/database/cars.php";

        // Check if the model already exists in the database
        $modelExists = check_model_exists($database, $model, $manufacturerId);

        // If the manufacturer name exists
        if ($modelExists) {
            // Throw exception
            throw new Exception("Sorry, a model has been found with this model name, please enter another name and try again.");
        }

        // Add the model to the database
        $modelAdded = add_model($database, $manufacturerId, $model);

        // Check if the model has been added successfully
        if (!$modelAdded) {
            // If failed throw exception
            throw new Exception("Failed to add model. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Set success notification
        $_SESSION["show_success_notification"] = "Manufacturer has been added successfully!"; 
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["add_model_error"] = $error->getMessage();
        $_SESSION["model_model"] = $model;
    }
} 

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Manage Models");
}

// Redirect the user to the models page
header("Location: index.php");

// Exit the script
exit;

?>
