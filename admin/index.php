<?php

/**
 * Admin End Redirect
 *
 * This script redirects users to the login page if they try to access the admin end of the webpage.
 * If the login file is not accessible, it displays an error message.
 */

// Check if the login/index.php file exists and is readable
if (!file_exists("login/index.php") || !is_readable("login/index.php")) {
    // Exit with error message displayed if it does not
    exit("This web page is unavailable, please try again later!");
}

// Redirect users to the login/index.php page
header("Location: login/index.php");

// Exit the script
exit;


?>