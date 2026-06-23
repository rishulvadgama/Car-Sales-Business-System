<?php

/**
 * Delete an admin user account.
 *
 * This script processes the form submission to delete an admin user account. It validates the input fields
 * such user account id, and then
 * deletes the admin user account from the database if validation passes.
 *
 * If an error occurs during the process, it sets session variables to
 * display error messages and preserve form field values.
 *
 * @throws Exception If there is an error during the account deletion process.
 */

// Start the PHP session
session_start();

// Check if the form to delete an admin user account has been submitted
if (isset($_POST["delete_admin_user_account_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $userAccountId = $_POST["delete_admin_user_account_button"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete admin user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the user account id is a valid identifier key
        if (!is_identifier_key($userAccountId)) {
            // If failed validation throw exception
            throw new Exception("Failed to delete admin user account. Please try again or contact your system administrator if this issue persists.");
        }   

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete admin user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../../lib/database/user_accounts.php") || !is_readable("../../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to delete admin user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../../lib/database/user_accounts.php";

        // Check how many admin user accounts are in the database
        $userAccountCount = count_admin_user_accounts($database);

        // Check if there are less than 2 admin user accounts in the database
        if ($userAccountCount < 2) {
            // If there are throw exception, becuase the last admin account cannot be deleted
            throw new Exception("Sorry, this user account cannot be deleted because it is the only admin user account on the system, please create another account before attempting to delete this one.");
        }

        // Delete the admin account from the database
        $userAccountDeleted = delete_user_account($database, $userAccountId, true);

        // Check if the admin user account has been deleted
        if (!$userAccountDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete admin user account. Please try again or contact your system administrator if this issue persists.");  
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Admin user account has been deleted successfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["delete_admin_user_account_error"] = $error->getMessage();
        $_SESSION["admin_user_account_id"] = $userAccountId;
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Manage Admin User Accounts");
}

// Redirect the user to the admin user accounts page
header("Location: index.php");

// Exit the script
exit;

?>
