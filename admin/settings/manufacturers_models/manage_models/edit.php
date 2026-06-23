<?php

/*
File: edit.php
Description: This file is responsible for editing models in the system. It validates the submitted model name, ensuring it does not exceed 255 characters and contains only alphabetical characters and spaces. The page also checks if the new model name is different from the previous one to avoid duplicate names. If the name is different, it checks if the new name already exists in the database. If it does not exist, it updates the models's name in the database. Success or error messages are set in the session for display on the user interface, and the user is redirected to the Manage Models page after processing.
*/

// Start the PHP session
session_start();

// Check if the form edit model has been submitted
if (isset($_POST["edit_model_button"], $_POST["model"], $_POST["previous_model"], $_POST["manufacturer"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        // Ucwords function reference: Php.net. (2024). PHP: ucwords - Manual. [online] Available at: https://www.php.net/manual/en/function.ucwords.php [Accessed 16 May 2024].
        $modelId = $_POST["edit_model_button"];
        $model = ucwords($_POST["model"]);
        $previousModel = ucwords($_POST["previous_model"]);
        $manufactuerId = $_POST["manufacturer"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to update model. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the model id is a valid identifier key
        if (!is_identifier_key($modelId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update model. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the manufacturer id is a valid identifier key
        if (!is_identifier_key($manufactuerId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update model. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the model name does not exceed 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($model) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, the model name cannot exceed 255 characters. Please shorten your first name and try again.");
        }

        // Check if the model name is a valid and does not contain only white spaces
        if (!is_model($model) || only_whitespaces($model)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid model name. Names must contain only alpabetical characters and spaces.");
        }
            
        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to update model. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readble
        if (!file_exists("../../../../lib/database/cars.php") || !is_readable("../../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to update model. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../../lib/database/cars.php";

        // Check if the model name and previous model name are the same
        if ($model !== $previousModel) {
            // If they are not the same

            // Check if the model name already exists
            $modelExists = check_model_exists($database, $model, $manufactuerId);

            // If the model name already exists
            if ($modelExists) {
                // Throw exception
                throw new Exception("Sorry, a model has been found with this model name, please enter another name and try again.");
            }

            // Update the model in the database
            $modelEditted = edit_model($database, $modelId, $model);

            // Check if the model has been updated successfully
            if (!$modelEditted) {
                // If failed throw exception
                throw new Exception("Failed to update model. Please try again or contact your system administrator if this issue persists.");
            }
        }

        // If they are the same ignore the request

        // Set the success notification
        $_SESSION["show_success_notification"] = "Model has been updated successfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_model_error"] = $error->getMessage();
        $_SESSION["model_id"] = $modelId;
        $_SESSION["model_model"] = $model;
        $_SESSION["model_previous_model"] = $previousModel;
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