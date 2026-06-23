<?php

/*
 * update_expense_filters.php
 *
 * This PHP file is designed to be called from JavaScript to filter car expenses based on specified criteria.
 * It returns a list of expenses in JSON format that match the provided filters, including supplier and expense date range.
 */

// Check if the filter expenses button is clicked
if (isset($_POST["filter_expenses_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Validate that validation.php exists and is readable
        if (!file_exists("validation.php") || !is_readable("validation.php")) {
            throw new Exception;
        }

        // Include the validation functions
        include "validation.php";

        // Validate that the car ID is a valid identifier
        if (!is_identifier_key($_POST["filter_expenses_button"])) {
            // If not, exit
            exit;
        }

        // Extract the car ID from the POST data
        $carId = $_POST["filter_expenses_button"];

        // Initialize an empty array to store filter arguments
        $args = [];

        // Check if supplier filter is set and is a valid identifier
        if (isset($_POST["supplier"]) && is_identifier_key($_POST["supplier"])) {
            // Add the condition for supplier to the filter arguments
            $arg = "supplier_id=" . $_POST["supplier"];
            array_push($args, $arg);
        }

        // Check if both minimum and maximum expense dates are set and are valid dates
        if (isset($_POST["min_expense_date"]) && is_date($_POST["min_expense_date"]) && isset($_POST["max_expense_date"]) && is_date($_POST["max_expense_date"])) {
            // Add the condition for expense date range to the filter arguments
            $arg = "expense_date BETWEEN '" . $_POST["min_expense_date"] . "' AND '" . $_POST["max_expense_date"] . "'";
            array_push($args, $arg);
        } else if (isset($_POST["min_expense_date"]) && is_date($_POST["min_expense_date"])) {
            // If only minimum expense date is set and valid, add condition for minimum to current date
            $arg = "expense_date BETWEEN '" . $_POST["min_expense_date"] . "' AND '" . date("Y-m-d") . "'";
            array_push($args, $arg);
        } else if (isset($_POST["max_expense_date"]) && is_date($_POST["max_expense_date"])) {
            // If only maximum expense date is set and valid, add condition for maximum to current date
            $arg = "expense_date BETWEEN '0000-00-00' AND '" . $_POST["max_expense_date"] . "'";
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

        // Validate that cars.php exists and is readable
        if (!file_exists("database/cars.php") || !is_readable("database/cars.php")) {
            throw new Exception;
        }

        // Include the script for handling car-related database operations
        include "database/cars.php";

        // Fetch expenses from the database based on the filter criteria and car ID
        $expenses = fetch_expenses($database, null, $filterBy, $carId);

        // Output the filtered expenses as JSON
        // Json Encode function reference: Php.net. (2024). PHP: json_encode - Manual. [online] Available at: https://www.php.net/manual/en/function.json-encode.php [Accessed 21 May 2024].
        echo json_encode($expenses);
    } catch (Exception) {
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
