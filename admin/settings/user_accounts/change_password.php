<?php

/**
 * Edit an current admin user account password.
 *
 * This script processes the form submission to edit the current admin user account password. It validates the input fields
 * such user account id and password, and then
 * updates the current admin user account details on the database if validation passes.
 *
 * If an error occurs during the process, it sets session variables to
 * display error messages and preserve form field values.
 *
 * @throws Exception If there is an error during the account update process.
 */

// Start the PHP session
session_start();

// Check if the change password form has been submitted
if (isset($_POST["change_password_button"], $_POST["old_password"], $_POST["new_password"], $_POST["confirm_new_password"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $oldPassword = $_POST["old_password"];
        $newPassword = $_POST["new_password"];
        $confirmNewPassword = $_POST["confirm_new_password"];

        // Retrieve user account id from session
        $userAccountId = $_SESSION["user_account_id"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to change your password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";

        // Check if the user account id is a valid identifier key
        if (!is_identifier_key($userAccountId)) {
            // If failed validation throw exception
            throw new Exception("Failed to change your password. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to change your password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";

        // Check if the user_accounts.php file exists and is readable
        if (!file_exists("../../../lib/database/user_accounts.php") || !is_readable("../../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to change your password. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../../lib/database/user_accounts.php";

        // Fetch the admin user account with the user account it from the database
        $userAccount = fetch_user_account($database, null, $userAccountId, true);

        // Check if an account has been found
        if (!empty($userAccount)) {
            // If an account has been found

            // Check if the password is correct and set the authenticated varaible
            // Password_verify function reference: Php.net. (2024). PHP: password_verify - Manual. [online] Available at: https://www.php.net/manual/en/function.password-verify.php [Accessed 16 May 2024].
            $authenticated = password_verify($oldPassword, $userAccount["password"]);
        } else {
            // If an account has not been found set the authenticated variable as false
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

        // Change the current admin user account password
        $passwordChanged = change_user_account_password($database, null, $userAccountId, $newPassword, true);

        // Check if the current admin user account password has been changed successfully
        if (!$passwordChanged) {
            // If failed throw exception
            throw new Exception("Failed to change your password. Please try again or contact your system administrator if this issue persists.");
        }

        // Set success notification
        $_SESSION["show_success_notification"] = "Your password has successfully been changed!";
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["edit_user_account_password"] = $error->getMessage();
    }
}

// Check if the settings/index.php file exists and is readable
if (!file_exists("../index.php") || !is_readable("../index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Settings");
}

// Redirect the user to the settings page
header("Location: ../index.php");

// Exit the script
exit;

?>
