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

// Check if the customers.php file exists and is readable
if (file_exists("../../lib/database/customers.php") && is_readable("../../lib/database/customers.php")) {
    // Include the customers.php file
    include "../../lib/database/customers.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: customers.php");
}

// Reset customer filters if the form is submitted
if (isset($_POST["reset_customer_filters_button"])) {
    // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
    unset($_SESSION["customers_sort"], $_SESSION["customers_sort_by"], $_SESSION["customers_filter_by"], $_SESSION["customers_with_orders"], $_SESSION["customers_without_orders"]);
}

// Default sort option and corresponding SQL clause
$sort = "created-asc";
$sortBy = "customers.created_at ASC";

// Handle sorting of customer results
if (isset($_POST["sort_customers_button"], $_POST["sort"])) {
    $sort = $_POST["sort"];

    // Map sort options to SQL sorting clauses
    $sortMapping = [
        "customer-name-asc" => "customers.first_name ASC, customers.last_name ASC",
        "customer-name-desc" => "customers.first_name DESC, customers.last_name ASC",
        "created-asc" => "customers.created_at ASC",
        "created-desc" => "customers.created_at DESC"
    ];

    // Array_key_exists function reference: Php.net. (2024). PHP: array_key_exists - Manual. [online] Available at: https://www.php.net/manual/en/function.array-key-exists.php [Accessed 16 May 2024].
    if (array_key_exists($sort, $sortMapping)) {
        $sortBy = $sortMapping[$sort];
    }

    // Set session variables for sorting
    $_SESSION["customers_sort"] = $sort;
    $_SESSION["customers_sort_by"] = $sortBy;
} else if (isset($_SESSION["customers_sort"], $_SESSION["customers_sort_by"])) {
    // Use session variables if present
    $sort = $_SESSION["customers_sort"];
    $sortBy = $_SESSION["customers_sort_by"];
}

// Filtering options for customer results
$filterByWithOrders = true; // Show customers with orders
$filterByWithoutOrders = true; // Show customers without orders
$filterBy = null; // Initialize filter by clause

// Handle filtering of customer results
if (isset($_POST["filter_customers_button"])) {
    if (isset($_POST["with_orders"], $_POST["without_orders"])) {
        // No filtering needed if both options are selected
        $filterBy = null;
    } else if (isset($_POST["with_orders"])) {
        // Filter customers with orders
        $filterBy = "INNER JOIN orders ON customers.id = orders.customer_id";
        $filterByWithoutOrders = false;
    } else if (isset($_POST["without_orders"])) {
        // Filter customers without orders
        $filterBy = "LEFT JOIN orders ON customers.id = orders.customer_id WHERE orders.customer_id IS NULL";
        $filterByWithOrders = false;
    }

    // Set session variables for filtering
    $_SESSION["customers_filter_by"] = $filterBy;
    $_SESSION["customers_with_orders"] = $filterByWithOrders;
    $_SESSION["customers_without_orders"] = $filterByWithoutOrders;
} else if (isset($_SESSION["customers_filter_by"])) {
    // Use session variables if present
    $filterBy = $_SESSION["customers_filter_by"];
    $filterByWithOrders = isset($_SESSION["customers_with_orders"]) && $_SESSION["customers_with_orders"];
    $filterByWithoutOrders = isset($_SESSION["customers_without_orders"]) && $_SESSION["customers_without_orders"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>CarCulture Classics: Customers</title>
</head>

<body class="bg-gray-100">
    <!-- Import javascript scripts -->
    <script src="../../lib/scripts/misc.js"></script>
    <script src="../../lib/scripts/customers.js"></script>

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
                <h2 class="text-2xl font-bold">Customers:</h2>
                <div class="flex">
                    <!-- Form to sort results -->
                    <form action="index.php" method="POST">
                        <div class="flex">
                            <select name="sort" class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 mr-4">
                                <option value="customer-name-asc" <?php if ($sort == "customer-name-asc") echo "selected"; ?>>Customer Name A-Z</option>
                                <option value="customer-name-desc" <?php if ($sort == "customer-name-desc") echo "selected"; ?>>Customer Name Z-A</option>
                                <option value="created-asc" <?php if ($sort == "created-asc") echo "selected"; ?>>Added Old-New</option>
                                <option value="created-desc" <?php if ($sort == "created-desc") echo "selected"; ?>>Added New-Old</option>
                            </select>
                            <input name="sort_customers_button" type="submit" value="SORT" class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                        </div>
                    </form>
                    <!-- Button to open results filter -->
                    <div class="ml-4">
                        <button class="align-middle select-none font-sans font-bold text-center uppercase transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="openFilters();">
                            FILTERS
                        </button>
                    </div>
                    <!-- Form to reset all sort and filters on results -->
                    <form class="ml-4" action="index.php" method="POST">
                        <div class="flex">
                            <input name="reset_customer_filters_button" type="submit" value="RESET" class="reset-customer-filters-button select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                        </div>
                    </form>
                </div>
            </div>

            <hr class="mb-4 h-0.5 border-gray-400">

            <!-- Table showing all customer information -->
            <table class="w-full border-1 border-black border-opacity-100 border-solid text-center">
                <thead>
                    <tr class="bg-cyan-700 text-white">
                        <th class="border border-black px-4 py-2">ID</th>
                        <th class="border border-black px-4 py-2">First Name</th>
                        <th class="border border-black px-4 py-2">Last Name</th>
                        <th class="border border-black px-4 py-2">Phone</th>
                        <th class="border border-black px-4 py-2">Email</th>
                        <th class="border border-black px-4 py-2">Address</th>
                        <th class="border border-black px-4 py-2">Edit</th>
                        <th class="border border-black px-4 py-2">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    // Fetch customers from the database, with sort and filter clauses
                    $customers = fetch_customers($database, $sortBy, $filterBy);

                    // Check if customers are empty
                    if (empty($customers)) {

                    ?>
                        <!-- If there are no customers in the system show message and add customer button -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="8">

                                <p>There are no customers on the system, why not add one!</p>
                                <button onclick="addCustomer(); removeErrorMessage('add-customer');" class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                                    ADD CUSTOMER
                                </button>

                            </td>
                        </tr>

                        <?php

                    } else {

                        // Loop through each customer
                        foreach ($customers as $customer) {

                        ?>
                            <!-- Insert a row into the table with the customer information -->
                            <tr class="bg-gray-100">
                                <td class="border border-black px-4 py-2"><?php echo $customer["id"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $customer["first_name"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $customer["last_name"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $customer["phone_number"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $customer["email_address"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $customer["postal_address"]; ?></td>
                                <td class="border border-black px-4 py-2">
                                    <!-- Edit customer button -->
                                    <div class="flex items-center justify-center">
                                        <button onclick="editCustomer('<?php echo $customer['id']; ?>', '<?php echo $customer['first_name']; ?>', '<?php echo $customer['last_name']; ?>', '<?php echo $customer['phone_number']; ?>', '<?php echo $customer['email_address']; ?>', '<?php echo $customer['postal_address']; ?>'); removeErrorMessage('edit-customer');"><i class="fas fa-pen"></i></button>
                                    </div>
                                </td>
                                <!-- Delete customer button -->
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <button onclick="deleteCustomer('<?php echo $customer['id']; ?>'); removeErrorMessage('delete-customer');"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php

                        }

                        ?>

                        <!-- Add customer button -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="8">
                                <button onclick="addCustomer(); removeErrorMessage('add-customer');" class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                                    ADD CUSTOMER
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

    <!-- Filter customers modal -->
    <div id="filter-customers" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('filter-customers')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Filter Customers</h2>
            <form action="index.php" method="POST" enctype="multipart/form-data" onsubmit="return validateFilterForm();">
                <div class="mb-4 flex justify-between">
                    <label class="block text-black">Show Customers with Orders: </label>
                    <input type="checkbox" name="with_orders" class="with-orders px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" <?php if ($filterByWithOrders) echo "checked"; ?>>
                </div>
                <div class="mb-4 flex justify-between">
                    <label class="block text-black">Show Customers without Orders: </label>
                    <input type="checkbox" name="without_orders" class="without-orders px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" <?php if ($filterByWithoutOrders) echo "checked"; ?>>
                </div>
                <div class="mb-4">
                    <p class="filter-error hidden text-red-500 text-sm mb-4 text-center">Must ensure that atleast one option is checked!</p>
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="filter_customers_button" type="submit" class="filter-customers-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
        </div>
    </div>

    <!-- Add New Customer Modal -->
    <div id="add-customer" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('add-customer')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Add Customer</h2>
            <form action="add.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">First Name *</label>
                    <input type="text" name="first_name" class="first-name w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z ]+" placeholder="Enter first name" autocomplete="FALSE" maxlength="255" title="Names must contain only alpabetical characters and spaces and be no longer than 255 characters long." required>
                </div>
                <div class="mb-4">
                    <label class="block text-black">Last Name *</label>
                    <input type="text" name="last_name" class="last-name w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z ]+" placeholder="Enter last name" maxlength="255" title="Names must contain only alpabetical characters and spaces and be no longer than 255 characters long." required>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Phone Number</label>
                    <input type="tel" name="phone_number" class="phone-number w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" pattern="^(01|02|07)\d{9}$" placeholder="Enter phone number" title="Phone numbers must start with '01', '02' or '07' and must be 11 digits long.">
                </div>
                <div class="mb-6">
                    <label class="block text-black">Email Address</label>
                    <input type="email" name="email_address" class="email-address w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter email address" maxlength="255" title="Email addresses should be in the format 'example@example.com' and must not exceed 255 characters.">
                </div>
                <div class="mb-6">
                    <label class="block text-black">Address</label>
                    <input type="text" name="postal_address" class="postal-address w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z0-9\s]+" placeholder="Enter address" maxlength="255" title="Postal addresses should only contain letters, numbers, and spaces and must not exceed 255 characters.">
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="add_customer_button" type="submit" class="add-customer-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
        </div>
    </div>

    <!-- Edit Customer Modal -->
    <div id="edit-customer" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('edit-customer')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Edit Customer</h2>
            <form action="edit.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">First Name *</label>
                    <input type="text" name="first_name" class="first-name w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z ]+" placeholder="Enter first name" autocomplete="FALSE" maxlength="255" title="Names must contain only alpabetical characters and spaces and be no longer than 255 characters long." required>
                </div>
                <div class="mb-4">
                    <label class="block text-black">Last Name *</label>
                    <input type="text" name="last_name" class="last-name w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z ]+" placeholder="Enter last name" maxlength="255" title="Names must contain only alpabetical characters and spaces and be no longer than 255 characters long." required>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Phone Number</label>
                    <input type="tel" name="phone_number" class="phone-number w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" pattern="^(01|02|07)\d{9}$" placeholder="Enter phone number" title="Phone numbers must start with '01', '02' or '07' and must be 11 digits long.">
                </div>
                <div class="mb-6">
                    <label class="block text-black">Email Address</label>
                    <input type="email" name="email_address" class="email-address w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter email address" maxlength="255" title="Email addresses should be in the format 'example@example.com' and must not exceed 255 characters.">
                </div>
                <div class="mb-6">
                    <label class="block text-black">Address</label>
                    <input type="text" name="postal_address" class="postal-address w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z0-9\s]+" placeholder="Enter address" maxlength="255" title="Postal addresses should only contain letters, numbers, and spaces and must not exceed 255 characters.">
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="edit_customer_button" type="submit" class="edit-customer-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Save</button>
            </form>
        </div>
    </div>

    <!-- Delete Customer Modal -->
    <div id="delete-customer" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to remove this customer?</h2>
            <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
            <div class="flex justify-center items-center">
                <div class="w-full pr-1.5">
                    <form action="delete.php" method="POST">
                        <button name="delete_customer_button" type="submit" class="delete-customer-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Yes</button>
                    </form>
                </div>
                <div class="w-full pl-1.5">
                    <button onclick="hideElement('delete-customer')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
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
            // If adding a customer fails
        } else if (isset($_SESSION["add_customer_error"], $_SESSION["customer_first_name"], $_SESSION["customer_last_name"], $_SESSION["customer_phone_number"], $_SESSION["customer_email_address"], $_SESSION["customer_postal_address"])) {

        ?>

            // Add a customer with pre populated fields from session
            addCustomer("<?php echo $_SESSION["customer_first_name"]; ?>", "<?php echo $_SESSION["customer_last_name"]; ?>", "<?php echo $_SESSION["customer_phone_number"]; ?>", "<?php echo $_SESSION["customer_email_address"]; ?>", "<?php echo $_SESSION["customer_postal_address"]; ?>", );

            // Remove error message in the add customer modal
            removeErrorMessage("add-customer");

            // Show error message in the add customer modal from session
            showErrorMessage("add-customer", "<?php echo $_SESSION["add_customer_error"]; ?>");

        <?php
            // If editting a customer fails
        } else if (isset($_SESSION["edit_customer_error"], $_SESSION["customer_id"], $_SESSION["customer_first_name"], $_SESSION["customer_last_name"], $_SESSION["customer_phone_number"], $_SESSION["customer_email_address"], $_SESSION["customer_postal_address"])) {

        ?>

            // Edit a customer with pre populated field from session
            editCustomer("<?php echo $_SESSION["customer_id"]; ?>", "<?php echo $_SESSION["customer_first_name"]; ?>", "<?php echo $_SESSION["customer_last_name"]; ?>", "<?php echo $_SESSION["customer_phone_number"]; ?>", "<?php echo $_SESSION["customer_email_address"]; ?>", "<?php echo $_SESSION["customer_postal_address"]; ?>", );

            // Remove error message in the edit customer modal
            removeErrorMessage("edit-customer");

            // Show error message in edit customer modal from session
            showErrorMessage("edit-customer", "<?php echo $_SESSION["edit_customer_error"]; ?>");

        <?php
            // If removing a customer fails
        } else if (isset($_SESSION["delete_customer_error"], $_SESSION["customer_id"])) {

        ?>

            // Delete a customer with pre populated fields from session
            deleteCustomer("<?php echo $_SESSION["customer_id"]; ?>");

            // Remove error message in the delete customer modal
            removeErrorMessage("delete-customer");

            // Show error message in delete customer modal from session
            showErrorMessage("delete-customer", "<?php echo $_SESSION["delete_customer_error"]; ?>");

        <?php

        }

        // Unset all of the temp session variables for this page
        // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
        unset($_SESSION["show_success_notification"], $_SESSION["add_customer_error"], $_SESSION["edit_customer_error"], $_SESSION["delete_customer_error"], $_SESSION["customer_id"], $_SESSION["customer_first_name"], $_SESSION["customer_last_name"], $_SESSION["customer_phone_number"], $_SESSION["customer_email_address"], $_SESSION["customer_postal_address"]);

        ?>
    </script>
</body>

</html>