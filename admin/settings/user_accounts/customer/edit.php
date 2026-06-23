<?php

/**
 * Edit a customer user account.
 *
 * This script processes the form submission to edit a customer user account username, password or customer. It validates the input fields
 * such user account id, username or password or customer id, and then
 * updates the customer user account details on the database if validation passes.
 *
 * If an error occurs during the process, it sets session variables to
 * display error messages and preserve form field values.
 *
 * @throws Exception If there is an error during the account update process.
 */

// Start the PHP session
session_start();

// Check if the edit customer user account username form has been submitted
if (isset($_POST["edit_customer_user_account_username_button"], $_POST["username"], $_POST["previous_username"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $userAccountId = $_POST["edit_customer_user_account_username_button"];
        $username = $_POST["username"];
        $previousUsername = $_POST["previous_username"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account username. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the customer account id is a valid identifier key
        if (!is_identifier_key($userAccountId)) {
            // If failed validation throw exception
            throw new Exception("Failed to change customer user account username. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the username is a valid username
        if (!is_username($username)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the username must contain only alphabetical, numeric and underscore characters and cannot exceed 255 characters. Please check the username and try again.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account username. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../../lib/database/user_accounts.php") || !is_readable("../../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account username. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../../lib/database/user_accounts.php";

        // Check if the username and previous username match
        if ($username !== $previousUsername) {
            // If they do not match

            // Check if the username exists in the database already
            $usernameExists = check_username_exists($database, $username);

            // If the username exists in the database already for customer user accounts
            if ($usernameExists) {
                // Throw exception
                throw new Exception("Sorry, an account has been found with this username, please enter another username and try again.");
            }

            // Edit the customer user account username in the database
            $userAccountEditted = edit_user_account($database, $userAccountId, $username);

            // Check if the customer user account username has been updated successfully
            if (!$userAccountEditted) {
                // If failed throw exception
                throw new Exception("Failed to change customer user account username. Please try again or contact your system administrator if this issue persists.");
            }
        }
        
        // Set success notification
        $_SESSION["show_success_notification"] = "Customer user account username has been updated successfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_customer_user_account_username_error"] = $error->getMessage();
        $_SESSION["customer_user_account_username"] = $username;
        $_SESSION["customer_user_account_previous_username"] = $previousUsername;
        $_SESSION["customer_user_account_id"] = $userAccountId;
    }
} 
// Check if the edit customer password form has been submitted
else if (isset($_POST["edit_customer_user_account_password_button"], $_POST["new_password"], $_POST["confirm_new_password"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $userAccountId = $_POST["edit_customer_user_account_password_button"];
        $newPassword = $_POST["new_password"];
        $confirmNewPassword = $_POST["confirm_new_password"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the user account id is a valid identifier key
        if (!is_identifier_key($userAccountId)) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../../lib/database/user_accounts.php") || !is_readable("../../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../../lib/database/user_accounts.php";

        // Check if the new password and confirm new password matches
        if (!($newPassword === $confirmNewPassword)) {
            // If failed validaiton throw exception
            throw new Exception("Your new password and confirmation password do not match, please check your credentials and try again.");
        }

        // Check if the new password is between 8 and 255 characters long
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($newPassword) < 8 || strlen($newPassword) > 255) {
            // If failed validation throw exception
            throw new Exception("Your new password must contain atleast 8 characters and must not exceed 255 characters. Please check your credentials and try again.");
        }

        // Change the customer user account password in the database
        $passwordChanged = change_user_account_password($database, null, $userAccountId, $newPassword);

        // Check if the password has been changed successfully
        if (!$passwordChanged) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Customer user account password has successfully been changed!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_customer_user_account_password_error"] = $error->getMessage();
        $_SESSION["customer_user_account_id"] = $userAccountId;
    }
} 
// Check if the edit customer user account customer form has been submitted
else if (isset($_POST["edit_customer_user_account_customer_button"], $_POST["previous_customer"], $_POST["customer_label"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $userAccountId = $_POST["edit_customer_user_account_customer_button"];

        // Check if the user account needs to have a customer
        if (isset($_POST["customer"]) && $_POST["customer"] != "none") {
            // Retrieve form data
            $customerId = $_POST["customer"];
        }

        $previousCustomerId = $_POST["previous_customer"];
        $customerLabel = $_POST["customer_label"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account customer. Please try again or contact your system administrator if this issue persists.");
        }   

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the user account id is a valid identifier key
        if (!is_identifier_key($userAccountId)) {
            // If failed validation throw exception
            throw new Exception("Failed to change customer user account customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the user account needs to have a customer
        if (isset($customerId)) {
            // If they do, check if the customer id is a valid identifier key
            if (!is_identifier_key($customerId)) {
                // If failed validation throw exception
                throw new Exception("Failed to add customer user account. Please try again or contact your system administrator if this issue persists.");
            }
        }

        // Check if the db_connection.php file exists and is a readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../../lib/database/user_accounts.php") || !is_readable("../../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account customer. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../../lib/database/user_accounts.php";

        // Check if the user accounts needs to have a customer
        if (isset($customerId)) {
            // Check if the customer and new customer match
            if (!$customerId == $previousCustomerId) {
                // If they do not match

                // Check if the customer already has an account
                $customerExists = check_customer_exists($database, $customerId);

                // If the customer already has an account
                if ($customerExists) {
                    // Throw exception
                    throw new Exception("Sorry, this customer is already linked to a customer user account, please remove the customer from that user account and try again.");
                }
            }

            // Edit the customer user account customer in the database
            $userAccountEditted = edit_customer_user_account_customer($database, $userAccountId, $customerId);

        } else {
            // If the user account does not need to have a customer edit the customer user account customer as null in the database
            $userAccountEditted = edit_customer_user_account_customer($database, $userAccountId, null);
        }

        // Check if the user account customer has been changed successfully
        if (!$userAccountEditted) {
            // If failed throw exception
            throw new Exception("Failed to change customer user account customer. Please try again or contact your system administrator if this issue persists.");
        }   
        
        // Set success notification
        $_SESSION["show_success_notification"] = "Customer user account customer has successfully been changed!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_customer_user_account_customer_error"] = $error->getMessage();
        $_SESSION["customer_user_account_id"] = $userAccountId;

        if (isset($customerId)) {
            $_SESSION["customer_user_account_customer"] = $customerId;
        } else {
            $_SESSION["customer_user_account_customer"] = "none";
        }

        $_SESSION["customer_user_account_customer_label"] = $customerLabel;
        $_SESSION["customer_user_account_previous_customer"] = $previousCustomerId;
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Manage Customer User Accounts");
}

// Redirect the user to the customer user accounts page
header("Location: index.php");

// Exit the script
exit;

?>
