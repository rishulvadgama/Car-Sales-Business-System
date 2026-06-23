<?php
/*
Description:
This page, "db_connection.php," establishes a connection to the database using PDO (PHP Data Objects). It sets up the necessary parameters such as the Data Source Name (DSN), database username, and password. Upon successful connection, it sets the error mode to ERRMODE_EXCEPTION to enable PDO to throw exceptions for errors encountered during database operations.
*/

// Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
try {
    // Define the Data Source Name (DSN) for the database connection.
    $dsn = "mysql:host=localhost:3306;dbname=car_culture_classics";
    
    // Specify the database username.
    $db_username = "root";
    
    // Specify the database password.
    $db_password = "password123!";

    // Establish a connection to the database using PDO.
    $database = new PDO($dsn, $db_username, $db_password);
    
    // Set the error mode to ERRMODE_EXCEPTION to enable PDO to throw exceptions for errors encountered during database operations.
    $database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (Exception $error) {
    // If an exception occurs during the connection process, display an error message and terminate execution.
    exit("Failed to connect to database");
}

?>