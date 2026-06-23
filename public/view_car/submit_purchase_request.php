<?php

/**
 * Submit Purchase Request
 *
 * This script handles the submission of a purchase request for a car by a logged-in customer.
 * It validates the request, creates an order, updates the car's status, and sets session variables
 * to display success notifications or error messages.
 *
 * @throws Exception If there is an error during the purchase process.
 */

// Start the PHP session
session_start();

// Check if the form submission for purchasing a car has occurred
if (isset($_POST["submit_purchase_request_button"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Get the car ID from the form
        $carId = $_POST["submit_purchase_request_button"];

        // Check if the customer is logged in
        if (!isset($_SESSION["customer_id"])) {
            // If failed throw exception
            throw new Exception("You must be logged in to purchase a car, please login and try again!");
        }

        // Get the customer ID from the session
        $customerId = $_SESSION["customer_id"];

        // Check to see if the validation.php file exists and is readable
        if (!file_exists("../../lib/validation.php") || !is_readable("../../lib/validation.php")) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include validation functions from the validation.php file
        include "../../lib/validation.php";

        // Check to see if the car id and customer id are valid identifier keys
        if (!is_identifier_key($carId) || !is_identifier_key($customerId)) {
            // If failed validation throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Check to see if the db_connection.php file exists and is readable
        if (!file_exists("../../lib/database/db_connection.php") || !is_readable("../../lib/database/db_connection.php")) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../lib/database/db_connection.php";

        // Check to see if the orders.php file exists and is readable
        if (!file_exists("../../lib/database/orders.php") || !is_readable("../../lib/database/orders.php")) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the orders.php file
        include "../../lib/database/orders.php";

        // Check to see if the cars.php file exists and is readable
        if (!file_exists("../../lib/database/cars.php") || !is_readable("../../lib/database/cars.php")) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../lib/database/cars.php";

        // Begin database transaction
        // PDO::beginTransaction function reference: Php.net. (2024). PHP: PDO::beginTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.begintransaction.php [Accessed 16 May 2024].
        $database->beginTransaction();

        // Get the todays date
        $orderDate = date('Y-m-d');

        // Create the order
        $orderAdded = add_order($database, $orderDate, $customerId, $carId);

        // Check to see if the order has been created
        if (!$orderAdded) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Fetch car details
        $car = fetch_cars($database, null, null, $carId)[0];

        // Check to see if the car has been found
        if (empty($car)) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Get the final sale price from the car details
        $finalSalePrice = $car["target_sale_price"];

        // Change the car's status and add final sale price
        $carEdited = edit_car_status($database, $carId, 3, $finalSalePrice);

        // If the car has been editted successfully
        if (!$carEdited) {
            // If failed throw exception
            throw new Exception("Failed to create order. Please try again or contact your system administrator if this issue persists.");
        }

        // Commit the database transaction
        // PDO::commit function reference: Php.net. (2024). PHP: PDO::commit - Manual. [online] Available at: https://www.php.net/manual/en/pdo.commit.php [Accessed 16 May 2024].
        $database->commit();

        // Set success notification message
        $_SESSION["show_success_notification"] = "Your order has been processed, thank you for your purchase, we will be in contact soon!";
    } catch (Exception $error) {
        // Check to see if the system is connected to a database and if it is currently in a transaction
        // PDO::inTransaction function reference: Php.net. (2024). PHP: PDO::inTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.intransaction.php [Accessed 16 May 2024].
        if (isset($database) && $database->inTransaction()) {
            // If it is then rollback any recent changes
            // PDO::rollback function reference: Php.net. (2024). PHP: PDO::rollBack - Manual. [online] Available at: https://www.php.net/manual/en/pdo.rollback.php [Accessed 16 May 2024].
            $database->rollBack();
        }

        // Set error message
        $_SESSION["purchase_car_error"] = $error->getMessage();

        // Check to see if the index.php file exists and is readable
        if (!file_exists("index.php") || !is_readable("index.php")) {
            // Exit with error message displayed if it does not
            exit("Unable to load page: View Car");
        }

        // Redirect the user to the index.php page
        header("Location: index.php");

        // Exit the script
        exit;
    }
}

// Check to see if the dashboard/index.php file exists and is readable
if (!file_exists("../dashboard/index.php") || !is_readable("../dashboard/index.php")) {
    // Exit with error message displayed if it does not
    exit("Unable to load page: ../dashboard/index.php");
}

// Redirect the user to the dashboard/index.php page
header("Location: ../dashboard/index.php");

// Exit the script
exit;

?>