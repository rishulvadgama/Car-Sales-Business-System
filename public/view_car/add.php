<?php

/**
 * Add a customer user account.
 *
 * This script processes the form submission to create a customer user account. It validates the input fields
 * such as first name, last name, phone number, email address, postal address, username, and password, and then
 * adds the customer and user account details to the database if validation passes.
 *
 * If an error occurs during the process, it rolls back any database changes and sets session variables to
 * display error messages and preserve form field values.
 *
 * @throws Exception If there is an error during the account creation process.
 */

// Start the PHP session
session_start();

// Check if the form submission for adding a customer user account has occurred
if (isset($_POST["add_customer_user_account_button"], $_POST["first_name"], $_POST["last_name"], $_POST["phone_number"], $_POST["email_address"], $_POST["postal_address"], $_POST["username"], $_POST["password"], $_POST["confirm_password"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $firstName = $_POST["first_name"];
        $lastName = $_POST["last_name"];
        $phoneNumber = $_POST["phone_number"];
        $emailAddress = $_POST["email_address"];
        $postalAddress = $_POST["postal_address"];
        $username = $_POST["username"];
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirm_password"];

        // Check to see if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to create account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include validation functions from the validation.php file
        include "../../lib/validation.php";

        // Validate first name
        // Check to see if the first name is longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($firstName) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, your first name cannot exceed 255 characters. Please shorten your first name and try again.");
        }
        // Check to see if the first name is a valid name and does not contain only white spaces
        if (!is_name($firstName) || only_whitespaces($firstName)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid first name. Names must contain only alphabetical characters and spaces.");
        }

        // Validate last name
        // Check to see if the last name is longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($lastName) > 255) {
            // If failed validation throw exception
            throw new Exception("Sorry, your last name cannot exceed 255 characters. Please shorten your first name and try again.");
        }
        // Check to see if the last name is a valid name and does not contain only white spaces
        if (!is_name($lastName) || only_whitespaces($lastName)) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid last name. Names must contain only alphabetical characters and spaces.");
        }

        // Check to see if the phone number is a valid phone number of UK format
        if (!is_phone_number($phoneNumber) && $phoneNumber) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid UK phone number. Phone numbers must start with '01', '02' or '07' and must be 11 digits long.");
        }

        // Check to see if the email address is a valid email address
        if (!is_email_address($emailAddress) && $emailAddress) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid email address. Email addresses should be in the format 'example@example.com' and must not exceed 255 characters.");
        }

        // Check to see if the postal address is a valid postal addresss
        if (!is_postal_address($postalAddress) && $postalAddress) {
            // If failed validation throw exception
            throw new Exception("Please enter a valid postal address. Postal addresses should only contain letters, numbers, and spaces and must not exceed 255 characters.");
        }

        // Check to see if the username is a valid username
        if (!is_username($username)) {
            // If failed validation throw exception
            throw new Exception("Sorry, your username must contain only alphabetical, numeric and underscore characters and cannot exceed 255 characters. Please check the username and try again.");
        }

        // Validate password
        // Checks to see if the password and confirm password match
        if (!($password === $confirmPassword)) {
            // If failed validation throw exception
            throw new Exception("Your password and confirmation password do not match, please check your credentials and try again.");
        }
        // Checks to see if the password contains atleast 8 characters and is no longer than 255 characters
        // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
        if (strlen($password) < 8 || strlen($password) > 255) {
            // If failed validation throw exception
            throw new Exception("Your password must contain at least 8 characters and must not exceed 255 characters. Please check your credentials and try again.");
        }

        // Check to see if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to create account. Please try again or contact your system administrator if this issue persists.");;
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check to see if the user_accounts.php file exists and is readable
        if (!file_exists("../../lib/database/user_accounts.php") || !is_readable("../../lib/database/user_accounts.php")) {
            // If failed throw exception
            throw new Exception("Failed to create account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the user_accounts.php file
        include "../../lib/database/user_accounts.php";

        // Check to see if the customers.php file exists and is readable
        if (!file_exists("../../lib/database/customers.php") || !is_readable("../../lib/database/customers.php")) {
            // If failed throw exception
            throw new Exception("Failed to create account. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the customers.php file
        include "../../lib/database/customers.php";

        // Check if the username already exists
        $usernameExists = check_username_exists($database, $username);

        // If the username already exists
        if ($usernameExists) {
            // If failed throw exception
            throw new Exception("Sorry, an account has been found with this username, please enter another username and try again.");
        }

        // Begin database transaction
        // PDO::beginTransaction function reference: Php.net. (2024). PHP: PDO::beginTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.begintransaction.php [Accessed 16 May 2024].
        $database->beginTransaction();

        // Add customer details to the database
        $customerAdded = add_customer($database, $firstName, $lastName, $phoneNumber, $emailAddress, $postalAddress);

        // Check to see if the customer has been added
        if (!$customerAdded) {
            // If failed throw exception
            throw new Exception("Failed to create account. Please try again or contact your system administrator if this issue persists.");
        }

        // Fetch the previously added customer from the database
        $customer = fetch_last_customer($database);

        // Check to see if the customer has been found
        if (empty($customer)) {
            // If failed throw exception
            throw new Exception("Failed to create account. Please try again or contact your system administrator if this issue persists.");
        }

        // Fetch the customer id from the customer
        $customerId = $customer["id"];

        // Add user account details to the database
        $userAccountAdded = add_user_account($database, $username, $password, $customerId);

        // Check to see if the user account has been added
        if (!$userAccountAdded) {
            // If failed throw exception
            throw new Exception("Failed to create account. Please try again or contact your system administrator if this issue persists.");
        }

        // Fetch the previously added user account from the database
        $userAccount = fetch_last_user_account($database);

        // Check to see if a user account has been found
        if (empty($userAccount)) {
            // If failed throw exception
            throw new Exception("Failed to create account. Please try again or contact your system administrator if this issue persists.");
        }

        // Fetch the user account id from the user account
        $userAccountId = $userAccount["id"];

        // Set session variables for the logged-in user
        $_SESSION["logged_in"] = true;
        $_SESSION["is_admin"] = false;
        $_SESSION["username"] = $username;
        $_SESSION["user_account_id"] = $userAccountId;
        $_SESSION["customer_id"] = $customerId;
        $_SESSION["customer_name"] = $firstName . " " . $lastName;

        // Commit the database transaction
        // PDO::commit function reference: Php.net. (2024). PHP: PDO::commit - Manual. [online] Available at: https://www.php.net/manual/en/pdo.commit.php [Accessed 16 May 2024].
        $database->commit();
    } catch (Exception $error) {

        // Check to see if the system is connected to a database and if it is currently in a transaction
        // PDO::inTransaction function reference: Php.net. (2024). PHP: PDO::inTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.intransaction.php [Accessed 16 May 2024].
        if (isset($database) && $database->inTransaction()) {
            // If it is then rollback any recent changes
            // PDO::rollback function reference: Php.net. (2024). PHP: PDO::rollBack - Manual. [online] Available at: https://www.php.net/manual/en/pdo.rollback.php [Accessed 16 May 2024].
            $database->rollBack();
        }

        // Set error message and preserve form field values in session variables
        $_SESSION["add_customer_user_account_error"] = $error->getMessage();
        $_SESSION["customer_first_name"] = $firstName;
        $_SESSION["customer_last_name"] = $lastName;
        $_SESSION["customer_phone_number"] = $phoneNumber;
        $_SESSION["customer_email_address"] = $emailAddress;
        $_SESSION["customer_postal_address"] = $postalAddress;
        $_SESSION["customer_user_account_username"] = $username;
    }
}

// Checks to see if the index.php file exists and is readable
if (!file_exists("index.php") || !is_readable("index.php")) {
    // Exit with error message displayed if it does not
    exit("Unable to load page: View Car");
}

// Redirect the user to the index.php page
header("Location: index.php");

// Exit the script
exit;

?>