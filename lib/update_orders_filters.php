<?php

/*
 * update_order_filters.php
 *
 * This PHP file is designed to be called from JavaScript to filter orders based on specified criteria.
 * It returns a list of orders in JSON format that match the provided filters, including customer, manufacturer,
 * and order date range.
 */

// Check if the filter orders button is clicked
if (isset($_POST["filter_orders_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Validate that validation.php exists and is readable
        if (!file_exists("validation.php") || !is_readable("validation.php")) {
            throw new Exception;
        }

        // Include the validation functions
        include "validation.php";

        // Initialize an empty array to store filter arguments
        $args = [];

        // Check if customer filter is set and is a valid identifier
        if (isset($_POST["customer"]) && is_identifier_key($_POST["customer"])) {
            // Add the condition for customer to the filter arguments
            $arg = "customer_id=" . $_POST["customer"];
            array_push($args, $arg);
        }

        // Check if manufacturer filter is set and is a valid identifier
        if (isset($_POST["manufacturer"]) && is_identifier_key($_POST["manufacturer"])) {
            // Add the condition for manufacturer to the filter arguments
            $arg = "cars.manufacturer_id=" . $_POST["manufacturer"];
            array_push($args, $arg);
        }

        // Check if both minimum and maximum order dates are set and are valid dates
        if (isset($_POST["min_order_date"]) && is_date($_POST["min_order_date"]) && isset($_POST["max_order_date"]) && is_date($_POST["max_order_date"])) {
            // Add the condition for order date range to the filter arguments
            $arg = "order_date BETWEEN '" . $_POST["min_order_date"] . "' AND '" . $_POST["max_order_date"] . "'";
            array_push($args, $arg);
        } else if (isset($_POST["min_order_date"]) && is_date($_POST["min_order_date"])) {
            // If only minimum order date is set and valid, add condition for minimum to current date
            $arg = "order_date BETWEEN '" . $_POST["min_order_date"] . "' AND '" . date("Y-m-d") . "'";
            array_push($args, $arg);
        } else if (isset($_POST["max_order_date"]) && is_date($_POST["max_order_date"])) {
            // If only maximum order date is set and valid, add condition for maximum to current date
            $arg = "order_date BETWEEN '0000-00-00' AND '" . $_POST["max_order_date"] . "'";
            array_push($args, $arg);
        }

        // Combine all filter arguments using "AND" operator
        $filterBy = null;
        if (count($args) > 0) {
            // Implode function reference: Php.net. (2024). PHP: implode - Manual. [online] Available at: https://www.php.net/manual/en/function.implode.php [Accessed 16 May 2024].
            $filterBy = implode(" AND ", $args);
        }

        // Validate that db_connection.php exists and is readable
        if (!file_exists("database/db_connection.php") || !is_readable("database/db_connection.php")) {
            throw new Exception;
        }

        // Include the database connection script
        include "database/db_connection.php";

        // Validate that orders.php exists and is readable
        if (!file_exists("database/orders.php") || !is_readable("database/orders.php")) {
            throw new Exception;
        }

        // Include the script for handling order-related database operations
        include "database/orders.php";

        // Fetch orders from the database based on the filter criteria
        $orders = fetch_orders($database, null, $filterBy);

        // Output the filtered orders as JSON
        // Json Encode function reference: Php.net. (2024). PHP: json_encode - Manual. [online] Available at: https://www.php.net/manual/en/function.json-encode.php [Accessed 21 May 2024].
        echo json_encode($orders);
    } catch (Exception $error) {
        // If an error occurs during execution, output an error response as JSON
        $errorResponse = array(
            'error' => true,
        );

        // Json Encode function reference: Php.net. (2024). PHP: json_encode - Manual. [online] Available at: https://www.php.net/manual/en/function.json-encode.php [Accessed 21 May 2024].
        echo json_encode($errorResponse);
    }

    // Exit after processing the request
    exit;
}

// Redirect to the dashboard if it exists and is readable
if (file_exists("../web/dashboard/index.php") && is_readable("../web/dashboard/index.php")) {
    header("Location: ../web/dashboard/index.php");
    exit;
}

// If the dashboard cannot be loaded, exit with an error message
exit("Unable to load page: Dashboard");

?>
