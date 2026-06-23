<?php

/*
 * logout.php
 *
 * This PHP file is responsible for logging out users by destroying their session.
 * After destroying the session, it redirects the user to the appropriate page based on whether
 * they logged out from the admin panel or the public dashboard.
 */

// Start the session
session_start();

// Destroy the session to log out the user
session_destroy();

// Default page location and name for redirection after logout
$pageLocation = "../public/dashboard/index.php";
$pageName = "Cars";

// Check if the logout request is coming from the admin panel
if (isset($_POST["logout_admin"])) {
    // If so, redirect to the admin login page after logout
    $pageLocation = "../admin/login/index.php";
    $pageName = "Admin Login";
}

// Validate that the target page exists and is readable
if (!file_exists($pageLocation) || !is_readable($pageLocation)) {
    // If the target page does not exist or is not readable, exit with an error message
    exit("Unable to load page: " . $pageName);
}

// Redirect the user to the appropriate page after logout
header("Location: " . $pageLocation);

// Exit the script
exit;

?>
