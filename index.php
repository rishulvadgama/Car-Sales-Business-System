<?php

/**
 * Main Redirect
 *
 * This script determines whether to redirect users to the customer website or the admin portal
 * based on the presence of the "admin_portal" query parameter.
 * If the target page is not accessible, it displays an error message.
 */

// Default page location for redirection
$pageLocation = "public/dashboard/index.php";

// Check if the "admin_portal" query parameter is set
if (isset($_GET["admin_portal"])) {
    // Redirect to the admin login page if the query parameter is present
    $pageLocation = "admin/login/index.php";
}

// Check if the target page exists and is readable
if (!file_exists($pageLocation) || !is_readable($pageLocation)) {
    // Exit with error message displayed if it does not
    exit("This web page is unavailable, please try again later!");
}

// Redirect users to the determined page
header("Location: " . $pageLocation);

// Exit the script
exit;

?>