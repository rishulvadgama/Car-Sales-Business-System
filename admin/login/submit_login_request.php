<?php

/**
 * Submit Admin User Account Login Request
 *
 * This script handles the submission of login credentials from the admin login form.
 * It validates the username and password, and if they are correct, it sets session variables
 * to indicate that the user is logged in and redirects them to the appropriate page.
 * If there are any errors, it sets session variables to display error messages and preserve
 * form field values.
 *
 * @throws Exception If there is an error during the login process.
 */

// Start the PHP session
session_start();

// Check to see if the login form has been submitted correctly
if (isset($_POST["login_button"], $_POST["username"], $_POST["password"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $username = $_POST["username"];
        $password = $_POST["password"];

        // Check to see if validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to login. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../lib/validation.php";

        // Check if the username is no longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($username) > 255) {
            // If failed validation throw exception
            throw new Exception("The username and password combination does not match, please try again.");
        }

        // Check if the passwrod is no longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($password) > 255) {
            // If failed validation throw exception
            throw new Exception("The username and password combination does not match, please try again.");
        }

        // Check to see if the db_connection.php file exists and is readable:
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // Throw an exception if the file does not exists or is not readable:
            throw new Exception("Failed to login. Please try again or contact your system administrator if this issue persists.");
        }

        // Import the db_connection.php file:
        include "../../lib/database/db_connection.php";

        // Check to see if the user_accounts.php file exists and is readable:
        if (!file_exists("../../lib/database/user_accounts.php") || !is_readable("../../lib/database/user_accounts.php")) {
            // Throw an exception if the file does not exist or is not readable:
            throw new Exception("Failed to login. Please try again or contact your system administrator if this issue persists.");
        }

        // Import the user_accounts.php file:
        include "../../lib/database/user_accounts.php";

        // Fetch the user acccount from the username
        $userAccount = fetch_user_account($database, $username, null, true);

        // Check if a user account has been found with that username
        if (empty($userAccount)) {
            // If failed throw exception
            throw new Exception("The username and password combination does not match, please try again.");
        }

        // Verify the password matches the one stored
        // Password_verify function reference: Php.net. (2024). PHP: password_verify - Manual. [online] Available at: https://www.php.net/manual/en/function.password-verify.php [Accessed 16 May 2024].
        $authenticated = password_verify($password, $userAccount["password"]);

        // Check if the password is correct
        if (!$authenticated) {
            // If failed throw exception
            throw new Exception("The username and password combination does not match, please try again.");
        }
        
        // Set session variables for the logged-in user
        $_SESSION["logged_in"] = true;
        $_SESSION["is_admin"] = true;
        $_SESSION["username"] = $username;
        $_SESSION["user_account_id"] = $userAccount["id"];

        // Check if the dashboard/index.php file exists and is readable
        if (!file_exists("../dashboard/index.php") || !is_readable("../dashboard/index.php")) {
            // If failed exit and display relevant error message
            exit("Unable to load page Dashboard");
        }

        // Redirect the user to the dashboard page
        header("Location: ../dashboard/index.php");

        // Exit the script
        exit;
    } catch (Exception $error) {
        // Store error message in session
        $_SESSION["admin_login_error"] = $error->getMessage();

        if (isset($username)) {
            $_SESSION["admin_login_username"] = $username;
        }
    }
}

// Check if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Login");
}

// Redirect the user to the login page
header("Location: index.php");

// Exit the script
exit;

?>
