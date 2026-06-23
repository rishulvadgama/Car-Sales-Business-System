<?php

/*
File: delete.php
Description: This file handles the deletion of models from the system. It first validates the submitted model ID to ensure it is a valid identifier key. Then, it checks if the model is associated with any cars in the system. If there are associated cars, it prevents the deletion and provides an error message instructing the user to delete the associated cars first. If the model is not associated with any cars, it proceeds with deleting the model from the database. Success or error messages are set in the session for display on the user interface, and the user is redirected to the Manage Models page after processing.
*/

// Start the PHP session
session_start();

// Check if the form to delete a model has been submitted
if (isset($_POST["delete_model_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $modelId = $_POST["delete_model_button"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete model. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the model id is a valid identifier key
        if (!is_identifier_key($modelId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete model. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete model. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../../lib/database/cars.php") || !is_readable("../../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete model. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../../lib/database/cars.php";

        // Check if the model has any cars in the database
        $hasCars = check_model_exists_in_cars($database, $modelId);

        // If the model does have cars in the system
        if ($hasCars) {
            // Throw exception
            throw new Exception("Unable to delete model. This model is linked to cars in the system. Please delete the cars associated with this model before attempting to delete the model.");
        }

        // Delete the model from the database
        $modelDeleted = delete_model($database, $modelId);

        // Check if the model has been successfully deleted
        if (!$modelDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete model. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Set success notification
        $_SESSION["show_success_notification"] = "Model has been deleted successfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["delete_model_error"] = $error->getMessage();
        $_SESSION["model_id"] = $modelId;
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Manage Manufacturers & Models");
}

// Redirect the user to the models page
header("Location: index.php");

// Exit the script
exit;

?>