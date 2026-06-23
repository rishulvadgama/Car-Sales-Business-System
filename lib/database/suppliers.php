<?php

/*
 * suppliers.php
 *
 * This file manages interactions with the suppliers table in the database.
 * It includes functions to fetch, add, edit, and delete supplier data.
 * 
 */

/**
 * Fetches suppliers from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string|null $sortBy Optional sorting criteria.
 * @param string|null $filterBy Optional filtering criteria.
 * @return array Array of supplier data.
 */
function fetch_suppliers($database, $sortBy = null, $filterBy = null) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to fetch suppliers
        $sql = "SELECT * FROM suppliers";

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

        // Fetch supplier data
        $suppliers = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $suppliers;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Adds a new supplier to the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string $name The name of the supplier.
 * @param string $phoneNumber The phone number of the supplier.
 * @param string $emailAddress The email address of the supplier.
 * @param string $postalAddress The postal address of the supplier.
 * @return bool True if the supplier was added successfully, false otherwise.
 */
function add_supplier($database, $name, $phoneNumber, $emailAddress, $postalAddress) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to add a supplier
        $sql = "CALL add_supplier(:name, :phone_number, :email_address, :postal_address)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":name", $name);
        $statement->bindParam(":phone_number", $phoneNumber);
        $statement->bindParam(":email_address", $emailAddress);
        $statement->bindParam(":postal_address", $postalAddress);

        // Execute SQL statement
        $statement->execute();

        // Check if the supplier was added successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Edits an existing supplier in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $supplierId The ID of the supplier to edit.
 * @param string $name The new name of the supplier.
 * @param string $phoneNumber The new phone number of the supplier.
 * @param string $emailAddress The new email address of the supplier.
 * @param string $postalAddress The new postal address of the supplier.
 * @return bool True if the supplier was edited successfully, false otherwise.
 */
function edit_supplier($database, $supplierId, $name, $phoneNumber, $emailAddress, $postalAddress) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to edit a supplier
        $sql = "CALL edit_supplier(:supplier_id, :name, :phone_number, :email_address, :postal_address)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":name", $name);
        $statement->bindParam(":phone_number", $phoneNumber);
        $statement->bindParam(":email_address", $emailAddress);
        $statement->bindParam(":postal_address", $postalAddress);
        $statement->bindParam(":supplier_id", $supplierId);

        // Execute SQL statement
        $statement->execute();

        // Check if the supplier was edited successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Deletes a supplier from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $supplierId The ID of the supplier to delete.
 * @return bool True if the supplier was deleted successfully, false otherwise.
 */
function delete_supplier($database, $supplierId) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to delete a supplier
        $sql = "CALL delete_supplier(:supplier_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":supplier_id", $supplierId);

        // Execute SQL statement
        $statement->execute();

        // Check if the supplier was deleted successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

?>