<?php

/*
File: edit.php
Description: This file handles the editing of an expense in the system. It validates the expense details submitted via POST request, updates the expense record in the database, and sets success or error messages in the session for display on the user interface. After processing, the user is redirected to the view car page.
*/

// Start the PHP session
session_start();

// Check if the form to edit an expense has been submitted
if (isset($_POST["edit_expense_button"], $_POST["expense_date"], $_POST["description"], $_POST["expense_price"], $_POST["supplier"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        // Ucwords function reference: Php.net. (2024). PHP: ucwords - Manual. [online] Available at: https://www.php.net/manual/en/function.ucwords.php [Accessed 16 May 2024].
        $expenseId = $_POST["edit_expense_button"];
        $expenseDate = $_POST["expense_date"];
        $description = ucwords($_POST["description"]);
        $expensePrice = $_POST["expense_price"];
        $supplierId = $_POST["supplier"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to update expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";

        // Check if the expense id is a valid identifier key
        if (!is_identifier_key($expenseId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the expense date is a valid date and not in the future
        if (!is_date($expenseDate)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the expense date must be before " . date("Y-m-d") . ". Please ensure the date is valid and try again.");
        }

        // Check if the expense description is no longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($description) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, the expense description cannot exceed 255 characters. Please shorten the description and try again.");
        }

        // Check if the expense price is a numeric value
        if (!is_numeric($expensePrice)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the expense price must be a number value. Please enter a valid number for the expense price and try again.");
        }   

        // Check if the supplier id is a valid identifier key
        if (!is_identifier_key($supplierId)) {
            // If failed validation throw exception
            throw new Exception("Failed to update expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to update expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";
        
        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../lib/database/cars.php") || !is_readable("../../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to update expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../lib/database/cars.php";

        // Edit the expense in the database
        $expenseEditted = edit_expense($database, $expenseId, $supplierId, $description, $expensePrice, $expenseDate);

        // Check if the expense has been updated successfully
        if (!$expenseEditted) {
            // If failed throw exception
            throw new Exception("Failed to update expense. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Expense has been updated sucessfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_expense_error"] = $error->getMessage();

        $_SESSION["expense_id"] = $expenseId;
        $_SESSION["expense_price"] = $expensePrice;
        $_SESSION["expense_description"] = $description;
        $_SESSION["expense_date"] = $expenseDate;
        $_SESSION["expense_supplier"] = $supplierId;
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