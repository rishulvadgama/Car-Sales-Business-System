<?php

/**
 * Delete a customer user account.
 *
 * This script processes the form submission to delete a customer user account. It validates the input fields
 * such user account id, and then
 * deletes the customer user account from the database if validation passes.
 *
 * If an error occurs during the process, it sets session variables to
 * display error messages and preserve form field values.
 *
 * @throws Exception If there is an error during the account deletion process.
 */

// Start the PHP session
session_start();

// Check if the delete customer user account form has been submitted
if (isset($_POST["delete_customer_user_account_button"], $_POST["customer"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $userAccountId = $_POST["delete_customer_user_account_button"];
        $customerId = $_POST["customer"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete customer user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validaiton.php file
        include "../../../../lib/validation.php";

        // Check if the user account id is a valid identifier key
        if (!is_identifier_key($userAccountId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete customer user account. Please try again or contact your system administrator if this issue persists.");
        }   

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete customer user account. Please try again or contact your system administrator if this issue persists.");
        }   

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the orders.php file exists and is readable
        if (!file_exists("../../../../lib/database/orders.php") || !is_readable("../../../../lib/database/orders.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete customer user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the orders.php file
        include "../../../../lib/database/orders.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../../lib/database/user_accounts.php") || !is_readable("../../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete customer user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../../lib/database/user_accounts.php";

        // Fetch the orders associated with the user accounts customer from the database
        $orders = fetch_customer_orders($database, $customerId);

        // Check if the user accounts customer has orders in the system
        if (!empty($orders)) {
            // If they do throw exception
            throw new Exception("Failed to delete customer user account because they have existing orders, please delete these orders and try again.");
        }

        // Delete the customer user account form the database
        $userAccountDeleted = delete_user_account($database, $userAccountId);

        // Check if the user account has been deleted successfully
        if (!$userAccountDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete customer user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Customer user account has been deleted successfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["delete_customer_user_account_error"] = $error->getMessage();
        $_SESSION["customer_user_account_id"] = $userAccountId;
        $_SESSION["customer_user_account_customer"] = $customerId;
    }
}   

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Manage Customer User Accounts");
}

// Redirect the user to the customer accounts page
header("Location: index.php");

// Exit the script
exit;

?>
