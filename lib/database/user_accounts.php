<?php

/*
 * user_accounts.php
 *
 * This file manages interactions with the user_accounts table in the database.
 * It includes functions to fetch, add, edit, and delete user_account data.
 * 
 */

/**
 * Fetches a user account from the database based on username or user account ID.
 *
 * @param PDO $database The PDO database connection.
 * @param string|null $username The username to search for.
 * @param int|null $userAccountId The ID of the user account to fetch.
 * @param bool $adminAccounts Flag to indicate if admin accounts should be included.
 * @return array Array of user account data.
 */
function fetch_user_account($database, $username = null, $userAccountId = null, $adminAccounts = false)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Initialize SQL query
        $sql = "";
        
        // Determine SQL query based on provided parameters
        if ($username) {
            $sql = "SELECT * FROM user_accounts WHERE is_admin = :is_admin AND username = :username LIMIT 1";
        } elseif ($userAccountId) {
            $sql = "SELECT * FROM user_accounts WHERE is_admin = :is_admin AND id = :user_account_id LIMIT 1";
        }

        // Set isAdmin flag
        $isAdmin = $adminAccounts ? 1 : 0;

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":is_admin", $isAdmin);
        if ($username) {
            $statement->bindParam(":username", $username);
        } elseif ($userAccountId) {
            $statement->bindParam(":user_account_id", $userAccountId);
        }

        // Execute SQL statement
        $statement->execute();

        // Fetch result
        $result = $statement->fetch(PDO::FETCH_ASSOC);

        return $result;
    } catch (PDOException) {
        // Do nothing
    }

    return [];
}

/**
 * Fetches the last user account from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param bool $adminAccounts Flag to indicate if admin accounts should be included.
 * @return array Array of user account data.
 */
function fetch_last_user_account($database, $adminAccounts = false) {
    try {
        // Initialize SQL query
        $sql = "SELECT * FROM user_accounts WHERE is_admin = :is_admin ORDER BY id DESC LIMIT 1";

        // Set isAdmin flag
        if ($adminAccounts) {
            $isAdmin = 1;
        } else {
            $isAdmin = 0;
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":is_admin", $isAdmin);

        // Execute SQL statement
        $statement->execute();

        // Fetch result
        $lastUserAccount = $statement->fetch();

        return $lastUserAccount;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Changes the password for a user account.
 *
 * @param PDO $database The PDO database connection.
 * @param string|null $username The username of the user account.
 * @param int|null $userAccountId The ID of the user account.
 * @param string $password The new password.
 * @param bool $adminAccounts Flag to indicate if admin accounts should be included.
 * @return bool True if the password was changed successfully, false otherwise.
 */
function change_user_account_password($database, $username = null, $userAccountId = null, $password, $adminAccounts = false)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Hash the password
        // Password hash function reference: Php.net. (2017). PHP: password_hash - Manual. [online] Available at: https://www.php.net/manual/en/function.password-hash.php [Accessed 21 May 2024].
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Initialize SQL query
        $sql = "";

        // Determine SQL query based on provided parameters
        if ($username) {
            $sql = "UPDATE user_accounts SET password = :password WHERE is_admin = :is_admin AND username = :username";
        } elseif ($userAccountId) {
            $sql = "UPDATE user_accounts SET password = :password WHERE is_admin = :is_admin AND id = :user_account_id";
        }

        // Set isAdmin flag
        if ($adminAccounts) {
            $isAdmin = 1;
        } else {
            $isAdmin = 0;
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":password", $hashedPassword);
        $statement->bindParam(":is_admin", $isAdmin);
        if ($username) {
            $statement->bindParam(":username", $username);
        } elseif ($userAccountId) {
            $statement->bindParam(":user_account_id", $userAccountId);
        }

        // Execute SQL statement
        $statement->execute();

        // Check if the password was changed successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Fetches all user accounts from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param bool $adminAccounts Flag to indicate if admin accounts should be included.
 * @return array Array of user account data.
 */
function fetch_all_user_accounts($database, $adminAccounts = false)
{   
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Determine SQL query based on provided parameters
        if ($adminAccounts) {
            $sql = "SELECT id, username FROM user_accounts WHERE is_admin = 1";
        } else {
            $sql = "
            SELECT 
                user_accounts.id, 
                user_accounts.customer_id, 
                user_accounts.username, 
                IF(user_accounts.customer_id IS NOT NULL, customers.first_name, NULL) AS first_name, 
                IF(user_accounts.customer_id IS NOT NULL, customers.last_name, NULL) AS last_name
            FROM 
                user_accounts 
                LEFT JOIN customers ON user_accounts.customer_id = customers.id
            WHERE is_admin = 0";
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Execute SQL statement
        $statement->execute();

        // Fetch result
        $userAccounts = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $userAccounts;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Checks if a username exists in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string $username The username to check.
 * @param bool $adminAccounts Flag to indicate if admin accounts should be included.
 * @return bool True if the username exists, false otherwise.
 */
function check_username_exists($database, $username, $adminAccounts = false)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Initialize SQL query
        $sql = "CALL check_username_exists(:username, :is_admin)";

        // Set isAdmin flag
        if ($adminAccounts) {
            $isAdmin = 1;
        } else {
            $isAdmin = 0;
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":username", $username);
        $statement->bindParam(":is_admin", $isAdmin);

        // Execute SQL statement
        $statement->execute();

        // Fetch result
        $usernameExists = $statement->fetch();

        // Check if the username exists
        if ($usernameExists["user_exists"] === 1) {
            return true;
        }

        return false;
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Checks if a customer exists in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $customerId The ID of the customer to check.
 * @return bool True if the customer exists, false otherwise.
 */
function check_customer_exists($database, $customerId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Initialize SQL query
        $sql = "CALL check_customer_exists(:customer_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":customer_id", $customerId);

        // Execute SQL statement
        $statement->execute();

        // Fetch result
        $customerExists = $statement->fetch();

        // Check if the customer exists
        if ($customerExists["customer_count"] === 1) {
            return true;
        }

        return false;
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Adds a new user account to the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string $username The username of the new user account.
 * @param string $password The password of the new user account.
 * @param int $customerId The ID of the customer associated with the user account.
 * @param bool $adminAccounts Flag to indicate if the user account is an admin account.
 * @return bool|string True if the user account was added successfully, false otherwise. Error message if an error occurred.
 */
function add_user_account($database, $username, $password, $customerId, $adminAccounts = false)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Initialize SQL query
        $sql = "CALL add_user_account(:username, :customer_id, :password, :is_admin)";

        // Set isAdmin flag
        if ($adminAccounts) {
            $isAdmin = 1;
        } else {
            $isAdmin = 0;
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":username", $username);
        $statement->bindParam(":customer_id", $customerId);
        $statement->bindParam(":password", $hashedPassword);
        $statement->bindParam(":is_admin", $isAdmin);

        // Execute SQL statement
        $statement->execute();

        // Check if the user account was added successfully
        if ($statement) {
            return true;
        }
    } catch (Exception $error) {
        return $error->getMessage();
    }

    return false;
}

/**
 * Edits an existing user account in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $userAccountId The ID of the user account to edit.
 * @param string $username The new username of the user account.
 * @param bool $adminAccounts Flag to indicate if the user account is an admin account.
 * @return bool True if the user account was edited successfully, false otherwise.
 */
function edit_user_account($database, $userAccountId, $username, $adminAccounts = false)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Initialize SQL query
        $sql = "CALL edit_user_account(:user_account_id, :username, :is_admin)";

        // Set isAdmin flag
        if ($adminAccounts) {
            $isAdmin = 1;
        } else {
            $isAdmin = 0;
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":user_account_id", $userAccountId);
        $statement->bindParam(":username", $username);
        $statement->bindParam(":is_admin", $isAdmin);

        // Execute SQL statement
        $statement->execute();

        // Check if the user account was edited successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Counts the number of admin user accounts in the database.
 *
 * @param PDO $database The PDO database connection.
 * @return int The number of admin user accounts.
 */
function count_admin_user_accounts($database)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Initialize SQL query
        $sql = "CALL count_admin_user_accounts()";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Execute SQL statement
        $statement->execute();

        // Fetch result
        $userAccountCount = $statement->fetch()["user_account_count"];

        return $userAccountCount;
    } catch (Exception) {
        // Do nothing
    }

    return 0;
}

/**
 * Deletes a user account from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $userAccountId The ID of the user account to delete.
 * @param bool $adminAccounts Flag to indicate if the user account is an admin account.
 * @return bool True if the user account was deleted successfully, false otherwise.
 */
function delete_user_account($database, $userAccountId, $adminAccounts = false)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Initialize SQL query
        $sql = "CALL delete_user_account(:user_account_id, :is_admin)";

        // Set isAdmin flag
        if ($adminAccounts) {
            $isAdmin = 1;
        } else {
            $isAdmin = 0;
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":user_account_id", $userAccountId);
        $statement->bindParam(":is_admin", $isAdmin);

        // Execute SQL statement
        $statement->execute();

        // Check if the user account was deleted successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Edits the customer associated with a user account.
 *
 * @param PDO $database The PDO database connection.
 * @param int $userAccountId The ID of the user account.
 * @param int|null $customerId The ID of the customer to associate with the user account.
 * @return bool True if the customer was edited successfully, false otherwise.
 */
function edit_customer_user_account_customer($database, $userAccountId, $customerId = null)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Initialize SQL query
        $sql = "CALL edit_customer_account_customer(:user_account_id, :customer_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":customer_id", $customerId);
        $statement->bindParam(":user_account_id", $userAccountId);

        // Execute SQL statement
        $statement->execute();

        // Check if the customer was edited successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

?>
