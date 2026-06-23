<?php

/*
File: delete.php
Description: This file handles the deletion of a car from the system. It validates the car ID submitted via POST request and checks if the car has any existing orders. If no orders exist, the car is deleted from the database. Error messages are stored in the session for display on the user interface. After processing, the user is redirected to the view_car or dashboard page depending on result.
*/

// Start the PHP session
session_start();

// Set the redirect location
$redirectLocation = "../../dashboard/index.php";

// Check if the form to delete a car has been submitted
if (isset($_POST["delete_car_button"], $_POST["profile_picture"])) {
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Retrieve form data
        $carId = $_POST["delete_car_button"];
        $profilePicture = $_POST["profile_picture"];

        // Check if the validation.php file exists and is readable
        if (!file_exists("../../../lib/validation.php") || !is_readable("../../../lib/validation.php")) {
            // If failed
            // Set the redirect location to the view_car page
            $redirectLocation = "../index.php";
            // Throw exception
            throw new Exception("Failed to delete car. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the validation.php file
        include "../../../lib/validation.php";

        // Check if the car id is a valid identifier key
        if (!is_identifier_key($carId)) {
            // If failed
            // Set the redirect location to the view_car page
            $redirectLocation = "../index.php";
            // Throw exception
            throw new Exception("Failed to delete car. Please try again or contact your system administrator if this issue persists.");
        }

        // Check if the db_connection.php file exists and is readable
        if (!file_exists("../../../lib/database/db_connection.php") || !is_readable("../../../lib/database/db_connection.php")) {
            // If failed
            // Set the redirect location to the view_car page
            $redirectLocation = "../index.php";
            // Throw exception
            throw new Exception("Failed to delete car. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the db_connection.php file
        include "../../../lib/database/db_connection.php";

        // Check if the cars.php file exists and is readable
        if (!file_exists("../../../lib/database/cars.php") || !is_readable("../../../lib/database/cars.php")) {
            // If failed
            // Set the redirect location to the view car page
            $redirectLocation = "../index.php";
            // Throw exception
            throw new Exception("Failed to delete car. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the cars.php file
        include "../../../lib/database/cars.php";

        // Check if the orders.php file exists and is readable
        if (!file_exists("../../../lib/database/orders.php") || !is_readable("../../../lib/database/orders.php")) {
            // If failed
            // Set the redirect location to the view car page
            $redirectLocation = "../index.php";
            // Throw exception
            throw new Exception("Failed to delete car. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the orders.php file
        include "../../../lib/database/orders.php";

        // Check if the file_handling.php file exists and is readable
        if (!file_exists("../../../lib/image_handling.php") || !is_readable("../../../lib/image_handling.php")) {
            // If failed
            // Set the redirect location to the view car page
            $redirectLocation = "../index.php";
            // Throw exception
            throw new Exception("Failed to delete car. Please try again or contact your system administrator if this issue persists.");
        }

        // Include the image_handling.php file
        include "../../../lib/image_handling.php";

        // Start the database transaction
        // PDO::beginTransaction function reference: Php.net. (2024). PHP: PDO::beginTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.begintransaction.php [Accessed 16 May 2024].
        $database->beginTransaction();

        // Check if the car belongs to an order in the database
        $orders = fetch_car_orders($database, $carId);

        // If the car belongs to an order
        // Count function reference: Php.net. (2024). PHP: count - Manual. [online] Available at: https://www.php.net/manual/en/function.count.php [Accessed 16 May 2024].
        if (count($orders) > 0) {
            // Set the redirect location to the view car page
            $redirectLocation = "../index.php";
            // Throw exception, becasue a car cannot be deleted if it is associated with an order in the system
            throw new Exception("Unable to delete car. This car has existing orders in the system. Please delete the orders associated with this car before attempting to delete the car.");
        }

        // Delete the cars expenses from the database
        $expensesDeleted = delete_car_expenses($database, $carId);

        // Check if the cars expense have been deleted successfully
        if (!$expensesDeleted) {
            // If failed
            // Set the redirect location to the view car page
            $redirectLocation = "../index.php";
            // Throw exception
            throw new Exception("Failed to delete car. Please try again or contact your system administrator if this issue persists.");
        }

        // Delete the car from the database
        $carDeleted = delete_car($database, $carId);

        // Check if the car has been deleted successfully
        if (!$carDeleted) {
            // If failed throw exception
            throw new Exception("Failed to delete car. Please try again or contact your system administrator if this issue persists.");
        }

        // Delete the car image from the web server
        $imageDeleted = delete_image("../../../assets/car_profile_pictures/", $profilePicture);

        // Commit the changes to the database
        // PDO::commit function reference: Php.net. (2024). PHP: PDO::commit - Manual. [online] Available at: https://www.php.net/manual/en/pdo.commit.php [Accessed 16 May 2024].
        $database->commit();
        
        // Set success notification
        $_SESSION["show_success_notification"] = "Car has been deleted successfully!"; 
    } catch (Exception $error) {
        // If the database exists and is in a transaction
        // PDO::inTransaction function reference: Php.net. (2024). PHP: PDO::inTransaction - Manual. [online] Available at: https://www.php.net/manual/en/pdo.intransaction.php [Accessed 16 May 2024].
        if (isset($database) && $database->inTransaction()) {
            // Roll back recent changes in database transaction
            // PDO::rollback function reference: Php.net. (2024). PHP: PDO::rollBack - Manual. [online] Available at: https://www.php.net/manual/en/pdo.rollback.php [Accessed 16 May 2024].
            $database->rollBack();
        }

        // Store error message in session
        $_SESSION["delete_car_error"] = $error->getMessage();
    } 
}

// Check if the redirect location exists and is readable
if (!file_exists($redirectLocation) || !is_readable($redirectLocation)) {
    // If failed exit and display relevant error message
    exit("Unable to load page: Dashboard or View Car");
}

// Redirect to the redirect location
header("Location: " . $redirectLocation);

// Exit the script
exit;

?>