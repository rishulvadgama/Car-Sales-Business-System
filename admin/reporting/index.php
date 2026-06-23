<?php

// Start the PHP session
session_start();

// Check if the user is logged into the system as an admin
if (isset($_SESSION["logged_in"], $_SESSION["is_admin"], $_SESSION["username"], $_SESSION["user_account_id"])) {
    // If the user is an admin
    if ($_SESSION["is_admin"]) {
        // Fetch the admin username from the session variable
        $username = $_SESSION["username"];
    } else {
        // If the user is not an admin redirect them to the login page
        // Check if the login/index.php file exists and is readable
        if (file_exists("../login/index.php") && is_readable("../login/index.php")) {
            // Redirect the user to the login page
            header("Location: ../login/index.php");

            // Exit the script
            exit;
        }
        // If failed exit and display relevant error message
        exit("Unable to load page: Login");
    }
} else {
    // Check if the login/index.php file exists and is readable
    if (file_exists("../login/index.php") && is_readable("../login/index.php")) {
        // Redirect the user to the login page
        header("Location: ../login/index.php");

        // Exit the script
        exit;
    }

    // If failed exit and display relevant error message
    exit("Unable to load page: Login");
}

// Check if the db_connection.php file exists and is readable
if (file_exists("../../lib/database/db_connection.php") && is_readable("../../lib/database/db_connection.php")) {
    // Include the db_connection.php file
    include "../../lib/database/db_connection.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: db_connection.php");
}

// Check if the reporting.php file exists and is readable
if (file_exists("../../lib/database/reporting.php") && is_readable("../../lib/database/reporting.php")) {
    // Include the reporting.php file
    include "../../lib/database/reporting.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: reporting.php");
}

// Check if the formatting.php file exists and is readable
if (file_exists("../../lib/formatting.php") && is_readable("../../lib/formatting.php")) {
    // Include the formatting.php file
    include "../../lib/formatting.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: formatting.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>CarCulture Classics: Reporting</title>
</head>

<body class="bg-gray-100">
    <!-- Import JavaScript scripts -->
    <script src="../../lib/scripts/misc.js"></script>
    <script src="../../lib/scripts/cars.js"></script>

    <div class="bg-cyan-700 text-white p-4 w-full flex justify-between items-center">
        <!-- Burger menu button for mobile view only -->
        <div class="md:hidden">
            <button class="burger-menu text-white px-4 rounded-md flex items-center text-4xl" onclick="openMenu();">
                <i class="fas fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- Company logo in the banner of the website -->
        <picture>
            <source media="(max-width: 980px)" srcset="../../assets/white-transparent-logo.png">
            <img class="h-12" src="../../assets/left-white-transparent-logo.png" alt="Car Culture Classics Logo">
        </picture>

        <!-- Navigation bar for non mobile view only -->
        <div class="flex align-center">
            <ul class="hidden md:flex items-center space-x-6 font-bold px-4">
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../dashboard/index.php">Home</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../customers/index.php">Customers</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../suppliers/index.php">Suppliers</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../orders/index.php">Orders</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../reporting/index.php">Reporting</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../settings/index.php">Settings</a>
                </li>
            </ul>
            <!-- Logout button -->
            <div class="ml-4">
                <form action="../../lib/logout.php" method="POST">
                    <button name="logout_admin" type="submit" class="align-middle select-none font-sans font-bold text-center uppercase transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-white text-black hover:cursor-pointer active:opacity-[0.85] rounded-full">
                        LOGOUT
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile navigation bar -->
    <div id="mobile-nav" class="hidden md:hidden bg-cyan-700 text-white p-4">
        <ul class="space-y-2">
            <li>
                <a href="../dashboard/index.php" class="p-2 flex justify-center">Home</a>
            </li>
            <li>
                <a href="../customers/index.php" class="p-2 flex justify-center">Customers</a>
            </li>
            <li>
                <a href="../suppliers/index.php" class="p-2 flex justify-center">Suppliers</a>
            </li>
            <li>
                <a href="../orders/index.php" class="p-2 flex justify-center">Orders</a>
            </li>
            <li>
                <a href="../reporting/index.php" class="p-2 flex justify-center">Reporting</a>
            </li>
            <li>
                <a href="../settings/index.php" class="p-2 flex justify-center">Settings</a>
            </li>
        </ul>
    </div>

    <!-- Page body -->
    <div class="container mx-auto py-8">
        <div class="mb-8">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold">Reporting:</h2>
            </div>

            <hr class="mb-4 h-0.5 border-gray-400">

            <!-- Table showing all customer information -->
            <table class="w-full border-1 border-black border-opacity-100 border-solid text-center">
                <thead>
                    <tr class="bg-cyan-700 text-white">
                        <th class="border border-black px-4 py-2">Year</th>
                        <th class="border border-black px-4 py-2">No. Sales</th>
                        <th class="border border-black px-4 py-2">Profit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    // Fetch reports from the database
                    $reports = fetch_reports($database);

                    // Check if reports are empty
                    if (empty($reports)) {

                    ?>
                        <!-- If there are no reports in the system show message -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="8">

                                <p>There are no reports on the system!</p>
                            </td>
                        </tr>

                        <?php

                    } else {

                        // Loop through each report
                        foreach ($reports as $report) {

                        ?>
                            <!-- Insert a row into the table with the customer information -->
                            <tr class="bg-gray-100">
                                <td class="border border-black px-4 py-2"><?php echo $report["year"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $report["number_sales"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo format_to_currency($report["profit"]); ?></td>
                            </tr>
                        <?php

                        }

                        ?>
                </tbody>
            </table>

        <?php

                    }

        ?>

        </div>
    </div>

</body>

</html>