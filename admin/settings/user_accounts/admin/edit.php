<?php

/**
 * Edit an admin user account.
 *
 * This script processes the form submission to edit an admin user account username or password. It validates the input fields
 * such user account id, username or password, and then
 * updates the admin user account details on the database if validation passes.
 *
 * If an error occurs during the process, it sets session variables to
 * display error messages and preserve form field values.
 *
 * @throws Exception If there is an error during the account update process.
 */

// Start the PHP session
session_start();

// Check if the edit admin user account username form has been submitted
if (isset($_POST["edit_admin_user_account_username_button"], $_POST["username"], $_POST["previous_username"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $userAccountId = $_POST["edit_admin_user_account_username_button"];
        $username = $_POST["username"];
        $previousUsername = $_POST["previous_username"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to change admin user account username. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the user account id is a valid identifier key
        if (!is_identifier_key($userAccountId)) {
            // If failed validaiton throw exception
            throw new Exception("Failed to change admin user account username. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the username is a valid username
        if (!is_username($username)) {
            // If failed validation throw exception
            throw new Exception("Sorry, the username must contain only alphabetical, numeric and underscore characters and cannot exceed 255 characters. Please check the username and try again.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to change admin user account username. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../../lib/database/user_accounts.php") || !is_readable("../../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to change admin user account username. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../../lib/database/user_accounts.php";

        // Check if the username and previous username match
        if ($username !== $previousUsername) {
            // If they do not match

            // Check if the username already exists in the database for admin accounts
            $usernameExists = check_username_exists($database, $username, true);

            // If the username does exist
            if ($usernameExists) {
                // Throw exception
                throw new Exception("Sorry, an account has been found with this username, please enter another username and try again.");
            }

            // Edit the admin user account username on the database
            $userAccountEditted = edit_user_account($database, $userAccountId, $username, true);

            // Check if the admin user account username has been updated successfully
            if (!$userAccountEditted) {
                // If failed throw exception
                throw new Exception("Failed to change admin user account username. Please try again or contact your system administrator if this issue persists.");
            }
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Admin user account username has been updated successfully!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_admin_user_account_username_error"] = $error->getMessage();
        $_SESSION["admin_user_account_username"] = $username;
        $_SESSION["admin_user_account_previous_username"] = $previousUsername;
        $_SESSION["admin_user_account_id"] = $userAccountId;
    }
}
// Check if the edit admin user account password form has been submitted
else if (isset($_POST["edit_admin_user_account_password_button"], $_POST["old_password"], $_POST["new_password"], $_POST["confirm_new_password"])) {
    // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $userAccountId = $_POST["edit_admin_user_account_password_button"];
        $oldPassword = $_POST["old_password"];
        $newPassword = $_POST["new_password"];
        $confirmNewPassword = $_POST["confirm_new_password"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../../lib/validation.php") || !is_readable("../../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to change admin user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../../lib/validation.php";

        // Check if the user account id is a valid identifier key
        if (!is_identifier_key($userAccountId)) {
            // If failed validation throw exception
            throw new Exception("Failed to change admin user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../../lib/database/db_connection.php") || !is_readable("../../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to change admin user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../../lib/database/db_connection.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../../lib/database/user_accounts.php") || !is_readable("../../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to change admin user account password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../../lib/database/user_accounts.php";

        // Fetch the user account with user account id from the database
        $userAccount = fetch_user_account($database, null, $userAccountId, true);

        // Check if a user account has been found
        if (!empty($userAccount)) {
            // If the user account has been found, verify the password is correct and set authenticated variable
            // Password_verify function reference: Php.net. (2024). PHP: password_verify - Manual. [online] Available at: https://www.php.net/manual/en/function.password-verify.php [Accessed 16 May 2024].
            $authenticated = password_verify($oldPassword, $userAccount["password"]);
        } else {
            // If no user account has been found set the authenticated varaible to false
            $authenticated = false;
        }

        // Check if the user is authenticated
        if (!$authenticated) {
            // If failed throw exception
            throw new Exception("Incorrect old password, please check your credentials and try again.");
        }

        // Check if the new password and confirm new password match
        if (!($newPassword === $confirmNewPassword)) {
            // If failed validation throw exception
            throw new Exception("Your new password and confirmation password do not match, please check your credentials and try again.");
        }

        // Check if the new password is between 8 and 255 characters long
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($newPassword) < 8 || strlen($newPassword) > 255) {
            // If failed validation throw exception
            throw new Exception("Your new password must contain atleast 8 characters and must not exceed 255 characters. Please check your credentials and try again.");
        }

        // Change the password for the user account on the database
        $passwordChanged = change_user_account_password($database, null, $userAccountId, $newPassword, true);

        // Check if the password has been changed successfully
        if (!$passwordChanged) {
            // If failed throw exception
            throw new Exception("Failed to change your password. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Your password has successfully been changed!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_admin_user_account_password_error"] = $error->getMessage();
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