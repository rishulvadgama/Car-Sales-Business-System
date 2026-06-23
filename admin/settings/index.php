<?php

// Start the PHP session
session_start();

// Check if the user is logged into the system as an admin
if (!isset($_SESSION["logged_in"], $_SESSION["is_admin"], $_SESSION["username"], $_SESSION["user_account_id"]) || !$_SESSION["is_admin"]) {
    // If failed redirect the user to the login page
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

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>CarCulture Classics: Settings</title>
</head>

<body class="bg-gray-100">
    <!-- Import javascript scripts -->
    <script src="../../lib/scripts/misc.js"></script>
    <script src="../../lib/scripts/settings.js"></script>

    <div class="bg-cyan-700 text-white p-4 w-full flex justify-between items-center">
        <!-- Burger menu button for mobile view only -->
        <div class="md:hidden">
            <button class="burger-menu text-white px-4 rounded-md flex items-center text-4xl" onclick="openMenu()">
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
                <h2 class="text-2xl font-bold">Settings:</h2>
            </div>

            <hr class="mb-4 h-0.5 border-gray-400">

            <table class="w-full border-1 border-black border-opacity-100 border-solid text-center">
                <tr class="text-black">
                    <td class="border border-black text-white px-4 py-2 bg-cyan-700">Change my password</td>
                    <td class="border border-black px-4 py-2">
                        <!-- Button to change current admin user password -->
                        <button class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="changePassword(); removeErrorMessage('change-password');">
                            CHANGE
                        </button>
                    </td>
                </tr>
                <tr class="text-black">
                    <td class="border border-black text-white px-4 py-2 bg-cyan-700">Manage admin user accounts</td>
                    <td class="border border-black px-4 py-2">
                        <!-- Button to open manage admin user accounts page -->
                        <button class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="window.location.href = 'user_accounts/admin/index.php'">
                            MANAGE
                        </button>
                    </td>
                </tr>
                <tr class="text-black">
                    <td class="border border-black text-white px-4 py-2 bg-cyan-700">Manage customer user accounts</td>
                    <td class="border border-black px-4 py-2">
                        <!-- Button to open manage customer user accounts page -->
                        <button class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="window.location.href = 'user_accounts/customer/index.php'">
                            MANAGE
                        </button>
                    </td>
                </tr>
                <tr class="text-black">
                    <td class="border border-black text-white px-4 py-2 bg-cyan-700">Manage manufacturers & models</td>
                    <td class="border border-black px-4 py-2">
                        <!-- Button to open manage manufacturers & models page -->
                        <button class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="window.location.href = 'manufacturers_models/index.php'">
                            MANAGE
                        </button>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Change Current Admin User Password Modal -->
    <div id="change-password" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('change-password')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Change my password</h2>
            <form action="user_accounts/change_password.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">Old Password *</label>
                    <input type="password" name="old_password" class="old-password w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter old password" autocomplete="FALSE" maxlength="255" required>
                </div>
                <div class="mb-4">
                    <label class="block text-black">New Password *</label>
                    <input type="password" name="new_password" class="new-password w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter new password" autocomplete="FALSE" maxlength="255" required>
                </div>
                <div class="mb-4">
                    <label class="block text-black">Confirm New Password *</label>
                    <input type="password" name="confirm_new_password" class="confirm-new-password w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Confirm new password" autocomplete="FALSE" maxlength="255" required>
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="change_password_button" type="submit" class="change-password-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Change</button>
            </form>
        </div>
    </div>

    <!-- Notification Modal -->
    <div id="notification" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class=" bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <h2 class="notification-message text-2xl font-bold mb-6 text-center"></h2>
            <button class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" onclick="hideElement('notification')">OK</button>
        </div>
    </div>

    <script>
        <?php

        // Check if the success notification session variable is set
        if (isset($_SESSION["show_success_notification"])) {

        ?>

            // Show notification to the user
            showNotification("<?php echo $_SESSION["show_success_notification"]; ?>");

        <?php
            // Check if changing the current admin user password has failed
        } else if (isset($_SESSION["edit_user_account_password"])) {

        ?>

            // Change the current admin user password
            changePassword();

            // Remove error message in the change current admin user password modal
            removeErrorMessage("change-password");

            // Show the error message in the change current admin user password modal
            showErrorMessage("change-password", "<?php echo $_SESSION["edit_user_account_password"]; ?>");

        <?php

        }

        // Unset the temp session variables for this page
        // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
        unset($_SESSION["show_success_notification"], $_SESSION["edit_user_account_password"]);

        ?>
    </script>
</body>

</html>