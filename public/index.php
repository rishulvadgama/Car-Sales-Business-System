<?php

/**
 * Public End Redirect
 *
 * This script redirects users to the cars page if they try to access the public end of the webpage.
 * If the dashboard file is not accessible, it displays an error message.
 */

// Check if the dashboard/index.php file exists and is readable
if (!file_exists("dashboard/index.php") || !is_readable("dashboard/index.php")) {
    // Exit with error message displayed if it does not
    exit("This web page is unavailable, please try again later!");
}

// Redirect users to the dashboard/index.php page
header("Location: dashboard/index.php");

// Exit the script
exit;


?>