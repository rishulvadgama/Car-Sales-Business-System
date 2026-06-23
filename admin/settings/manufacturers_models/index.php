<?php

// Start the PHP session
session_start();

// Check if the user is logged into the system as an admin
if (!isset($_SESSION["logged_in"], $_SESSION["is_admin"], $_SESSION["username"])) {
    // If failed redirect the user to the login page
    // Check if the login/index.php file exists and is readable
    if (file_exists("../login/index.php") && is_readable("../login/index.php")) {
        // Redirect the user to the login page
        header("Location: ../../login/index.php");

        // Exit the script
        exit;   
    }

    // If failed exit and display relevant error message
    exit("Unable to load page: Login");
}

// Check if the db_connection.php file exists and is readable
if (file_exists("../../../lib/database/db_connection.php") && is_readable("../../../lib/database/db_connection.php")) {
    // Include the db_connection.php file
    include "../../../lib/database/db_connection.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: db_connection.php");
}

// Check if the cars.php file exists and is readable
if (file_exists("../../../lib/database/cars.php") && is_readable("../../../lib/database/cars.php")) {
    // Include the cars.php file
    include "../../../lib/database/cars.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: cars.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>CarCulture Classics: Manage Manufacturers</title>
</head>

<body class="bg-gray-100">
    <!-- Import JavaScript scripts -->
    <script src="../../../lib/scripts/misc.js"></script>
    <script src="../../../lib/scripts/settings.js"></script>

    <div class="bg-cyan-700 text-white p-4 w-full flex justify-between items-center">
        <!-- Burger menu button for mobile view only -->
        <div class="md:hidden">
            <button class="burger-menu text-white px-4 rounded-md flex items-center text-4xl" onclick="openMenu();">
                <i class="fas fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- Company logo in the banner of the website -->
        <picture>   
            <source media="(max-width: 980px)" srcset="../../../assets/white-transparent-logo.png">
            <img class="h-12" src="../../../assets/left-white-transparent-logo.png" alt="Car Culture Classics Logo">
        </picture>

        <!-- Navigation bar for non mobile view only -->
        <div class="flex align-center">
            <ul class="hidden md:flex items-center space-x-6 font-bold px-4">
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../dashboard/index.php">Home</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../customers/index.php">Customers</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../suppliers/index.php">Suppliers</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../orders/index.php">Orders</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../reporting/index.php">Reporting</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../settings/index.php">Settings</a>
                </li>
            </ul>
            <!-- Logout button -->
            <div class="ml-4">
                <form action="../../../lib/logout.php" method="POST">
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
                <a href="../../dashboard/index.php" class="p-2 flex justify-center">Home</a>
            </li>
            <li>
                <a href="../../customers/index.php" class="p-2 flex justify-center">Customers</a>
            </li>
            <li>
                <a href="../../suppliers/index.php" class="p-2 flex justify-center">Suppliers</a>
            </li>
            <li>
                <a href="../../orders/index.php" class="p-2 flex justify-center">Orders</a>
            </li>
            <li>
                <a href="../../reporting/index.php" class="p-2 flex justify-center">Reporting</a>
            </li>
            <li>
                <a href="../../settings/index.php" class="p-2 flex justify-center">Settings</a>
            </li>
        </ul>
    </div>

    <!-- Page body -->
    <div class="container mx-auto py-8">
        <div class="mb-8">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold">Manufacturers:</h2>
            </div>

            <hr class="mb-4 h-0.5 border-gray-400">

            <!-- Table showing all manufacturer information -->
            <table class="w-full border-1 border-black border-opacity-100 border-solid text-center">
                <thead>
                    <tr class="bg-cyan-700 text-white">
                        <th class="border border-black px-4 py-2">ID</th>
                        <th class="border border-black px-4 py-2">Manufacturer</th>
                        <th class="border border-black px-4 py-2">Manage Models</th>
                        <th class="border border-black px-4 py-2">Edit</th>
                        <th class="border border-black px-4 py-2">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    // Fetch all manufacturers from the database
                    $manufacturers = fetch_manufacturers($database);

                    // Check if there are manufacturers on the system
                    if (empty($manufacturers)) {

                    ?>

                        <!-- If there are no manufacturers in the system show message and add manufacturer button -->
                        <tr class="bg-gray-100">    
                            <td class="border border-black px-4 py-4" colspan="5">

                                <p class="mb-4">There are no manufacturers on the system, why not add one!</p>
                                <button class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="addManufacturer(); removeErrorMessage('add-manufacturer');">
                                    ADD MANUFACTURER
                                </button>

                            </td>
                        </tr>

                        <?php

                    } else {
                        
                        // Loop through each manufacturer
                        foreach ($manufacturers as $manufacturer) {

                        ?>  
                            <!-- Insert a row into the table with the manufacturer information -->
                            <tr class="bg-gray-100">
                                <td class="border border-black px-4 py-2"><?php echo $manufacturer["id"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $manufacturer["manufacturer"]; ?></td>
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <form class="ml-4" action="manage_models/index.php" method="POST">
                                            <div class="flex">
                                                <input name="manufacturer_id" type="hidden" value="<?php echo $manufacturer["id"]; ?>" class="manufacturer-id">
                                                <input name="manufacturer" type="hidden" value="<?php echo $manufacturer["manufacturer"]; ?>" class="manufacturer">
                                                <input name="manage_manufacturer_models_button" type="submit" value="MANAGE" class="manage-manufacturer-models-button select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                                            </div>
                                        </form>
                                    </div>
                                </td>
                                <td class="border border-black px-4 py-2">
                                    <!-- Edit manufacturer button -->
                                    <div class="flex items-center justify-center">
                                        <button onclick="editManufacturer('<?php echo $manufacturer['id']; ?>', '<?php echo $manufacturer['manufacturer']; ?>', '<?php echo $manufacturer['manufacturer']; ?>'); removeErrorMessage('edit-manufacturer');"><i class="fas fa-pen"></i></button>
                                    </div>
                                </td>
                                <!-- Delete manufacturer button -->
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <button onclick="deleteManufacturer('<?php echo $manufacturer['id']; ?>'); removeErrorMessage('delete-manufacturer');"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php

                        }

                        ?>

                        <!-- Add manufacturer button -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="5">
                                <button class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="addManufacturer(); removeErrorMessage('add-manufacturer');">
                                    ADD MANUFACTURER
                                </button>
                            </td>
                        </tr>
                </tbody>
            </table>

        <?php
                    }
        ?>
        </div>
    </div>

    <!-- Add New Manufacturer Modal -->
    <div id="add-manufacturer" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('add-manufacturer')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Add Manufacturer</h2>
            <form action="add.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">Manufacturer *</label>
                    <input type="text" name="manufacturer" class="manufacturer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" pattern="[a-zA-Z ]+" placeholder="Enter manufacturer name" autocomplete="FALSE" maxlength="255" title="Names must contain only alpabetical characters and spaces and be no longer than 255 characters long." required>
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="add_manufacturer_button" type="submit" class="add-manufacturer-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
        </div>
    </div>

    <!-- Edit Existing Manufacturer Modal -->
    <div id="edit-manufacturer" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('edit-manufacturer')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Edit Manufacturer</h2>
            <form action="edit.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">Manufacturer *</label>
                    <input type="text" name="manufacturer" class="manufacturer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" pattern="[a-zA-Z ]+" placeholder="Enter manufacturer name" autocomplete="FALSE" maxlength="255" title="Names must contain only alpabetical characters and spaces and be no longer than 255 characters long." required>
                </div>
                <input name="previous_manufacturer" type="hidden" class="previous-manufacturer">
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="edit_manufacturer_button" type="submit" class="edit-manufacturer-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
        </div>
    </div>

    <!-- Delete Manufacturer Modal -->
    <div id="delete-manufacturer" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to remove this manufacturer?</h2>
            <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
            <div class="flex justify-center items-center">
                <div class="w-full pr-1.5">
                    <form action="delete.php" method="POST">
                        <button name="delete_manufacturer_button" type="submit" class="delete-manufacturer-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Yes</button>
                    </form>
                </div>
                <div class="w-full pl-1.5">
                    <button onclick="hideElement('delete-manufacturer')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
                </div>
            </div>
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
            // If adding a manufacturer fails
        } else if (isset($_SESSION["add_manufacturer_error"], $_SESSION["manufacturer_manufacturer"])) {

        ?>

            // Add manufacturer with pre populated fields from session
            addManufacturer("<?php echo $_SESSION["manufacturer_manufacturer"]; ?>");

            // Remove error message in the add manufacturer modal
            removeErrorMessage("add-manufacturer");

            // Show error message in add manufacturer modal from session
            showErrorMessage("add-manufacturer", "<?php echo $_SESSION["add_manufacturer_error"]; ?>");

        <?php
            // If editting a manufacturer fails
        } else if (isset($_SESSION["edit_manufacturer_error"], $_SESSION["manufacturer_id"], $_SESSION["manufacturer_manufacturer"], $_SESSION["manufacturer_previous_manufacturer"])) {

        ?>

            // Edit the manufacturer with pre populated fields from session
            editManufacturer("<?php echo $_SESSION["manufacturer_id"]; ?>", "<?php echo $_SESSION["manufacturer_manufacturer"]; ?>", "<?php echo $_SESSION["manufacturer_previous_manufacturer"]; ?>");

            // Remove error message in the edit manufacturer modal
            removeErrorMessage("edit-manufacturer");

            // Show error message in edit manufacturuer modal from session
            showErrorMessage("edit-manufacturer", "<?php echo $_SESSION["edit_manufacturer_error"]; ?>");

        <?php
        
            // If removing a manufacturer fails
        } else if (isset($_SESSION["delete_manufacturer_error"], $_SESSION["manufacturer_id"])) {

        ?>

            // Delete the manufacturer with pre populated fields from session
            deleteManufacturer("<?php echo $_SESSION["manufacturer_id"]; ?>");

            // Remove error message in the delete manufacturer modal
            removeErrorMessage("delete-manufacturer");

            // Show error message in delete manufacturer modal from session
            showErrorMessage("delete-manufacturer", "<?php echo $_SESSION["delete_manufacturer_error"]; ?>");

        <?php

        }

        // Unset all of the temp session variables for this page
        // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
        unset($_SESSION["show_success_notification"], $_SESSION["add_manufacturer_error"], $_SESSION["edit_manufacturer_error"], $_SESSION["delete_manufacturer_error"], $_SESSION["manufacturer_manufacturer"], $_SESSION["manufacturer_previous_manufacturer"], $_SESSION["manufacturer_id"]);

        ?>
    </script>
</body>

</html>