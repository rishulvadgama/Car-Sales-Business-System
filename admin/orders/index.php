<?php

// Start PHP session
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

// Check if the orders.php file exists and is readable
if (file_exists("../../lib/database/orders.php") && is_readable("../../lib/database/orders.php")) {
    // Include the orders.php file
    include "../../lib/database/orders.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: orders.php");
}

// Check if the customers.php file exists and is readable
if (file_exists("../../lib/database/customers.php") && is_readable("../../lib/database/customers.php")) {
    // Include the customers.php file
    include "../../lib/database/customers.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: customers.php");
}

// Check if the cars.php file exists and is readable
if (file_exists("../../lib/database/cars.php") && is_readable("../../lib/database/cars.php")) {
    // Include the cars.php file
    include "../../lib/database/cars.php";
} else {
    // If failed exit and display relvant error message
    exit("Unable to load dependency file: cars.php");
}

// Check if the formatting.php file exists and is readable
if (file_exists("../../lib/formatting.php") && is_readable("../../lib/formatting.php")) {
    // Include the formatting.php file
    include "../../lib/formatting.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: formatting.php");
}

// Reset order filters if the form is submitted
if (isset($_POST["reset_orders_filters_button"])) {
    // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
    unset($_SESSION["orders_sort"], $_SESSION["orders_sort_by"], $_SESSION["orders_filter_by"], $_SESSION["orders_customers_filter"], $_SESSION["orders_manufacturers_filter"], $_SESSION["orders_min_date_filter"], $_SESSION["orders_max_date_filter"]);
}

// Default sort option and corresponding SQL clause
$sort = "created-asc";
$sortBy = "orders.created_at ASC";

// Handle sorting of order results
if (isset($_POST["sort_orders_button"], $_POST["sort"])) {
    $sort = $_POST["sort"];

    // Map sort options to SQL sorting clauses
    $sortMapping = [
        "order-date-asc" => "orders.order_date ASC",
        "order-date-desc" => "orders.order_date DESC",
        "total-price-asc" => "cars.final_sale_price ASC",
        "total-price-desc" => "cars.final_sale_price DESC",
        "created-asc" => "orders.created_at ASC",
        "created-desc" => "orders.created_at DESC"
    ];

    // Array_key_exists function reference: Php.net. (2024). PHP: array_key_exists - Manual. [online] Available at: https://www.php.net/manual/en/function.array-key-exists.php [Accessed 16 May 2024].
    if (array_key_exists($sort, $sortMapping)) {
        $sortBy = $sortMapping[$sort];
    }

    // Set session variables for sorting
    $_SESSION["orders_sort"] = $sort;
    $_SESSION["orders_sort_by"] = $sortBy;
} else if (isset($_SESSION["orders_sort"], $_SESSION["orders_sort_by"])) {
    // Use session variables if present
    $sort = $_SESSION["orders_sort"];
    $sortBy = $_SESSION["orders_sort_by"];
}

// Filtering options for order results
$filterBy = null;
$customersFilter = null;
$manufacturersFilter = null;
$minDateFilter = null;
$maxDateFilter = null;

// Handle filtering of orders
if (isset($_POST["filter_orders_button"])) {
    $filters = [];

    // Handle customer filter
    if (isset($_POST["customer"]) && $_POST["customer"] !== "any") {
        $filter = "customer_id = " . $_POST["customer"];

        array_push($filters, $filter);
    }

    // Handle manufacturer filter
    if (isset($_POST["manufacturer"]) && $_POST["manufacturer"] !== "any") {
        $filter = "manufacturers.id = " . $_POST["manufacturer"];

        array_push($filters, $filter);
    }

    // Handle date range filter
    if (isset($_POST["min_date"]) && $_POST["min_date"] && isset($_POST["max_date"]) && $_POST["max_date"]) {
        $filter = "orders.order_date BETWEEN '" . $_POST["min_date"] . "' AND '" . $_POST["max_date"] . "'";

        array_push($filters, $filter);
    } else if (isset($_POST["min_date"]) && $_POST["min_date"]) {
        $filter = "orders.order_date BETWEEN '" . $_POST["min_date"] . "' AND '" . date("Y-m-d") . "'";

        array_push($filters, $filter);
    } else if (isset($_POST["max_date"]) && $_POST["max_date"]) {
        $filter = "orders.order_date BETWEEN '0000-00-00' AND '" . $_POST["max_date"] . "'";

        array_push($filters, $filter);
    }

    // Construct filter by clause
    if (!empty($filters)) {
        // Implode function reference: Php.net. (2024). PHP: implode - Manual. [online] Available at: https://www.php.net/manual/en/function.implode.php [Accessed 16 May 2024].
        $filterBy = implode(" AND ", $filters);
    }

    // Set session variables for filtering
    $_SESSION["orders_filter_by"] = $filterBy;
    $_SESSION["orders_customer_filter"] = $customersFilter;
    $_SESSION["orders_manufacturers_filter"] = $manufacturersFilter;
    $_SESSION["orders_min_date_filter"] = $minDateFilter;
    $_SESSION["orders_max_date_filter"] = $maxDateFilter;
} else if (isset($_SESSION["orders_filter_by"])) {
    // Use session variables if present
    $filterBy = $_SESSION["orders_filter_by"];

    if (isset($_SESSION["orders_customer_filter"])) {
        $customersFilter = $_SESSION["orders_customer_filter"];
    }

    if (isset($_SESSION["orders_manufacturers_filter"])) {
        $manufacturersFilter = $_SESSION["orders_manufacturers_filter"];
    }

    if (isset($_SESSION["orders_min_date_filter"])) {
        $minDateFilter = $_SESSION["orders_min_date_filter"];
    }

    if (isset($_SESSION["orders_max_date_filter"])) {
        $minDateFilter = $_SESSION["orders_max_date_filter"];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>CarCulture Classics: Orders</title>
</head>

<body class="bg-gray-100">
    <!-- Import JavaScript scripts -->
    <script src="../../lib/scripts/misc.js"></script>
    <script src="../../lib/scripts/orders.js"></script>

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
                <h2 class="text-2xl font-bold">Orders:</h2>
                <div class="flex">
                    <!-- Form to sort results -->
                    <form action="index.php" method="POST">
                        <div class="flex">
                            <select name="sort" class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 mr-4">
                                <option value="order-date-asc" <?php if ($sort == "order-date-asc") echo "selected"; ?>>Order Date Old-New</option>
                                <option value="order-date-desc" <?php if ($sort == "order-date-desc") echo "selected"; ?>>Order Date New-Old</option>
                                <option value="total-price-asc" <?php if ($sort == "total-price-asc") echo "selected"; ?>>Total Price Low-High</option>
                                <option value="total-price-desc" <?php if ($sort == "total-price-desc") echo "selected"; ?>>Total Price High-Low</option>
                                <option value="created-asc" <?php if ($sort == "created-asc") echo "selected"; ?>>Added Old-New</option>
                                <option value="created-desc" <?php if ($sort == "created-desc") echo "selected"; ?>>Added New-Old</option>
                            </select>
                            <input name="sort_orders_button" type="submit" value="SORT" class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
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
                            <input name="reset_orders_filters_button" type="submit" value="RESET" class="reset-orders-filters-button select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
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
                        <th class="border border-black px-4 py-2">Date</th>
                        <th class="border border-black px-4 py-2">Customer</th>
                        <th class="border border-black px-4 py-2">Car</th>
                        <th class="border border-black px-4 py-2">Total Price</th>
                        <th class="border border-black px-4 py-2">Edit</th>
                        <th class="border border-black px-4 py-2">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    // Fetch orders from the database, with sort and filter clauses
                    $orders = fetch_orders($database, $sortBy, $filterBy);

                    // Check if orders is empty
                    if (empty($orders)) {

                    ?>

                        <!-- If there are no orders in the system show message and add order button -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="7">

                                <p>There are no orders on the system, why not add one!</p>
                                <button onclick="addOrder(); removeErrorMessage('add-order');" class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                                    CREATE ORDER
                                </button>

                            </td>
                        </tr>

                        <?php

                    } else {
                        
                        // Declare a list to store all order dates
                        $orderDates = [];   

                        // Loop through each order
                        foreach ($orders as $order) {

                            // Append to the orderDates list with the order date
                            array_push($orderDates, $order["order_date"]);

                        ?>  
                            <!-- Insert a row into the table with the order information -->
                            <tr class="bg-gray-100">
                                <td class="border border-black px-4 py-2"><?php echo $order["id"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $order["order_date"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $order["first_name"] . " " . $order["last_name"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $order["manufacturer"] . " " . $order["model"] . ": " . $order["registration_number"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo format_to_currency($order["final_sale_price"]); ?></td>
                                <td class="border border-black px-4 py-2">
                                    <!-- Edit order button -->
                                    <div class="flex items-center justify-center">
                                        <button onclick="editOrder('<?php echo $order['id']; ?>', '<?php echo $order['order_date']; ?>', '<?php echo $order['customer_id']; ?>', '<?php echo $order['car_id']; ?>', '<?php echo $order['car_id'] . ': ' . $order['manufacturer'] . ' ' . $order['model'] . ' (' . $order['registration_number'] . ')'; ?>', '<?php echo $order['final_sale_price']; ?>'); removeErrorMessage('edit-order');"><i class="fas fa-pen"></i></button>
                                    </div>
                                </td>
                                <!-- Delete order button -->
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <button onclick="deleteOrder('<?php echo $order['id']; ?>', '<?php echo $order['car_id']; ?>'); removeErrorMessage('delete-order');"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php

                        }

                        ?>

                        <!-- Add order button -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="7">

                                <button onclick="addOrder(); removeErrorMessage('add-order');" class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                                    CREATE ORDER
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

    <!-- Filter orders -->
    <div id="filter-orders" class="hidden fixed inset-0 overflow-y-auto justify-center bg-black bg-opacity-60 p-8 items-center">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8 overflow-y-auto scrollbar-hidden h-fit">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('filter-orders')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Filter Orders</h2>
            <form class="mb-4" action="index.php" method="POST" enctype="multipart/form-data" onsubmit="return validateFilterForm()">
                <div class="mb-4">
                    <label class="block text-black">Customer</label>
                    <select name="customer" class="customer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="updateFilterInputs('../../lib/update_orders_filters.php', false, true, true, true);">
                        <?php

                        // Fetch all orders without any filters or sorting of results
                        $allOrders = fetch_orders($database);

                        // Check if there are orders in the system
                        if (empty($allOrders)) {

                        ?>

                            <!-- Display message in input field to inform user of no customer to choose from -->
                            <option value="" disabled selected>No customers to choose from</option>

                        <?php

                        } else {

                        ?>

                            <!-- Provide input to filter by any customer -->
                            <option value="any" selected>Any Customer</option>

                            <?php

                            // Loop through each order
                            foreach ($allOrders as $order) {

                                // If the customer has been chosen previously to filter by itself
                                if (isset($_POST["customer"]) && $_POST["customer"] == $order["customer_id"]) {

                            ?>

                                    <!-- Create the option for the customer that is selected already -->
                                    <option value="<?php echo $order["customer_id"]; ?>" selected><?php echo $order["customer_id"] . ": " . $order["first_name"] . " " . $order["last_name"]; ?></option>

                                <?php

                                } else {

                                ?>

                                    <!-- Create an option for the customer -->
                                    <option value="<?php echo $order["customer_id"]; ?>"><?php echo $order["customer_id"] . ": " . $order["first_name"] . " " . $order["last_name"]; ?></option>

                        <?php

                                }
                            }
                        }

                        ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-black">Manufacturers</label>
                    <select name="manufacturer" class="manufacturer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="updateFilterInputs('../../lib/update_orders_filters.php', true, false, true, true);">
                        <?php

                        // Check if there are orders in the system
                        if (empty($orders)) {

                        ?>

                            <!-- Display message in input field to inform user of no manufacturer to choose from -->
                            <option value="" disabled selected>No manufacturers to choose from</option>

                        <?php

                        } else {

                        ?>

                            <!-- Provide input to filter by any manufacturer -->
                            <option value="any" selected>Any Manufacturer</option>

                            <?php

                            // Loop through each order
                            foreach ($orders as $order) {
                                // If the manufacturer has been chosen previously to filter by itself
                                if (isset($_POST["manufacturer"]) && $_POST["manufacturer"] == $order["manufacturer_id"]) {

                            ?>
                                    
                                    <!-- Create the option for the manufacturer that is selected already -->
                                    <option value="<?php echo $order["manufacturer_id"]; ?>" selected><?php echo $order["manufacturer"]; ?></option>

                                <?php

                                } else {

                                ?>
                                    
                                    <!-- Create an option for the manufacturer -->
                                    <option value="<?php echo $order["manufacturer_id"]; ?>"><?php echo $order["manufacturer"]; ?></option>

                        <?php

                                }
                            }
                        }

                        ?>
                    </select>
                </div>

                <?php

                // Set the default min and max date
                $minDate = "0000-00-00";
                $maxDate = date('Y-m-d');

                // Check if order dates is set
                if (isset($orderDates)) {
                    // Set the minDate variable to the lowest date in the list of order dates
                    $minDate = min($orderDates);
                    // Set the maxDate variable to the highest date in the list of order dates
                    $maxDate = max($orderDates);
                }

                ?>

                <div class="mb-4">
                    <label class="block text-black">Min Date</label>
                    <input type="date" name="min_order_date" class="min-order-date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" min="<?php echo $minDate; ?>" max="<?php echo $maxDate; ?>" value="<?php if (isset($_POST["min_order_date"])) echo $_POST["min_order_date"]; ?>" onchange="updateFilterInputs('../../lib/update_orders_filters.php', true, true, false, true);">
                </div>
                <div class="mb-4">
                    <label class="block text-black">Max Date</label>
                    <input type="date" name="max_order_date" class="max-order-date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" min="<?php echo $minDate; ?>" max="<?php echo $maxDate; ?>" value="<?php if (isset($_POST["max_order_date"])) echo $_POST["max_order_date"]; ?>" onchange="updateFilterInputs('../../lib/update_orders_filters.php', true, true, true, false);">
                </div>
                <div class="mb-4">
                    <p class="filter-error hidden text-red-500 text-sm mb-4 text-center"></p>
                </div>
                <button name="filter_orders_button" type="submit" class="filter-orders-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" value="<?php echo $carId; ?>">Submit</button>
            </form>
            <div class="text-center">
                <button name="reset_button" class="reset-button w-fit bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" onclick="updateFilterInputs('../../lib/update_orders_filters.php', true, true, true, true, true);">Reset Filters</button>
            </div>
        </div>
    </div>

    <!-- Create order Modal -->
    <div id="add-order" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('add-order')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Create Order</h2>
            <form action="add.php" method="POST">
                <div class="mb-6">
                    <label class="block text-black">Order Date *</label>
                    <input type="date" name="order_date" class="order-date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" max="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Customer *</label>
                    <select name="customer" class="customer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" required>

                        <?php

                        // Fetch all customers from the database
                        $customers = fetch_customers($database);

                        // Check if there are customers in the system
                        if (empty($customers)) {

                        ?>

                            <!-- Display message in input field to inform user of no customers to choose from -->
                            <option value="" disabled selected>No customers to choose from</option>

                        <?php

                        } else {

                        ?>

                            <option value="" disabled selected>Select Customer</option>

                            <?php

                            // Loop through each customer
                            foreach ($customers as $customer) {

                            ?>

                                <!-- Create an option for the customer -->
                                <option value="<?php echo $customer["id"]; ?>"><?php echo $customer["id"] . ": " . $customer["first_name"] . " " . $customer["last_name"]; ?></option>

                        <?php

                            }
                        }

                        ?>

                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Car *</label>
                    <select name="car" class="car w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="" required>

                        <?php

                        // Fetch all cars from the database
                        $cars = fetch_cars($database, null, null, null, 2);

                        // Check if there are cars in the system
                        if (empty($cars)) {

                        ?>

                            <!-- Display message in input field to inform user of no cars to choose from -->
                            <option value="" disabled selected>No cars to choose from</option>

                        <?php

                        } else {

                        ?>

                            <option value="" disabled selected>Select Car</option>

                            <?php

                            // Loop through each car
                            foreach ($cars as $car) {

                            ?>

                                <!-- Create an option for the car -->
                                <option value="<?php echo $car["id"]; ?>"><?php echo $car["id"] . ": " . $car["manufacturer"] . " " . $car["model"] . " (" . $car["registration_number"] . ")"; ?></option>

                        <?php

                            }
                        }

                        ?>

                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Price (£) *</label>
                    <input type="number" name="price" class="price w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter price" required>
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="add_order_button" type="submit" class="add-order-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
        </div>
    </div>

    <!-- Edit Existing Order Modal -->
    <div id="edit-order" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('edit-order')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Edit Order</h2>
            <form action="edit.php" method="POST">
                <div class="mb-6">
                    <label class="block text-black">Order Date *</label>
                    <input type="date" name="order_date" class="order-date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" max="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Customer *</label>
                    <select name="customer" class="customer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" required>

                        <?php

                        // Fetch all customers from the database
                        $customers = fetch_customers($database);

                        // Check if there are customers in the system
                        if (empty($customers)) {

                        ?>

                            <!-- Display message in input field to inform user of no customers to choose from -->
                            <option value="" disabled selected>No customers to choose from</option>

                        <?php

                        } else {

                        ?>

                            <option value="" disabled selected>Select Customer</option>

                            <?php

                            // Loop through each customer
                            foreach ($customers as $customer) {

                            ?>

                                <!-- Create an option for the customer -->
                                <option value="<?php echo $customer["id"]; ?>"><?php echo $customer["id"] . ": " . $customer["first_name"] . " " . $customer["last_name"]; ?></option>

                        <?php

                            }
                        }

                        ?>

                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Car *</label>
                    <select name="car" class="car w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="" required>

                        <?php

                        // Fetch all cars from the database
                        $cars = fetch_cars($database, null, null, null, 2);

                        ?>

                        <option value="" disabled selected>Select Car</option>
                        <!-- Create an input to be later configured by javascript for the existing car for the order -->
                        <option class="existing-car"></option>

                        <?php

                        // Loop through each car
                        foreach ($cars as $car) {

                        ?>

                            <!-- Create an option for the car -->
                            <option value="<?php echo $car["id"]; ?>"><?php echo $car["id"] . ": " . $car["manufacturer"] . " " . $car["model"] . " (" . $car["registration_number"] . ")"; ?></option>

                        <?php

                        }

                        ?>

                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Price (£) *</label>
                    <input type="number" name="price" class="price w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter price" required>
                </div>
                <input name="previous_car" type="hidden" class="previous-car">
                <input name="previous_car_label" type="hidden" class="previous-car-label">
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="edit_order_button" type="submit" class="edit-order-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
        </div>
    </div>

    <!-- Delete Order Modal -->
    <div id="delete-order" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to delete this order?</h2>
            <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
            <div class="flex justify-center items-center">
                <div class="w-full pr-1.5">
                    <form action="delete.php" method="POST">
                        <input name="car" type="hidden" class="car">
                        <button name="delete_order_button" type="submit" class="delete-order-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Yes</button>
                    </form>
                </div>
                <div class="w-full pl-1.5">
                    <button onclick="hideElement('delete-order')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Modal -->
    <div id="notification" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class=" bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <h2 class="notification-message text-2xl font-bold mb-6 text-center"></h2>
            <p class="error-message mb-6 text-center"></p>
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
            // If adding an order fails
        } else if (isset($_SESSION["add_order_error"], $_SESSION["order_date"], $_SESSION["order_customer"], $_SESSION["order_car"], $_SESSION["order_sale_price"])) {

        ?>

            // Add an order with pre populated fields from session
            addOrder("<?php echo $_SESSION["order_date"]; ?>", "<?php echo $_SESSION["order_customer"]; ?>", "<?php echo $_SESSION["order_car"]; ?>", "<?php echo $_SESSION["order_sale_price"]; ?>");

            // Remove error message in the add order modal
            removeErrorMessage("add-order");
            
            // Show error message in the add order modal from session
            showErrorMessage("add-order", "<?php echo $_SESSION["add_order_error"]; ?>");

        <?php
            // If editting an order fails
        } else if (isset($_SESSION["edit_order_error"], $_SESSION["order_id"], $_SESSION["order_date"], $_SESSION["order_customer"], $_SESSION["order_car"], $_SESSION["order_sale_price"], $_SESSION["order_previous_car"], $_SESSION["order_previous_car_label"])) {

        ?>

            // Edit an order with pre populated fields from session
            editOrder("<?php echo $_SESSION["order_id"]; ?>", "<?php echo $_SESSION["order_date"]; ?>", "<?php echo $_SESSION["order_customer"]; ?>", "<?php echo $_SESSION["order_car"]; ?>", "<?php echo $_SESSION["order_previous_car_label"]; ?>", "<?php echo $_SESSION["order_sale_price"]; ?>", "<?php echo $_SESSION["order_previous_car"]; ?>");

            // Remove error message in the edit order modal
            removeErrorMessage("edit-order");

            // Show error message in the edit order modal from session
            showErrorMessage("edit-order", "<?php echo $_SESSION["edit_order_error"]; ?>");

        <?php
            // If deleting an order fails
        } else if (isset($_SESSION["delete_order_error"], $_SESSION["order_id"], $_SESSION["order_car"])) {

        ?>

            // Delete an order with pre populated fields from session
            deleteOrder("<?php echo $_SESSION["order_id"]; ?>", "<?php echo $_SESSION["order_car"]; ?>");

            // Remove error message in the delete order modal
            removeErrorMessage("delete-order");

            // Show error message in the delete order modal from session
            showErrorMessage("delete-order", "<?php echo $_SESSION["delete_order_error"]; ?>");

        <?php

        }

        // Unset all of the temp session variables for this page
        // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
        unset($_SESSION["show_success_notification"], $_SESSION["add_order_error"], $_SESSION["order_date"], $_SESSION["order_customer"], $_SESSION["order_car"], $_SESSION["edit_order_error"], $_SESSION["delete_order_error"], $_SESSION["order_sale_price"], $_SESSION["order_id"], $_SESSION["order_previous_car"], $_SESSION["order_previous_car_label"]);

        ?>
    </script>
</body>

</html>