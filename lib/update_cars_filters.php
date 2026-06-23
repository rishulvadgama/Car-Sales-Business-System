<?php

/*
 * update_car_filters.php
 *
 * This PHP file is designed to be called from JavaScript to filter cars based on specified criteria.
 * It returns a list of cars in JSON format that match the provided filters, including manufacturer, model, fuel type,
 * and whether they are active or not.
 */

// Check if the filter cars button is clicked
if (isset($_POST["filter_cars_button"])) {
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

        // Check if only active cars filter is set
        if (isset($_POST["only_active_cars"])) {
            // Add the condition for active cars to the filter arguments
            $arg = "cars.status_id = 2";
            array_push($args, $arg);
        }

        // Check if manufacturer filter is set and is a valid identifier
        if (isset($_POST["manufacturer"]) && is_identifier_key($_POST["manufacturer"])) {
            // Add the condition for manufacturer to the filter arguments
            $arg = "cars.manufacturer_id=" . $_POST["manufacturer"];
            array_push($args, $arg);
        }

        // Check if model filter is set and is a valid identifier
        if (isset($_POST["model"]) && is_identifier_key($_POST["model"])) {
            // Add the condition for model to the filter arguments
            $arg = "cars.model_id=" . $_POST["model"];
            array_push($args, $arg);
        }

        // Check if fuel type filter is set and is a valid identifier
        if (isset($_POST["fuel_type"]) && is_identifier_key($_POST["fuel_type"])) {
            // Add the condition for fuel type to the filter arguments
            $arg = "cars.fuel_type_id=" . $_POST["fuel_type"];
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

        // Fetch cars from the database based on the filter criteria
        $cars = fetch_cars($database, null, $filterBy);

        // Output the filtered cars as JSON
        // Json Encode function reference: Php.net. (2024). PHP: json_encode - Manual. [online] Available at: https://www.php.net/manual/en/function.json-encode.php [Accessed 21 May 2024].
        echo json_encode($cars);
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
