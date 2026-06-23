<?php

/*
File: delete.php
Description: This file handles the deletion of an expense from the system. It validates the customer ID submitted via POST request and deletes the expense from the database. Error messages are stored in the session for display on the user interface. After processing, the user is redirected to the view car page.
*/

// Start the PHP session
session_start();

// Check if the form to delete an expense has been submitted
if (isset($_POST["delete_expense_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $expenseId = $_POST["delete_expense_button"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";

        // Check if the expense id is a valid identifier key
        if (!is_identifier_key($expenseId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../lib/database/cars.php") || !is_readable("../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../lib/database/cars.php";

        // Delete the expense from the database
        $expenseDeleted = delete_expense($database, $expenseId);

        // Check if the expense has been deleted successfully
        if (!$expenseDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Expense has been deleted sucessfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["delete_expense_error"] = $error->getMessage();
        $_SESSION["expense_id"] = $expenseId;
    }
}

// Check if index.php file exists and is readable
if (!file_exists("../index.php") || !is_readable("../index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: View Car");
}

// Redirect the user to the view car page 
header("Location: ../index.php");

// Exit the script
exit;

?>