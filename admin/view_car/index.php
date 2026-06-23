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

// Check if the form to view a car has been submitted 
if (isset($_POST["view_car_button"])) {
    // Set the car id variable
    $carId = $_POST["view_car_button"];

    // Assign the selected car id in the session variable
    $_SESSION["selected_car"] = $carId;
    // Check if there is a selected car in the session variable
} else if (isset($_SESSION["selected_car"])) {
    // Set the car id variable to that from session
    $carId = $_SESSION["selected_car"];
} else {
    // If the form to view a car has not been submitted and there is no selected car id in the session variable
    // Check if the dashboard/index.php file exists and is readable
    if (file_exists("../dashboard/index.php") && is_readable("../dashboard/index.php")) {
        // Redirect the user to the dashboard page
        header("Location: ../dashboard/index.php");

        // Exit the script
        exit;
    }

    // If failed exit and display relevant error message
    exit("Unable to load page: Dashboard");
}

// Check if the db_connection.php file exists and is readable
if (file_exists("../../lib/database/db_connection.php") && is_readable("../../lib/database/db_connection.php")) {
    // Include the db_connection.php file
    include "../../lib/database/db_connection.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: db_connection.php");
}

// Check if the cars.php file exists and is readable
if (file_exists("../../lib/database/cars.php") && is_readable("../../lib/database/cars.php")) {
    // Include the cars.php file
    include "../../lib/database/cars.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: cars.php");
}

// Check if the orders.php file exists and is readable
if (file_exists("../../lib/database/orders.php") && is_readable("../../lib/database/orders.php")) {
    // Include the orders.php file
    include "../../lib/database/orders.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: orders.php");
}

// Check if the suppliers.php file exists and is readable
if (file_exists("../../lib/database/suppliers.php") && is_readable("../../lib/database/suppliers.php")) {
    // Include the suppliers.php file
    include "../../lib/database/suppliers.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: suppliers.php");
}

// Check if the formatting.php file exists and is readable
if (file_exists("../../lib/formatting.php") && is_readable("../../lib/formatting.php")) {
    // Include the formatting.php file
    include "../../lib/formatting.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: formatting.php");
}

// Reset expense filters if the form is submitted
if (isset($_POST["reset_expenses_filters_button"])) {
    // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
    unset($_SESSION["expenses_sort"], $_SESSION["expenses_sort_by"], $_SESSION["expenses_filter_by"], $_SESSION["supplier_filter"], $_SESSION["min_date_filter"], $_SESSION["max_date_filter"]);
}

// Default sort toption and corresponding SQL clause
$sort = "created-asc";
$sortBy = "expenses.created_at ASC";

// Handle sorting of expense results
if (isset($_POST["sort_expenses_button"], $_POST["sort"])) {
    $sort = $_POST["sort"];

    // Map sort options to SQL sorting clauses
    $sortMapping = [
        "expense-date-asc" => "expenses.expense_date ASC",
        "expense-date-desc" => "expenses.expense_date DESC",
        "description-asc" => "expenses.description ASC",
        "description-desc" => "expenses.description DESC",
        "expense-price-asc" => "expenses.expense_price ASC",
        "expense-price-desc" => "expenses.expense_price DESC",
        "created-asc" => "expenses.created_at ASC",
        "created-desc" => "expenses.created_at DESC"
    ];

    // Array_key_exists function reference: Php.net. (2024). PHP: array_key_exists - Manual. [online] Available at: https://www.php.net/manual/en/function.array-key-exists.php [Accessed 16 May 2024].
    if (array_key_exists($sort, $sortMapping)) {
        $sortBy = $sortMapping[$sort];
    }

    // Set session variables for sorting
    $_SESSION["expenses_sort"] = $sort;
    $_SESSION["expenses_sort_by"] = $sortBy;
} else if (isset($_SESSION["expenses_sort"], $_SESSION["expenses_sort_by"])) {
    // Use session variables if present
    $sort = $_SESSION["expenses_sort"];
    $sortBy = $_SESSION["expenses_sort_by"];
}

// Filtering options for customer results
$filterBy = null; // Initialize filter by clause
$supplierFilter = null; // Show expenses with certain supplier
$minDateFilter = null; // Show expenses after a date
$maxDateFilter = null; // Show expenses before a date

// Handle filtering of customer results
if (isset($_POST["filter_expenses_button"])) {
    // Initialize a list to store all filters
    $filters = [];

    // Check if there is a supplier selected in the filter expenses form
    if (isset($_POST["supplier"]) && $_POST["supplier"] !== "any") {
        // Create the SQL sorting clause to filter by a supplier
        $filter = "supplier_id = " . $_POST["supplier"];

        // Set the supplier filter variable
        $supplierFilter = $_POST["supplier"];

        // Add the filter to the list of filters
        array_push($filters, $filter);
    }

    // Check if there is a min date and max date in the filter expenses form
    if (isset($_POST["min_expense_date"]) && $_POST["min_expense_date"] && isset($_POST["max_expense_date"]) && $_POST["max_expense_date"]) {
        // Create the SQL sorting clause to filter by min and max date
        $filter = "expense_date BETWEEN '" . $_POST["min_expense_date"] . "' AND '" . $_POST["max_expense_date"] . "'";

        // Set the min and max date filter variable
        $minDateFilter = $_POST["min_expense_date"];
        $maxDateFilter = $_POST["max_expense_date"];

        // Add the filter to the list of filters
        array_push($filters, $filter);
        // If failed check if there is a min date only in the filter expenses form
    } else if (isset($_POST["min_expense_date"]) && $_POST["min_expense_date"]) {
        // Create the SQL sorting clause to filter by min date only
        $filter = "expense_date BETWEEN '" . $_POST["min_expense_date"] . "' AND '" . date("Y-m-d") . "'";

        // Set the min date filter variable
        $minDateFilter = $_POST["min_expense_date"];

        // Add the filter to the list of filters
        array_push($filters, $filter);
        // If failed check if there is a max date only in the filter expenses form
    } else if (isset($_POST["max_expense_date"]) && $_POST["max_expense_date"]) {
        // Create the SQL sorting clause to filter by max date only
        $filter = "expense_date BETWEEN '0000-00-00' AND '" . $_POST["max_expense_date"] . "'";

        // Set the max date filter variable
        $maxDateFilter = $_POST["max_expense_date"];

        // Add the filter to the list of filters
        array_push($filters, $filter);
    }

    // Check if the list of filters are not empty
    if (!empty($filters)) {
        // Create the filter by variable
        // Create a single string from all elements in the list and separate each elements with AND
        $filterBy = implode(" AND ", $filters);
    }

    // Set session variables for filtering
    $_SESSION["expenses_filter_by"] = $filterBy;
    $_SESSION["supplier_filter"] = $supplierFilter;
    $_SESSION["min_date_filter"] = $minDateFilter;
    $_SESSION["max_date_filter"] = $maxDateFilter;
} else if (isset($_SESSION["expenses_filter_by"])) {
    // Use session variables if present
    $filterBy = $_SESSION["expenses_filter_by"];

    if (isset($_SESSION["supplier_filter"])) {
        $supplierFilter = $_SESSION["supplier_filter"];
    }

    if (isset($_SESSION["min_date_filter"])) {
        $minDateFilter = $_SESSION["min_date_filter"];
    }

    if (isset($_SESSION["max_date_filter"])) {
        $maxDateFilter = $_SESSION["max_date_filter"];
    }
}

// Fetch the car from the database
$car = fetch_cars($database, null, null, $carId)[0];

// Assign default car data values
$carId = $car["id"];
$profilePicture = $car["profile_picture"];
$manufacturerId = $car["manufacturer_id"];
$manufacturer = $car["manufacturer"];
$modelId = $car["model_id"];
$model = $car["model"];
$year = $car["year"];
$registrationNumber = $car["registration_number"];
$mileage = $car["mileage"];
$fuelTypeId = $car["fuel_type_id"];
$fuelType = $car["fuel_type"];
$purchasePrice = $car["purchase_price"];
$purchaseDate = $car["purchase_date"];
$status = $car["status"];
$targetSalePrice = $car["target_sale_price"];
$finalSalePrice = $car["final_sale_price"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>CarCulture Classics: View Car</title>
</head>

<body class="bg-gray-100">
    <!-- Import javascript scripts -->
    <script src="../../lib/scripts/misc.js"></script>
    <script src="../../lib/scripts/cars.js"></script>
    <script src="../../lib/scripts/expenses.js"></script>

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

        <!-- Car information -->

        <div class="flex justify-center items-center">
            <img src="../../assets/car_profile_pictures/<?php echo $profilePicture; ?>" alt="Car Profile Picture" class="w-1/3 object-cover rounded-lg mb-5">
        </div>

        <div class="mb-4 flex justify-between items-center">

            <h2 class="text-2xl font-bold">About Car:</h2>
            <div class="w-fit flex justify-evenly items-center space-x-4">
                <?php

                // Check if the car status is in progress
                if ($status == "In Progress") {

                ?>

                    <!-- Show button to mark car as active -->
                    <button class="align-middle select-none font-bold text-center transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="markAsActive(); removeErrorMessage('mark-car-active');">
                        MARK AS ACTIVE
                    </button>

                    <!-- Show button to edit car information -->
                    <button class="align-middle select-none font-bold text-center transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="editCar( '../../lib/fetch_models.php', '<?php echo $manufacturerId; ?>', '<?php echo $modelId; ?>', '<?php echo $year; ?>', '<?php echo $registrationNumber; ?>', '<?php echo $mileage; ?>', '<?php echo $fuelTypeId; ?>', '<?php echo $profilePicture; ?>', '<?php echo $purchasePrice; ?>', '<?php echo $purchaseDate; ?>', '<?php echo $targetSalePrice; ?>'); removeErrorMessage('edit-car');">
                        EDIT
                    </button>

                <?php

                // If failed check if the car status is active
                } else if ($status == "Active") {

                ?>

                    <!-- Show button to mark car as in progress -->
                    <button class="align-middle select-none font-bold text-center transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="markAsInProgress(); removeErrorMessage('mark-car-inprogress');">
                        MARK AS IN PROGRESS
                    </button>

                <?php

                }

                // Check if the car status is in progress or active
                if ($status == "In Progress" || $status == "Active") {

                ?>

                    <!-- Show button to delete car -->
                    <button class="align-middle select-none font-bold text-center transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="deleteCar(); removeErrorMessage('delete-car');">
                        DELETE
                    </button>

                <?php

                }

                ?>
            </div>

        </div>

        <hr class="mb-4 h-0.5 border-gray-400">
        
        <!-- Table showing all car information -->
        <table class="w-full border-1 border-black border-opacity-100 border-solid mb-5  text-center">
            <thead>
                <tr class="bg-cyan-700 text-white">
                    <th class="border border-black px-4 py-2">ID</th>
                    <th class="border border-black px-4 py-2">Manufacturer</th>
                    <th class="border border-black px-4 py-2">Model</th>
                    <th class="border border-black px-4 py-2">Year</th>
                    <th class="border border-black px-4 py-2">Registration Number</th>
                    <th class="border border-black px-4 py-2">Mileage</th>
                    <th class="border border-black px-4 py-2">Fuel</th>
                    <th class="border border-black px-4 py-2">Purchase Price</th>
                    <th class="border border-black px-4 py-2">Purchase Date</th>
                    <th class="border border-black px-4 py-2">Target Sale Price</th>
                    <th class="border border-black px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-gray-100">
                    <td class="border border-black px-4 py-2"><?php echo $carId; ?></td>
                    <td class="border border-black px-4 py-2"><?php echo $manufacturer; ?></td>
                    <td class="border border-black px-4 py-2"><?php echo $model; ?></td>
                    <td class="border border-black px-4 py-2"><?php echo $year; ?></td>
                    <td class="border border-black px-4 py-2"><?php echo $registrationNumber; ?></td>
                    <td class="border border-black px-4 py-2"><?php echo format_to_mileage($mileage); ?></td>
                    <td class="border border-black px-4 py-2"><?php echo $fuelType; ?></td>
                    <td class="border border-black px-4 py-2"><?php echo format_to_currency($purchasePrice); ?></td>
                    <td class="border border-black px-4 py-2"><?php echo $purchaseDate; ?></td>
                    <?php

                    // Check if a target sale price has been set
                    if ($targetSalePrice == 0) {

                    ?>

                        <td class="border border-black px-4 py-2">Not set</td>

                    <?php

                    } else {

                    ?>

                        <td class="border border-black px-4 py-2"><?php echo format_to_currency($targetSalePrice); ?></td>

                    <?php

                    }

                    ?>
                    <td class="border border-black px-4 py-2"><?php echo $status; ?></td>
                </tr>
            </tbody>
        </table>

        <!-- Car expense information -->

        <div class="mb-4 flex justify-between items-start">
            <h2 class="text-2xl font-bold">Expenses:</h2>
            <div class="flex-col items-end">
                <div class="flex">
                    <!-- Form to sort results -->
                    <form action="index.php" method="POST">
                        <div class="flex">
                            <select name="sort" class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 mr-4">
                                <option value="expense-date-asc" <?php if ($sort == "expense-date-asc") echo "selected"; ?>>Expense Date Old-New</option>
                                <option value="expense-date-desc" <?php if ($sort == "expense-date-desc") echo "selected"; ?>>Expense Date New-Old</option>
                                <option value="description-asc" <?php if ($sort == "description-asc") echo "selected"; ?>>Expense Description A-Z</option>
                                <option value="description-desc" <?php if ($sort == "description-desc") echo "selected"; ?>>Expense Description Z-A</option>
                                <option value="expense-price-asc" <?php if ($sort == "expense-price-asc") echo "selected"; ?>>Expense Price Low-High</option>
                                <option value="expense-price-desc" <?php if ($sort == "expense-price-desc") echo "selected"; ?>>Expense Price High-Low</option>
                                <option value="created-asc" <?php if ($sort == "created-asc") echo "selected"; ?>>Added Old-New</option>
                                <option value="created-desc" <?php if ($sort == "created-desc") echo "selected"; ?>>Added New-Old</option>
                            </select>
                            <input name="sort_expenses_button" type="submit" value="SORT" class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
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
                            <input name="reset_expenses_filters_button" type="submit" value="RESET" class="reset-expenses-filters-button select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <hr class="mb-4 h-0.5 border-gray-400">
        
        <!-- Table showing all expense information -->
        <table class="w-full border-1 border-black border-opacity-100 border-solid mb-5  text-center">
            <thead>
                <tr class="bg-cyan-700 text-white">
                    <th class="border border-black px-4 py-2">ID</th>
                    <th class="border border-black px-4 py-2">Date</th>
                    <th class="border border-black px-4 py-2">Description</th>
                    <th class="border border-black px-4 py-2">Price</th>
                    <th class="border border-black px-4 py-2">Supplier</th>
                    <?php

                    // Check if the status is in progress
                    if ($status == "In Progress") {

                    ?>
                        <!-- Include the edit and delete columns in the table -->
                        <th class="border border-black px-4 py-2">Edit</th>
                        <th class="border border-black px-4 py-2">Delete</th>

                    <?php

                    }

                    ?>
                </tr>
            </thead>
            <tbody>
                <?php

                // Fetch expenses for the car from the database, with sort and filter clauses
                $expenses = fetch_expenses($database, $sortBy, $filterBy, $carId);
                
                // Check if expenses are empty
                if (empty($expenses)) {

                ?>

                    <!-- If there are no customers in the system show message and add expense button (only if the car status is in progress) -->
                    <tr class="bg-gray-100">
                        <td class="border border-black px-4 py-4" colspan="7">
                            <?php

                            // Check if the car status is in progress
                            if ($status == "In Progress") {

                            ?>

                                <!-- Show message to the user in the table with button to add expense -->
                                <p>There are no expenses for this car, why not add one!</p>
                                <button onclick="addExpense(); removeErrorMessage('add-expense');" class="align-middle select-none font-sans font-bold text-center uppercase transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 mt-3 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                                    ADD EXPENSE
                                </button>

                            <?php

                            } else {

                            ?>
                                <!-- If the car status is not in progress show message to the user in the table only -->
                                <p>There are no expenses for this car.</p>

                            <?php

                            }

                            ?>

                        </td>
                    </tr>



                    <?php

                } else {

                    // Initialise a list of expense dates
                    $expenseDates = [];
                    // Intialise a list of expense prices
                    $expensePrices = [];

                    // Loop through each expense
                    foreach ($expenses as $expense) {
                        // Add the expense date to the list of expense dates
                        array_push($expenseDates, $expense["expense_date"]);
                        // Add the expense price to the list of expense prices
                        array_push($expensePrices, $expense["expense_price"]);

                    ?>
                        <!-- Insert a row into the table with the customer information -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-2"><?php echo $expense["id"]; ?></td>
                            <td class="border border-black px-4 py-2"><?php echo $expense["expense_date"]; ?></td>
                            <td class="border border-black px-4 py-2"><?php echo $expense["description"]; ?></td>
                            <td class="border border-black px-4 py-2"><?php echo format_to_currency($expense["expense_price"]); ?></td>
                            <td class="border border-black px-4 py-2"><?php echo $expense["name"]; ?></td>

                            <?php

                            // Check if the car status is in progress
                            if ($status == "In Progress") {

                            ?>  
                                <!-- Edit expense button -->
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <button onclick="editExpense('<?php echo $expense['id']; ?>', '<?php echo $expense['expense_date']; ?>', '<?php echo $expense['description']; ?>', '<?php echo $expense['expense_price']; ?>', '<?php echo $expense['supplier_id']; ?>'); removeErrorMessage('edit-expense');"><i class="fas fa-pen"></i></button>
                                    </div>
                                </td>
                                <!-- Delete expense button -->
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <button onclick="deleteExpense('<?php echo $expense['id']; ?>'); removeErrorMessage('delete-expense');"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>

                            <?php

                            }

                            ?>

                        </tr>
                    <?php

                    }

                    // Check if the car is in progress
                    if ($status == "In Progress") {

                    ?>  

                        <!-- Add expense button -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="7">
                                <button onclick="addExpense(); removeErrorMessage('add-expense');" class="align-middle select-none font-sans font-bold text-center uppercase transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                                    ADD EXPENSE
                                </button>
                            </td>
                        </tr>

                <?php

                    }
                }

                ?>
            </tbody>
        </table>

        <!-- Financial Estimations -->

        <h2 class="text-2xl font-bold mb-4 flex justify-between items-center">
            Financial Estimations:
        </h2>

        <hr class="mb-4 h-0.5 border-gray-400">

        <!-- Table showing financial estimations for this car -->
        <table class="w-full border-1 border-black border-opacity-100 border-solid mb-5  text-center">
            <?php

            // Fetch all expenses for the car without sorting or filtering results
            $allExpenses = fetch_expenses($database, null, null, $carId);

            // Initialise the total expenses value
            $totalExpenses = 0;

            // Loop through all of the car expenses
            foreach ($allExpenses as $expense) {
                // Check if the expense_price value is set
                if (isset($expense["expense_price"])) {
                    // Add the expense price to the total expenses value
                    $totalExpenses += $expense["expense_price"];
                }
            }

            // Calculate the total spent value. Car value + all expenses value
            $totalSpent = $purchasePrice + $totalExpenses;

            // Check if the car has a target sale price set
            if ($targetSalePrice == 0) {
                // If failed set the expected profit to 0
                $expectedProfit = 0;
            } else {
                // Calculate the expected profit. Target sale price - total spent
                $expectedProfit = $targetSalePrice - $totalSpent;
            }

            ?>  

            <!-- Create the table headers -->
            <thead>
                <tr class="bg-cyan-700 text-white">
                    <th class="border border-black px-4 py-2">Initial Purchase</th>
                    <th class="border border-black px-4 py-2">Expenses Total</th>
                    <th class="border border-black px-4 py-2">Total Spent</th>
                    <th class="border border-black px-4 py-2">Expected Sale Price</th>
                    <th class="border border-black px-4 py-2">Expected Profit</th>
                </tr>
            </thead>
            <!-- Table body -->
            <tbody>
                <tr class="bg-gray-100">
                    <td class="border border-black px-4 py-2"><?php echo format_to_currency($purchasePrice); ?></td>
                    <td class="border border-black px-4 py-2"><?php echo format_to_currency($totalExpenses); ?></td>
                    <td class="border border-black px-4 py-2"><?php echo format_to_currency($totalSpent); ?></td>
                    <td class="border border-black px-4 py-2"><?php echo format_to_currency($targetSalePrice); ?></td>
                    <td class="border border-black px-4 py-2"><?php echo format_to_currency($expectedProfit); ?></td>
                </tr>
            </tbody>
        </table>

        <!-- Actual Financial Data -->

        <?php

        // Check if the car is linked to an order in the database
        // This section is only accessible if the car has been sold
        if (fetch_car_orders($database, $carId)) {

        ?>

            <h2 class="text-2xl font-bold mb-4 flex justify-between items-center">
                Financial Actual:
            </h2>

            <hr class="mb-4 h-0.5 border-gray-400">

            <!-- Table showing actual financial data -->
            <table class="w-full border-1 border-black border-opacity-100 border-solid mb-5  text-center">
                <thead>
                    <tr class="bg-cyan-700 text-white">
                        <th class="border border-black px-4 py-2">Initial Purchase</th>
                        <th class="border border-black px-4 py-2">Expenses Total</th>
                        <th class="border border-black px-4 py-2">Total Spent</th>
                        <th class="border border-black px-4 py-2">Actual Sale Price</th>
                        <th class="border border-black px-4 py-2">Actual Profit</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-gray-100">
                        <td class="border border-black px-4 py-2"><?php echo format_to_currency($purchasePrice); ?></td>
                        <td class="border border-black px-4 py-2"><?php echo format_to_currency($totalExpenses); ?></td>
                        <td class="border border-black px-4 py-2"><?php echo format_to_currency($totalSpent); ?></td>
                        <td class="border border-black px-4 py-2"><?php echo format_to_currency($finalSalePrice); ?></td>
                        <td class="border border-black px-4 py-2"><?php echo format_to_currency($finalSalePrice - $totalSpent); ?></td>
                    </tr>
                </tbody>
            </table>

        <?php

        }

        ?>

        <!-- Filter expenses -->
        <div id="filter-expenses" class="hidden fixed inset-0 overflow-y-auto justify-center bg-black bg-opacity-60 p-8 items-center">
            <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8 overflow-y-auto scrollbar-hidden h-fit">
                <button class="absolute top-0 right-0 m-4" onclick="hideElement('filter-expenses');"><i class="fas fa-times"></i></button>
                <h2 class="text-2xl font-bold mb-6 text-center">Filter Expenses</h2>
                <form class="mb-4" action="index.php" method="POST" enctype="multipart/form-data" onsubmit="return validateFilterForm();">
                    <div class="mb-4">
                        <label class="block text-black">Supplier</label>
                        <select name="supplier" class="supplier w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="updateFilterInputs('../../lib/update_expense_filters.php', false, true, true, true, true);">
                            <?php

                            // Check if the car has expenses
                            if (empty($allExpenses)) {

                            ?>

                                <!-- Display message in input field to inform user of no suppliers to choose from -->
                                <option value="" disabled selected>No suppliers to choose from</option>

                            <?php

                            } else {
                                
                                // This section of code is to create a new list of expeneses without any duplicate suppliers
                                // Initialise a list to store supplier ids
                                $ids = [];

                                // Initialise a list to store expenses
                                $newAllExpenses = [];

                                // Loop through all of the expenses
                                foreach ($allExpenses as $expense) {    
                                    // Check if the supplier id already exists within the list of ids
                                    if (!in_array($expense["supplier_id"], $ids)) {
                                        // If it does not
                                        // Add the supplier id to the list of ids
                                        array_push($ids, $expense["supplier_id"]);
                                        // Add the expense to the new list of expenses
                                        array_push($newAllExpenses, $expense);
                                    }
                                }

                            ?>

                                <!-- Provide input to filter by any supplier -->
                                <option value="any" selected>Any Supplier</option>

                                <?php

                                // Loop through each expense
                                foreach ($newAllExpenses as $expense) {
                                    
                                    // Check to see if a supplier has been set in the filter expense form and if the supplier id is equal to the expense supplier id 
                                    if (isset($_POST["supplier"]) && $_POST["supplier"] == $expense["supplier_id"]) {

                                ?>

                                        <!-- Create an option in the drop down box, however this one is selected -->
                                        <option value="<?php echo $expense["supplier_id"]; ?>" selected><?php echo $expense["id"] . ": " . $expense["name"]; ?></option>

                                    <?php

                                    } else {

                                    ?>

                                        <!-- Create an option in the drop down box -->
                                        <option value="<?php echo $expense["supplier_id"]; ?>"><?php echo $expense["id"] . ": " . $expense["name"]; ?></option>

                            <?php

                                    }
                                }
                            }

                            ?>
                        </select>
                    </div>

                    <?php

                    // Default min and max date values
                    $minDate = "0000-00-00";
                    $maxDate = date('Y-m-d');

                    // Check if the list of expense dates is set
                    if (isset($expenseDates)) {
                        // If they are
                        // Get the min and max expense date from the list
                        $minDate = min($expenseDates);
                        $maxDate = max($expenseDates);
                    }

                    ?>

                    <div class="mb-4">
                        <label class="block text-black">Min Date</label>
                        <input type="date" name="min_expense_date" class="min-expense-date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" min="<?php echo $minDate; ?>" max="<?php echo $maxDate; ?>" value="<?php if (isset($_POST["min_expense_date"])) echo $_POST["min_expense_date"]; ?>" onchange="updateFilterInputs('../../lib/update_expense_filters.php', true, false, true, true, true);">
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Max Date</label>
                        <input type="date" name="max_expense_date" class="max-expense-date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" min="<?php echo $minDate; ?>" max="<?php echo $maxDate; ?>" value="<?php if (isset($_POST["max_expense_date"])) echo $_POST["max_expense_date"]; ?>" onchange="updateFilterInputs('../../lib/update_expense_filters.php', true, true, false, true, true);">
                    </div>
                    <div class="mb-4">
                        <p class="filter-error hidden text-red-500 text-sm mb-4 text-center"></p>
                    </div>
                    <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                    <button name="filter_expenses_button" type="submit" class="filter-expenses-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" value="<?php echo $carId; ?>">Submit</button>
                </form>
                <div class="text-center">
                    <button name="reset_expenses_filters_button" class="reset-expenses-filters-button w-fit bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" onclick="updateFilterInputs('../../lib/update_expense_filters.php', true, true, true, true, true, true);">Reset Filters</button>
                </div>
            </div>
        </div>

        <!-- Edit Car Modal -->
        <div id="edit-car" class="hidden fixed inset-0 overflow-y-auto justify-center bg-black bg-opacity-60 p-8">
            <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8 overflow-y-auto scrollbar-hidden">
                <button class="absolute top-0 right-0 m-4" onclick="hideElement('edit-car')"><i class="fas fa-times"></i></button>
                <h2 class="text-2xl font-bold mb-6 text-center">Edit Car</h2>
                <form action="cars/edit.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="block text-black">Manufacturer *</label>
                        <select name="manufacturer" class="manufacturer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="fetchModels('edit-car', '../../lib/fetch_models.php')" required>

                            <?php
                            
                            // Fetch all manufacturers from the database
                            $manufacturers = fetch_manufacturers($database);

                            // Check to see if there are manufacturers in the system
                            if (empty($manufacturers)) {

                            ?>

                                <!-- Display message in input field to inform user of no manufacturers to choose from -->
                                <option value="" disabled selected>No manufacturers to choose from</option>

                            <?php

                            } else {

                            ?>

                                <option value="" disabled selected>Select Manufacturer</option>

                                <?php

                                // Loop through each manufacturer
                                foreach ($manufacturers as $manufacturer) {

                                ?>      

                                    <!-- Create an option for the manufacturer -->
                                    <option value="<?php echo $manufacturer["id"]; ?>"><?php echo $manufacturer["manufacturer"]; ?></option>

                            <?php

                                }
                            }

                            ?>

                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Model *</label>
                        <select name="model" class="model w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" required disabled>
                            <option value="" disabled selected>Please choose a manufacturer first</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label class="block text-black">Production Year * </label>
                        <input type="number" name="year" class="year w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="YYYY" min="1900" max="<?php echo date('Y'); ?>" step="1" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-black">Registration Number * </label>
                        <input type="text" name="registration_number" class="registration-number w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 uppercase" placeholder="AB01CDE" maxlength="7" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-black">Mileage (Miles) * </label>
                        <input type="number" name="mileage" class="mileage w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="60,000" step="1" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Fuel Type *</label>
                        <select name="fuel_type" class="fuel-type w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" required>
                            <?php

                            // Fetch all fuel types from the database
                            $fuelTypes = fetch_fuel_types($database);

                            // Check if there are fuel types
                            if (empty($fuelTypes)) {

                            ?>

                                <!-- Display message in input field to inform user of no fuel types to choose from -->
                                <option value="" disabled selected>No fuel types to choose from</option>

                            <?php

                            } else {

                            ?>

                                <option value="" disabled selected>Select Fuel Type</option>

                                <?php

                                // Loop through each fuel type
                                foreach ($fuelTypes as $fuelType) {

                                ?>

                                    <!-- Create an option for the fuel type -->
                                    <option value="<?php echo $fuelType["id"]; ?>"><?php echo $fuelType["fuel_type"]; ?></option>

                            <?php

                                }
                            }

                            ?>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label class="block text-black">Profile Picture </label>
                        <input type="file" name="profile_picture" class="profile-picture w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" accept=".jpg, .jpeg, .png">
                    </div>
                    <input type="hidden" name="existing_profile_picture" class="existing-profile-picture">
                    <div class="mb-6">
                        <label class="block text-black">Purchase Price (£) *</label>
                        <input type="number" name="purchase_price" class="purchase-price w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter purchase price" step="any" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-black">Purchase Date *</label>
                        <input type="date" name="purchase_date" class="purchase-date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" max="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-black">Target Sale Price (£)</label>
                        <input type="number" name="target_sale_price" class="target-sale-price w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter target sale price" step="any">
                    </div>
                    <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                    <button name="edit_car_button" type="submit" class="edit-car-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" value="<?php echo $carId; ?>">Save</button>
                </form>
            </div>
        </div>

        <!-- Delete Car Modal -->
        <div id="delete-car" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
            <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to remove this car?</h2>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <div class="flex justify-center items-center">
                    <div class="w-full pr-1.5">
                        <form action="cars/delete.php" method="POST">
                            <input name="profile_picture" type="hidden" value="<?php echo $profilePicture; ?>">
                            <button name="delete_car_button" type="submit" class="delete-car-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" value="<?php echo $carId; ?>">Yes</button>
                        </form>
                    </div>
                    <div class="w-full pl-1.5">
                        <button onclick="hideElement('delete-car')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mark as In Progress Car Modal -->
        <div id="mark-car-inprogress" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
            <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to mark this car as in progress?</h2>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <div class="flex justify-center items-center">
                    <div class="w-full pr-1.5">
                        <form action="cars/mark_inprogress.php" method="POST">
                            <button name="mark_car_inprogress_button" type="submit" class="mark-car-inprogress-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" value="<?php echo $carId; ?>">Yes</button>
                        </form>
                    </div>
                    <div class="w-full pl-1.5">
                        <button onclick="hideElement('mark-car-inprogress')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mark as Active Car Modal -->
        <div id="mark-car-active" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
            <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to mark this car as active?</h2>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <div class="flex justify-center items-center">
                    <div class="w-full pr-1.5">
                        <form action="cars/mark_active.php" method="POST">
                            <input name="target_sale_price" type="hidden" value="<?php echo $targetSalePrice; ?>">
                            <button name="mark_car_active_button" type="submit" class="mark-car-active-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" value="<?php echo $carId; ?>">Yes</button>
                        </form>
                    </div>
                    <div class="w-full pl-1.5">
                        <button onclick="hideElement('mark-car-active')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add New Expense Modal -->
        <div id="add-expense" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
            <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
                <button class="absolute top-0 right-0 m-4" onclick="hideElement('add-expense')"><i class="fas fa-times"></i></button>
                <h2 class="text-2xl font-bold mb-6 text-center">Add Expense</h2>
                <form action="expenses/add.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <div class="mb-6">
                            <label class="block text-black">Date *</label>
                            <input type="date" name="expense_date" class="expense_date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-6">
                            <label class="block text-black">Description * </label>
                            <input type="text" name="description" class="description w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" placeholder="Enter description" maxlength="255" required>
                        </div>
                        <div class="mb-6">
                            <label class="block text-black">Price (£) *</label>
                            <input type="number" name="expense_price" class="expense_price w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter price" step="any" required>
                        </div>
                        <label class="block text-black">Supplier *</label>
                        <select name="supplier" class="supplier w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" required>

                            <?php

                            // Fetch all suppliers from the database
                            $suppliers = fetch_suppliers($database);

                            // Check if there are suppliers
                            if (empty($suppliers)) {

                            ?>

                                <!-- Display message in input field to inform user of no suppliers to choose from -->
                                <option value="" disabled selected>No suppliers to choose from</option>

                            <?php

                            } else {

                            ?>

                                <option value="" disabled selected>Select Supplier</option>

                                <?php

                                // Loop through each supplier
                                foreach ($suppliers as $supplier) {

                                ?>

                                    <!-- Create an option for the supplier -->
                                    <option value="<?php echo $supplier["id"]; ?>"><?php echo $supplier["id"] . ": " . $supplier["name"]; ?></option>

                            <?php

                                }
                            }

                            ?>

                        </select>
                    </div>
                    <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                    <button name="add_expense_button" type="submit" class="add-expense-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" value="<?php echo $carId; ?>">Submit</button>
                </form>
            </div>
        </div>

        <!-- Edit Expense Modal -->
        <div id="edit-expense" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
            <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
                <button class="absolute top-0 right-0 m-4" onclick="hideElement('edit-expense')"><i class="fas fa-times"></i></button>
                <h2 class="text-2xl font-bold mb-6 text-center">Edit Expense</h2>
                <form action="expenses/edit.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <div class="mb-6">
                            <label class="block text-black">Date *</label>
                            <input type="date" name="expense_date" class="expense_date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-6">
                            <label class="block text-black">Description * </label>
                            <input type="text" name="description" class="description w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" placeholder="Enter description" maxlength="255" required>
                        </div>
                        <div class="mb-6">
                            <label class="block text-black">Price (£) *</label>
                            <input type="number" name="expense_price" class="expense_price w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter price" step="any" required>
                        </div>
                        <label class="block text-black">Supplier *</label>
                        <select name="supplier" class="supplier w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" required>

                            <?php

                            // Check if there are suppliers
                            if (empty($suppliers)) {

                            ?>

                                <!-- Display message in input field to inform user of no suppliers to choose from -->
                                <option value="" disabled selected>No suppliers to choose from</option>

                            <?php

                            } else {

                            ?>

                                <option value="" disabled selected>Select Supplier</option>

                                <?php

                                // Loop through each supplier
                                foreach ($suppliers as $supplier) {

                                ?>

                                    <!-- Create an option for the supplier -->
                                    <option value="<?php echo $supplier["id"]; ?>"><?php echo $supplier["id"] . ": " . $supplier["name"]; ?></option>

                            <?php

                                }
                            }

                            ?>

                        </select>
                    </div>
                    <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                    <button name="edit_expense_button" type="submit" class="edit-expense-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
                </form>
            </div>
        </div>

        <!-- Delete Expense Modal -->
        <div id="delete-expense" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
            <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to remove this expense?</h2>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <div class="flex justify-center items-center">
                    <div class="w-full pr-1.5">
                        <form action="expenses/delete.php" method="POST">
                            <button name="delete_expense_button" type="submit" class="delete-expense-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Yes</button>
                        </form>
                    </div>
                    <div class="w-full pl-1.5">
                        <button onclick="hideElement('delete-expense')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification modal -->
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
                // If adding a car fails
            } else if (isset($_SESSION["edit_car_error"], $_SESSION["car_manufacturer"], $_SESSION["car_model"], $_SESSION["car_year"], $_SESSION["car_registration_number"], $_SESSION["car_mileage"], $_SESSION["car_fuel_type"], $_SESSION["car_existing_profile_picture"], $_SESSION["car_purchase_price"], $_SESSION["car_purchase_date"], $_SESSION["car_target_sale_price"])) {

            ?>

                // Open the edit car modal with pre populated fields from session
                editCar("../../lib/fetch_models.php", "<?php echo $_SESSION["car_manufacturer"]; ?>", "<?php echo $_SESSION["car_model"]; ?>", "<?php echo $_SESSION["car_year"]; ?>", "<?php echo $_SESSION["car_registration_number"]; ?>", "<?php echo $_SESSION["car_mileage"]; ?>", "<?php echo $_SESSION["car_fuel_type"]; ?>", "<?php echo $_SESSION["car_existing_profile_picture"]; ?>", "<?php echo $_SESSION["car_purchase_price"]; ?>", "<?php echo $_SESSION["car_purchase_date"]; ?>", "<?php echo $_SESSION["car_target_sale_price"]; ?>");

                // Remove error message in the edit car modal
                removeErrorMessage("edit-car");

                // Show error message in the edit car modal from session
                showErrorMessage("edit-car", "<?php echo $_SESSION["edit_car_error"]; ?>");

            <?php
                // If deleting a car fails
            } else if (isset($_SESSION["delete_car_error"])) {

            ?>

                // Open the delete car modal
                deleteCar();

                // Remove error message in the delete car modal
                removeErrorMessage("delete-car");

                // Show error message in the delete car modal from session
                showErrorMessage("delete-car", "<?php echo $_SESSION["delete_car_error"]; ?>");

            <?php
                // If marking a car as active fails
            } else if (isset($_SESSION["mark_car_active_error"])) {

            ?>

                // Open the mark as active modal
                markAsActive();

                // Remove error message in the mark as active modal
                removeErrorMessage("mark-car-active");

                // Show error message in the mark as active modal from session
                showErrorMessage("mark-car-active", "<?php echo $_SESSION["mark_car_active_error"]; ?>");

            <?php
                // If marking a car as in progress fails
            } else if (isset($_SESSION["mark_car_inprogress_error"])) {

            ?>

                // Open the mark as in progress modal
                markAsInProgress(); 

                // Remove error message in the mark car inprogress modal
                removeErrorMessage("mark-car-inprogress");
                
                // Show error message in the mark as in progress modal from session
                showErrorMessage("mark-car-inprogress", "<?php echo $_SESSION["mark_car_inprogress_error"]; ?>");

            <?php
                // If adding an expense fails
            } else if (isset($_SESSION["add_expense_error"], $_SESSION["expense_date"], $_SESSION["expense_description"], $_SESSION["expense_price"], $_SESSION["expense_supplier"])) {

            ?>

                // Open the add expense modal with pre populated fields from session
                addExpense("<?php echo $_SESSION["expense_date"]; ?>", "<?php echo $_SESSION["expense_description"]; ?>", "<?php echo $_SESSION["expense_price"]; ?>", "<?php echo $_SESSION["expense_supplier"]; ?>");

                // Remove error message in the add expense modal
                removeErrorMessage("add-expense");

                // Show error message in the add expense modal from session
                showErrorMessage("add-expense", "<?php echo $_SESSION["add_expense_error"]; ?>")

            <?php
                // If editting an expense fails
            } else if (isset($_SESSION["edit_expense_error"], $_SESSION["expense_id"], $_SESSION["expense_date"], $_SESSION["expense_description"], $_SESSION["expense_price"], $_SESSION["expense_supplier"])) {

            ?>

                // Open the edit expense modal with pre populated fields from session
                editExpense("<?php echo $_SESSION["expense_id"]; ?>", "<?php echo $_SESSION["expense_date"]; ?>", "<?php echo $_SESSION["expense_description"]; ?>", "<?php echo $_SESSION["expense_price"]; ?>", "<?php echo $_SESSION["expense_supplier"]; ?>");

                // Remove error message in the edit expense modal
                removeErrorMessage("edit-expense");
                
                // Show error message in the edit expense modal from session
                showErrorMessage("edit-expense", "<?php echo $_SESSION["edit_expense_error"]; ?>");

            <?php
                // If deleting an expense fails
            } else if (isset($_SESSION["delete_expense_error"], $_SESSION["expense_id"])) {

            ?>

                // Open the delete expense modal with pre populated fields from session
                deleteExpense("<?php echo $_SESSION["expense_id"]; ?>");

                // Remove error message in the delete expense modal
                removeErrorMessage("delete-expense");

                // Show error message in the delete expense modal from session
                showErrorMessage("delete-expense", "<?php echo $_SESSION["delete_expense_error"]; ?>");

            <?php

            }

            // Unset all of the temp session variables for this page
            // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
            unset($_SESSION["show_success_notification"], $_SESSION["edit_car_error"], $_SESSION["car_manufacturer"], $_SESSION["car_model"], $_SESSION["car_year"], $_SESSION["car_registration_number"], $_SESSION["car_mileage"], $_SESSION["car_fuel_type"], $_SESSION["car_existing_profile_picture"], $_SESSION["car_purchase_price"], $_SESSION["car_purchase_date"], $_SESSION["car_target_sale_price"], $_SESSION["delete_car_error"], $_SESSION["mark_car_active_error"], $_SESSION["mark_car_inprogress_error"], $_SESSION["add_expense_error"], $_SESSION["expense_date"], $_SESSION["expense_description"], $_SESSION["expense_price"], $_SESSION["expense_supplier"], $_SESSION["edit_expense_error"], $_SESSION["expense_id"], $_SESSION["delete_expense_error"]);

            ?>
        </script>


</body>