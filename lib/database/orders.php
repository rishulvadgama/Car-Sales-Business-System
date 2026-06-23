<?php

/*
 * orders.php
 *
 * This file manages interactions with the orders table in the database.
 * It includes functions to fetch, add, edit, and delete order data.
 * 
 */

/**
 * Fetches orders from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string|null $sortBy Optional sorting criteria.
 * @param string|null $filterBy Optional filtering criteria.
 * @return array Array of order data.
 */
function fetch_orders($database, $sortBy = null, $filterBy = null) {
    try {
        // Construct SQL query to fetch orders
        $sql = "SELECT orders.id, orders.order_date, customers.id AS customer_id, customers.first_name, customers.last_name, manufacturers.id as manufacturer_id, manufacturers.manufacturer, models.model, cars.id AS car_id, cars.registration_number, cars.final_sale_price FROM orders INNER JOIN customers ON orders.customer_id = customers.id INNER JOIN cars ON orders.car_id = cars.id INNER JOIN manufacturers ON cars.manufacturer_id = manufacturers.id INNER JOIN models ON cars.model_id = models.id";

        // Append optional filter criteria to SQL query
        if ($filterBy) {
            $sql .= " WHERE " . $filterBy;
        }

        // Append optional sorting criteria to SQL query
        if ($sortBy) {
            $sql .= " ORDER BY " . $sortBy;
        }

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Execute SQL statement
        $statement->execute();

        // Fetch order data
        $orders = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $orders;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Fetches orders associated with a specific car from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $carId The ID of the car.
 * @return array Array of order data associated with the car.
 */
function fetch_car_orders($database, $carId) {
    try {
        // Construct SQL query to fetch orders associated with a car
        $sql = "CALL fetch_car_orders(:car_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":car_id", $carId);

        // Execute SQL statement
        $statement->execute();

        // Fetch order data associated with the car
        $order = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $order;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Fetches orders associated with a specific customer from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $customerId The ID of the customer.
 * @return array Array of order data associated with the customer.
 */
function fetch_customer_orders($database, $customerId) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to fetch orders associated with a customer
        $sql = "CALL fetch_customer_orders(:customer_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":customer_id", $customerId);

        // Execute SQL statement
        $statement->execute();

        // Fetch order data associated with the customer
        $order = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $order;
    } catch (Exception) {
        // Do nothing
    }

    return [];
}

/**
 * Adds a new order to the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string $orderDate The date of the order.
 * @param int $customerId The ID of the customer.
 * @param int $carId The ID of the car.
 * @return bool True if the order was added successfully, false otherwise.
 */
function add_order($database, $orderDate, $customerId, $carId) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to add an order
        $sql = "CALL add_order(:order_date, :customer_id, :car_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":order_date", $orderDate);
        $statement->bindParam(":customer_id", $customerId);
        $statement->bindParam(":car_id", $carId);

        // Execute SQL statement
        $statement->execute();

        // Check if the order was added successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Edits an existing order in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $orderId The ID of the order to edit.
 * @param string $orderDate The new date of the order.
 * @param int $customerId The new ID of the customer.
 * @param int $carId The new ID of the car.
 * @return bool True if the order was edited successfully, false otherwise.
 */
function edit_order($database, $orderId, $orderDate, $customerId, $carId) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to edit an order
        $sql = "CALL edit_order(:order_id, :order_date, :customer_id, :car_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":order_id", $orderId);
        $statement->bindParam(":order_date", $orderDate);
        $statement->bindParam(":customer_id", $customerId);
        $statement->bindParam(":car_id", $carId);

        // Execute SQL statement
        $statement->execute();

        // Check if the order was edited successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

/**
 * Deletes an order from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $orderId The ID of the order to delete.
 * @return bool True if the order was deleted successfully, false otherwise.
 */
function delete_order($database, $orderId) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct SQL query to delete an order
        $sql = "CALL delete_order(:order_id)";

        // Prepare SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters
        $statement->bindParam(":order_id", $orderId);

        // Execute SQL statement
        $statement->execute();

        // Check if the order was deleted successfully
        if ($statement) {
            return true;
        }
    } catch (Exception) {
        // Do nothing
    }

    return false;
}

?>