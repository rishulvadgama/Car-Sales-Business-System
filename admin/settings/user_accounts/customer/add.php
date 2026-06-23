<?php

/**
 * Add a customer user account.
 *
 * This script processes the form submission to create a customer user account. It validates the input fields
 * such as customer id, username and password, and then
 * adds the customer user account details to the database if validation passes.
 *
 * If an error occurs during the process, it sets session variables to
 * display error messages and preserve form field values.
 *
 * @throws Exception If there is an error during the account creation process.
 */

// Start the PHP session
session_start();

// Check if the form to add a customer user account has been submitted
if (isset($_POST["add_customer_user_account_button"], $_POST["username"], $_POST["password"], $_POST["confirm_password"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $username = $_POST["username"];
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirm_password"];

        // Check if a customer needs to be added to this account
        if (isset($_POST["customer"]) && $_POST["customer"] != "none") {
            // Retrieve form data
            $customerId = $_POST["customer"];
        }

        // Check if the validaiton.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to add customer user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if a customer needs to be added to this account
        if (isset($customerId)) {
            // If they do, check if the customer id is a valid identifier key
            if (!is_identifier_key($customerId)) {
                // If failed validation throw exception
                throw new Exception("Failed to add customer user account. Please try again or contact your system administrator if this issue persists.");
            }
        }

        // Check the username is a valid username
        if (!is_username($username)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the username must contain only alphabetical, numeric and underscore characters and cannot exceed 255 characters. Please check the username and try again.");
        }

        // Check if the password and confirm password match
        if (!($password === $confirmPassword)) {
            // If failed validation throw exception
            throw new Exception("Your password and confirmation password do not match, please check your credentials and try again.");
        }

        // Check if the password is between 8 and 255 characters long
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($password) < 8 || strlen($password) > 255) {
            // If failed validation throw exception
            throw new Exception("Your password must contain atleast 8 characters and must not exceed 255 characters. Please check your credentials and try again.");
        }   
    
        // Check if the db_connection.php file exists and is readable    
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to add customer user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../../lib/database/user_accounts.php") || !is_readable("../../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to add customer user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../../lib/database/user_accounts.php";

        // Check if the username exists in the database for customer accounts
        $usernameExists = check_username_exists($database, $username);

        // If the username already exists
        if ($usernameExists) {
            // Throw exception
            throw new Exception("Sorry, an account has been found with this username, please enter another username and try again.");
        }

        // Check to see if a customer needs to be added to this user account
        if (isset($customerId)) {
            // If they do add user account to the database with customer
            $userAdded = add_user_account($database, $username, $password, $customerId);
        } else {
            // If they do not add user account to the database without customer
            $userAdded = add_user_account($database, $username, $password, null);
        }

        // Check if the user account has been added successfully
        if (!$userAdded) {
            // If failed throw exception
            throw new Exception("Failed to add customer user account. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Customer user account has been added successfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["add_customer_user_account_error"] = $error->getMessage();
        
        if (isset($customerId)) {
            $_SESSION["customer_user_account_customer_id"] = $customerId;
        }

        $_SESSION["customer_user_account_username"] = $username;
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Manage Admin Customer Accounts");
}

// Redirect the user to the customer user accounts page
header("Location: index.php");

// Exit the script
exit;

?>