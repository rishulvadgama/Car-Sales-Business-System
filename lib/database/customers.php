<?php

/*
 * customers.php
 *
 * This file manages interactions with the customers table in the database.
 * It includes functions to fetch, add, edit, and delete customer data.
 * 
 */

/**
 * Fetches customers from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string|null $sortBy Optional sorting criteria.
 * @param string|null $filterBy Optional filtering criteria.
 * @return array Array of customer data.
 */
function fetch_customers($database, $sortBy = null, $filterBy = null) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to fetch customers
        $sql = "SELECT DISTINCT * FROM customers";

        // Append optional filter criteria to SQL query
        if ($filterBy !== null) {
            $sql .= " " . $filterBy;
        }

        // Append optional sorting criteria to SQL query
        if ($sortBy !== null) {
            $sql .= " ORDER BY " . $sortBy;
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Execute SQL statement
        $statement->execute();

        // Fetch customer data
        $customers = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $customers;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Fetches the last customer from the database.
 *
 * @param PDO $database The PDO database connection.
 * @return mixed|array The last customer data.
 */
function fetch_last_customer($database) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to fetch the last customer
        $sql = "SELECT * FROM customers ORDER BY id DESC LIMIT 1";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Execute SQL statement
        $statement->execute();

        // Fetch the last customer data
        $lastCustomer = $statement->fetch();

        return $lastCustomer;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Fetches a specific customer from the database by ID.
 *
 * @param PDO $database The PDO database connection.
 * @param int $customerId The ID of the customer to fetch.
 * @return mixed|array The customer data.
 */
function fetch_customer($database, $customerId) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to fetch the customer by ID
        $sql = "SELECT * FROM customers WHERE id = :customer_id LIMIT 1";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":customer_id", $customerId);

        // Execute SQL statement
        $statement->execute();

        // Fetch the customer data
        $customer = $statement->fetch();

        return $customer;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Fetches customers who do not have a user account.
 *
 * @param PDO $database The PDO database connection.
 * @return array Array of customer data without user accounts.
 */
function fetch_customers_without_user_account($database) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to fetch customers without user accounts
        $sql = "SELECT customers.id, customers.first_name, customers.last_name FROM customers LEFT JOIN user_accounts ON customers.id = user_accounts.customer_id WHERE user_accounts.customer_id IS NULL";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Execute SQL statement
        $statement->execute();

        // Fetch customer data without user accounts
        $customers = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $customers;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Adds a new customer to the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string $firstName The first name of the customer.
 * @param string $lastName The last name of the customer.
 * @param string $phoneNumber The phone number of the customer.
 * @param string $emailAddress The email address of the customer.
 * @param string $postalAddress The postal address of the customer.
 * @return bool True if the customer was added successfully, false otherwise.
 */
function add_customer($database, $firstName, $lastName, $phoneNumber, $emailAddress, $postalAddress) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to add a customer
        $sql = "CALL add_customer(:first_name, :last_name, :phone_number, :email_address, :postal_address)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":first_name", $firstName);
        $statement->bindParam(":last_name", $lastName);
        $statement->bindParam(":phone_number", $phoneNumber);
        $statement->bindParam(":email_address", $emailAddress);
        $statement->bindParam(":postal_address", $postalAddress);

        // Execute SQL statement
        $statement->execute();

        // Check if the customer was added successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Edits an existing customer in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $customerId The ID of the customer to edit.
 * @param string $firstName The new first name of the customer.
 * @param string $lastName The new last name of the customer.
 * @param string $phoneNumber The new phone number of the customer.
 * @param string $emailAddress The new email address of the customer.
 * @param string $postalAddress The new postal address of the customer.
 * @return bool True if the customer was edited successfully, false otherwise.
 */
function edit_customer($database, $customerId, $firstName, $lastName, $phoneNumber, $emailAddress, $postalAddress) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to edit a customer
        $sql = "CALL edit_customer(:customer_id, :first_name, :last_name, :phone_number, :email_address, :postal_address)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":customer_id", $customerId);
        $statement->bindParam(":first_name", $firstName);
        $statement->bindParam(":last_name", $lastName);
        $statement->bindParam(":phone_number", $phoneNumber);
        $statement->bindParam(":email_address", $emailAddress);
        $statement->bindParam(":postal_address", $postalAddress);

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

/**
 * Deletes a customer from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $customerId The ID of the customer to delete.
 * @return bool True if the customer was deleted successfully, false otherwise.
 */
function delete_customer($database, $customerId) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to delete a customer
        $sql = "CALL delete_customer(:customer_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":customer_id", $customerId);

        // Execute SQL statement
        $statement->execute();

        // Check if the customer was deleted successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

?>