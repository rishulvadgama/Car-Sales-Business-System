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

// Check if the cars.php file exists and is readable
if (file_exists("../../lib/database/cars.php") && is_readable("../../lib/database/cars.php")) {
    // Include the cars.php file
    include "../../lib/database/cars.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: cars.php");
}

// Reset car filters if the form is submitted
if (isset($_POST["reset_cars_filters_button"])) {
    // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
    unset($_SESSION["cars_sort"], $_SESSION["cars_sort_by"], $_SESSION["cars_filter_by"], $_SESSION["cars_manufacturer_filter"], $_SESSION["cars_model_filter"], $_SESSION["cars_fuel_type_filter"]);
}

// Default sort option and corresponding SQL clause
$sort = "created-asc";
$sortBy = "cars.created_at ASC";

// Handle sorting of car results
if (isset($_POST["sort_cars_button"], $_POST["sort"])) {
    $sort = $_POST["sort"];

    // Map sort options to SQL sorting clauses
    $sortMapping = [
        "manufacturer-model-asc" => "manufacturers.manufacturer ASC, models.model ASC",
        "manufacturer-model-desc" => "manufacturers.manufacturer DESC, models.model ASC",
        "year-asc" => "cars.year ASC",
        "year-desc" => "cars.year DESC",
        "created-asc" => "cars.created_at ASC",
        "created-desc" => "cars.created_at DESC"
    ];

    // Array_key_exists function reference: Php.net. (2024). PHP: array_key_exists - Manual. [online] Available at: https://www.php.net/manual/en/function.array-key-exists.php [Accessed 16 May 2024].
    if (array_key_exists($sort, $sortMapping)) {
        $sortBy = $sortMapping[$sort];
    }

    // Set session variables for sorting
    $_SESSION["cars_sort"] = $sort;
    $_SESSION["cars_sort_by"] = $sortBy;
} else if (isset($_SESSION["cars_sort"], $_SESSION["cars_sort_by"])) {
    // Use session variables if present
    $sort = $_SESSION["cars_sort"];
    $sortBy = $_SESSION["cars_sort_by"];
}

// Filtering options for car results
$filterBy = null; // Initialize filter by clause
$manufacturerFilter = null; // Initialize filter by clause for manufacturers
$modelFilter = null; // Initialize filter by clause for models
$fuelTypeFilter = null; // Initialize filter by clause for fuel types

if (isset($_POST["filter_cars_button"])) {
    $filters = [];

    // Handle manufacturer filter
    if (isset($_POST["manufacturer"]) && $_POST["manufacturer"] !== "any") {
        $filter = "cars.manufacturer_id = " . $_POST["manufacturer"];
        $manufacturerFilter = $_POST["manufacturer"];
        array_push($filters, $filter);
    }

    // Handle model filter
    if (isset($_POST["model"]) && $_POST["model"] !== "any") {
        $filter = "cars.model_id = " . $_POST["model"];
        $modelFilter = $_POST["model"];
        array_push($filters, $filter);
    }

    // Handle fuel type filter
    if (isset($_POST["fuel_type"]) && $_POST["fuel_type"] !== "any") {
        $filter = "cars.fuel_type_id = " . $_POST["fuel_type"];
        $fuelTypeFilter = $_POST["fuel_type"];
        array_push($filters, $filter);
    }

    // Construct filter by clause
    if (!empty($filters)) {
        $filterBy = implode(" AND ", $filters);
    }

    // Set session variables for filtering
    $_SESSION["cars_filter_by"] = $filterBy;
    $_SESSION["cars_manufacturer_filter"] = $manufacturerFilter;
    $_SESSION["cars_model_filter"] = $modelFilter;
    $_SESSION["cars_fuel_type_filter"] = $fuelTypeFilter;
} else if (isset($_SESSION["cars_filter_by"])) {
    // Use session variables if present
    $filterBy = $_SESSION["cars_filter_by"];
    $manufacturerFilter = $_SESSION["cars_manufacturer_filter"] ?? null;
    $modelFilter = $_SESSION["cars_model_filter"] ?? null;
    $fuelTypeFilter = $_SESSION["cars_fuel_type_filter"] ?? null;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>CarCulture Classics: Dashboard</title>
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
        <h1 class="text-2xl font-bold mb-6">Welcome to the Dashboard, <?php echo $_SESSION["username"]; ?></h1>

        <div class="mb-4 flex justify-between items-center">
            <h2 class="text-2xl font-bold">Cars:</h2>
            <div class="flex">
                <!-- Form to sort results -->
                <form action="index.php" method="POST">
                    <div class="flex">
                        <select name="sort" class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 mr-4">
                            <option value="manufacturer-model-asc" <?php if ($sort == "manufacturer-model-asc") echo "selected"; ?>>Manufacturer & Model A-Z</option>
                            <option value="manufacturer-model-desc" <?php if ($sort == "manufacturer-model-desc") echo "selected"; ?>>Manufacturer & Model Z-A</option>
                            <option value="year-asc" <?php if ($sort == "year-asc") echo "selected"; ?>>Year Old-New</option>
                            <option value="year-desc" <?php if ($sort == "year-desc") echo "selected"; ?>>Year New-Old</option>
                            <option value="created-asc" <?php if ($sort == "created-asc") echo "selected"; ?>>Added Old-New</option>
                            <option value="created-desc" <?php if ($sort == "created-desc") echo "selected"; ?>>Added New-Old</option>
                        </select>
                        <input name="sort_cars_button" type="submit" value="SORT" class="sort-cars-button select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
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
                        <input name="reset_cars_filters_button" type="submit" value="RESET" class="reset-cars-filters-button select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                    </div>
                </form>
            </div>
        </div>

        <hr class="mb-4 h-0.5 border-gray-400">

        <?php

        // Fetch all statuses from the database
        $statuses = fetch_statuses($database);

        // Loop through each status
        foreach ($statuses as $status) {

        ?>

            <div class="mb-8">
                <div class="mb-4 flex justify-between items-center">
                    <h2 class="text-2xl font-bold">
                        <?php

                        echo $status["status"] . ":";

                        ?>
                    </h2>

                    <?php

                    // If the status is in progress
                    if ($status["status"] == "In Progress") {

                    ?>

                        <!-- Add the addCar button to the section title bar -->
                        <button onclick="addCar(); removeErrorMessage('add-car');" class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                            ADD CAR
                        </button>

                    <?php

                    }

                    ?>
                </div>

                <hr class="mb-4 h-0.5 border-gray-400">

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

                    <?php

                    // Fetch cars within this status with filter and sort clause
                    $cars = fetch_cars($database, $sortBy, $filterBy, null, $status["id"]);

                    // If there are no cars in this status
                    if (empty($cars)) {

                    ?>
                        <!-- If there are no cars in the system show message -->
                        <p>There are no cars available in this status!</p>

                    <?php

                    } else {

                    ?>

                        <?php

                        // Loop through each car and create a tile
                        foreach ($cars as $car) {

                        ?>

                            <div class="bg-white rounded-lg overflow-hidden shadow-md">
                                <!-- Car profile picture -->
                                <img src="../../assets/car_profile_pictures/<?php echo $car["profile_picture"]; ?>" alt="Car Image" class="w-full h-32 object-cover">
                                <div class="p-4">
                                    <!-- Tile title -->
                                    <h3 class="font-bold text-lg mb-2"><?php echo $car["manufacturer"] . " " . $car["model"] . " " . $car["year"]; ?></h3>
                                    <!-- Tile subtitle -->
                                    <p class="text-gray-600"><?php echo $car["registration_number"]; ?></p>
                                    <!-- View car button -->
                                    <form action="../view_car/index.php" method="POST">
                                        <button type="submit" name="view_car_button" class="view-car-button mt-4 w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:cursor-pointer active:opacity-[0.85]" value="<?php echo $car["id"]; ?>">View Details</button>
                                    </form>
                                </div>
                            </div>

                    <?php

                        }
                    }

                    ?>

                </div>
            </div>

        <?php

        }

        ?>

    </div>
    
    <!-- Filter cars modal -->
    <div id="filter-cars" class="hidden fixed inset-0 overflow-y-auto justify-center bg-black bg-opacity-60 p-8 items-center">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8 overflow-y-auto scrollbar-hidden h-fit">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('filter-cars')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Filter Cars</h2>
            <form class="mb-4" action="index.php" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-black">Manufacturer</label>
                    <select name="manufacturer" class="manufacturer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="updateFilterInputs('../../lib/update_cars_filters.php', false, true, true);">

                        <?php

                        // Fetch all manufacturers from cars that are in the system from the database
                        $manufacturers = fetch_manufacturers_from_cars($database);

                        // Check if there are no manufacturers
                        if (empty($manufacturers)) {

                        ?>

                            <!-- Display message in input field to inform user of no manufacturers to choose from -->
                            <option value="" disabled selected>No manufacturers to choose from</option>

                        <?php

                        } else {

                        ?>

                            <!-- Provide input to filter by any manufacturer -->
                            <option value="any" selected>Any Manufacturer</option>

                            <?php

                            // Loop through each manufacturer
                            foreach ($manufacturers as $manufacturer) {
                                // If the manufacturer has been chosen previously to filter by itself
                                if (isset($_POST["manufacturer"]) && $_POST["manufacturer"] == $manufacturer["id"]) {

                            ?>
                                    <!-- Create the option for the manufacturer that is selected already -->
                                    <option value="<?php echo $manufacturer["id"]; ?>" selected><?php echo $manufacturer["manufacturer"]; ?></option>

                                <?php

                                } else {

                                ?>
                                    <!-- Create an option for the manufacturer -->
                                    <option value="<?php echo $manufacturer["id"]; ?>"><?php echo $manufacturer["manufacturer"]; ?></option>

                        <?php

                                }
                            }
                        }

                        ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-black">Model</label>
                    <select name="model" class="model w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" disabled onchange="updateFilterInputs('../../lib/update_cars_filters.php', true, false, true);">
                        <!-- These options will be populated once a manufacturer has been chosen first -->
                        <option value="" disabled selected>Please select a Manufacturer first</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-black">Fuel Type</label>
                    <select name="fuel_type" class="fuel-type w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="updateFilterInputs('../../lib/update_cars_filters.php', true, true, false);">
                        <?php

                        // Fetch all fuel types from the cars in the system from the database
                        $fuelTypes = fetch_fuel_types_from_cars($database);

                        // Check if the fuel types are empty
                        if (empty($fuelTypes)) {

                        ?>

                            <!-- Display message in input field to inform user of no fuel types to choose from -->
                            <option value="" disabled selected>No fuel types to choose from</option>

                        <?php

                        } else {

                        ?>

                            <!-- Provide input to filter by any fuel type -->
                            <option value="any" selected>Any Fuel Type</option>

                            <?php

                            // Loop through each fuel type
                            foreach ($fuelTypes as $fuelType) {
                                // If the fuel type has been chosen previously to filter by itself
                                if (isset($_POST["fuel_type"]) && $_POST["fuel_type"] == $fuelType["id"]) {

                            ?>

                                    <!-- Create the option for the fuel type that is selected already -->
                                    <option value="<?php echo $fuelType["id"]; ?>" selected><?php echo $fuelType["fuel_type"]; ?></option>

                                <?php

                                } else {

                                ?>

                                    <!-- Create an option for the fuel type -->
                                    <option value="<?php echo $fuelType["id"]; ?>"><?php echo $fuelType["fuel_type"]; ?></option>

                        <?php

                                }
                            }
                        }

                        ?>
                    </select>
                </div>
                <button name="filter_cars_button" type="submit" class="filter-cars-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
            <div class="text-center">
                <button name="reset_cars_filters_button" class="reset-cars-filters-button w-fit bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" onclick="updateFilterInputs('../../lib/update_cars_filters.php', true, true, true, true);">Reset Filters</button>
            </div>
        </div>
    </div>

    <div id="add-car" class="hidden fixed inset-0 overflow-y-auto justify-center bg-black bg-opacity-60 p-8">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8 overflow-y-auto scrollbar-hidden">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('add-car')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Add Car</h2>
            <form action="add.php" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-black">Manufacturer *</label>
                    <select name="manufacturer" class="manufacturer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="fetchModels('add-car', '../../lib/fetch_models.php')" required>

                        <?php

                        // Fetch all manufacturers from the database
                        $manufacturers = fetch_manufacturers($database);

                        // Check if there are manufacturers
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
                    <label class="block text-black">Profile Picture *</label>
                    <input type="file" name="profile_picture" class="profile_picture w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" accept=".jpg, .jpeg, .png" required>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Purchase Price (£) *</label>
                    <input type="number" name="purchase_price" class="purchase-price w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter purchase price" step="any" required>
                </div>
                <div class="mb-6">
                    <label class="block text-black">Purchase Date *</label>
                    <input type="date" name="purchase_date" class="purchase-date w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" max="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="add_car_button" type="submit" class="add-car-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
        </div>
    </div>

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
            // If adding a car fails
        } else if (isset($_SESSION["add_car_error"], $_SESSION["car_manufacturer"], $_SESSION["car_model"], $_SESSION["car_year"], $_SESSION["car_registration_number"], $_SESSION["car_mileage"], $_SESSION["car_fuel_type"], $_SESSION["car_purchase_price"], $_SESSION["car_purchase_date"])) {

        ?>

            // Add a car with pre populated fields from session
            addCar("../../lib/fetch_models.php", "<?php echo $_SESSION["car_manufacturer"]; ?>", "<?php echo $_SESSION["car_model"]; ?>", "<?php echo $_SESSION["car_year"]; ?>", "<?php echo $_SESSION["car_registration_number"]; ?>", "<?php echo $_SESSION["car_mileage"]; ?>", "<?php echo $_SESSION["car_fuel_type"]; ?>", "<?php echo $_SESSION["car_purchase_price"]; ?>", "<?php echo $_SESSION["car_purchase_date"]; ?>");

            // Remove error message in the add car modal
            removeErrorMessage("add-car");

            // Show error message in the add car modal from session
            showErrorMessage("add-car", "<?php echo $_SESSION["add_car_error"]; ?>");

        <?php

        }

        // Unset all of the temp session variables for this page
        // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
        unset($_SESSION["show_success_notification"], $_SESSION["add_car_error"], $_SESSION["car_manufacturer"], $_SESSION["car_model"], $_SESSION["car_year"], $_SESSION["car_mileage"], $_SESSION["car_fuel_type"], $_SESSION["car_purchase_price"], $_SESSION["car_purchase_date"]);

        // Check if the model filter isset and not null or equal to any
        if (isset($modelFilter) && $modelFilter != null && $modelFilter != "any") {

        ?>
            // Update the filter inputs with the model filter value
            updateFilterInputs("../../lib/update_cars_filters.php", true, true, true, false, true, "<?php echo $modelFilter; ?>");

        <?php

        } else {

        ?>
            // Update the filter inputs without the model filter value
            updateFilterInputs("../../lib/update_cars_filters.php", true, true, true);

        <?php

        }

        ?>
    </script>

</body>

</html>