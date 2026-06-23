<?php

/*
File: delete.php
Description: This file handles the deletion of manufacturers from the system. It first validates the submitted manufacturer ID to ensure it is a valid identifier key. Then, it checks if the manufacturer is associated with any cars in the system. If there are associated cars, it prevents the deletion and provides an error message instructing the user to delete the associated cars first. If the manufacturer is not associated with any cars, it proceeds with deleting the manufacturer and its associated models from the database. Success or error messages are set in the session for display on the user interface, and the user is redirected to the Manage Manufacturers & Models page after processing.
*/

// Start the PHP session
session_start();

// Check if the form to delete a manufacturer has been submitted
if (isset($_POST["delete_manufacturer_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $manufactuerId = $_POST["delete_manufacturer_button"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";

        // Check if the manufacturer id is a valid identifier key
        if (!is_identifier_key($manufactuerId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../lib/database/cars.php") || !is_readable("../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete manufacturer. Please try again or contact your system administrator if this issue persists.");
        }
        
        // Include the cars.php file
        include "../../../lib/database/cars.php";

        // Check if the manufacturer exists in any cars in the database
        $cars = check_manufacturer_exists_in_cars($database, $manufactuerId);

        // Check to see if there are any cars
        if ($cars) {
            // If there are cars with the manufacturer throw exception, because a manufacturer cannot be deleted if it is being used elsewhere by the database
            throw new Exception("Unable to delete manufacturer. This manufacturer is linked to cars in the system. Please delete the cars associated with this manufacturer before attempting to delete the manufacturer.");
        }

        // Start the database transaction
        // PDO::beginTransaction function reference: Php.net. (2024). PHP: PDO::beginTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.begintransaction.php [Accessed 16 May 2024].
        $database->beginTransaction();

        // Delete the models belonging to the manufacturer from the database
        $modelsDeleted = delete_manufacturer_models($database, $manufactuerId);

        // Check if the models have been deleted successfully
        if (!$modelsDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Delete the manufacturer from the database
        $manufacturerDeleted = delete_manufacturer($database, $manufactuerId);

        // Check if the manufacturer has been deleted successfully
        if (!$manufacturerDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete manufacturer. Please try again or contact your system administrator if this issue persists.");
        }

        // Commit the changes to the database
        // PDO::commit function reference: Php.net. (2024). PHP: PDO::commit - Manual. [online] Available at: https://www.php.net/manual/en/pdo.commit.php [Accessed 16 May 2024].
        $database->commit();    

        // Store error message in session
        $_SESSION["show_success_notification"] = "Manufacturer has been deleted successfully!";
    } catch (Exception $error) {

        // Check to see if the system is connected to a database and if it is currently in a transaction
        // PDO::inTransaction function reference: Php.net. (2024). PHP: PDO::inTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.intransaction.php [Accessed 16 May 2024].
        if (isset($database) && $database->inTransaction()) {
            // If it is then rollback any recent changes
            // PDO::rollback function reference: Php.net. (2024). PHP: PDO::rollBack - Manual. [online] Available at: https://www.php.net/manual/en/pdo.rollback.php [Accessed 16 May 2024].
            $database->rollBack();
        }
        
        // Store error message in session
        $_SESSION["delete_manufacturer_error"] = $error->getMessage();
        $_SESSION["manufacturer_id"] = $manufactuerId;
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