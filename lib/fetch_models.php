<?php

/*
 * fetch_models.php
 *
 * This PHP file is responsible for outputting all of the models for a specific car manufacturer.
 * It is designed to be called from JavaScript using a POST request.
 */

// Check if the necessary POST parameters are set
if (isset($_POST["fetch_manufacturer_models"], $_POST["manufacturer"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Validate that validation.php exists and is readable
        if (!file_exists("validation.php") || !is_readable("validation.php")) {
            throw new Exception;
        }

        // Include the validation functions
        include "validation.php";

        // Extract the manufacturer ID from the POST parameters
        $manufacturerId = $_POST["manufacturer"];

        // Validate the manufacturer ID
        if (!is_identifier_key($manufacturerId)) {
            throw new Exception;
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

        // Fetch models for the specified manufacturer from the database
        $models = fetch_manufacturer_models($database, $manufacturerId);

        // Output the models as JSON
        // Json Encode function reference: Php.net. (2024). PHP: json_encode - Manual. [online] Available at: https://www.php.net/manual/en/function.json-encode.php [Accessed 21 May 2024].
        echo json_encode($models);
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
