<?php

/**
 * Submit Customer User Account Login Request
 *
 * This script handles the submission of login credentials from the customer login form.
 * It validates the username and password, and if they are correct, it sets session variables
 * to indicate that the user is logged in and redirects them to the appropriate page.
 * If there are any errors, it sets session variables to display error messages and preserve
 * form field values.
 *
 * @throws Exception If there is an error during the login process.
 */

// Start the PHP session
session_start();

// Check if the login form has been submitted
if (isset($_POST["login_customer_user_account_button"], $_POST["username"], $_POST["password"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve username and password from the form
        $username = $_POST["username"];
        $password = $_POST["password"];

        // Check to see if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to login. Please try again or contact your system administrator if this issue persists.");
        }

        // Include validation functions from the validation.php file
        include "../../lib/validation.php";

        // Check to see if the username is a valid username
        if (!is_username($username)) {
            // If failed validation throw exception
            throw new Exception("Incorrect username and password combination.");
        }

        // Checks to see if the password contains atleast 8 characters and is no longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($password) < 8 || strlen($password) > 255) {
            // If failed validation throw exception
            throw new Exception("Incorrect username and password combination.");
        }

        // Check to see if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to login. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check to see if the user_accounts.php file exists and is readable
        if (!file_exists("../../lib/database/user_accounts.php") || !is_readable("../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to login. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../lib/database/user_accounts.php";

        // Check to see if the customers.php file exists and is readable
        if (!file_exists("../../lib/database/customers.php") || !is_readable("../../lib/database/customers.php")) {
            // If failed throw exception
            throw new Exception("Failed to login. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the customers.php file
        include "../../lib/database/customers.php";

        // Fetch user account based on username
        $userAccount = fetch_user_account($database, $username, null);

        // Check if user account has been found
        if (empty($userAccount)) {
            // If failed throw exception
            throw new Exception("Username and password combination do not match, please try again.");
        }

        // Verify password
        // Password_verify function reference: Php.net. (2024). PHP: password_verify - Manual. [online] Available at: https://www.php.net/manual/en/function.password-verify.php [Accessed 16 May 2024].
        $authenticated = password_verify($password, $userAccount["password"]);

        // Check if password is correct
        if (!$authenticated) {
            // If failed throw exception
            throw new Exception("Username and password combination do not match, please try again.");
        }

        // Fetch the customer associated with the user account
        $customer = fetch_customer($database, $userAccount["customer_id"]);

        // Set session variables for the logged-in user
        $_SESSION["logged_in"] = true;
        $_SESSION["is_admin"] = false;
        $_SESSION["username"] = $username;
        $_SESSION["user_account_id"] = $userAccount["id"];
        $_SESSION["customer_id"] = $userAccount["customer_id"];
        $_SESSION["customer_name"] = $customer["first_name"] . " " . $customer["last_name"];

    } catch (Exception $error) {
        // Set error message and preserve form field values in session variables
        $_SESSION["login_customer_user_account_error"] = $error->getMessage();
        $_SESSION["customer_user_account_username"] = $username;
    }
}

// Check to see if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // Exit with error message displayed if it does not 
    exit("Unable to load page: View Car");
}

// Redirect the user to the index.php page
header("Location: index.php");

// Exit the script
exit;


?>