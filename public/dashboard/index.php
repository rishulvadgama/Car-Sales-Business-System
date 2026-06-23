<?php

// Start the PHP session:
session_start();

// Check to see if the user is logged into the system:
if (isset($_SESSION["logged_in"], $_SESSION["is_admin"], $_SESSION["customer_name"]) && !$_SESSION["is_admin"]) {
    // If they are set the loggedIn variable and fetch the customer name from the session:
    $loggedIn = true;
    $customerName = $_SESSION["customer_name"];
} else {
    // If they are not set the loggedIn variable:
    $loggedIn = false;
}

// Check to see if the db_connection.php file exists and is readable:
if (file_exists("../../lib/database/db_connection.php") && is_readable("../../lib/database/db_connection.php")) {
    // If it is import the files contents:
    include "../../lib/database/db_connection.php";
} else {
    // If it is not terminate the script with relevant error message:
    exit("Unable to load dependency file: db_connection.php");
}

// Check to see if the cars.php file exists and is readable:
if (file_exists("../../lib/database/cars.php") && is_readable("../../lib/database/cars.php")) {
    // If it is import the files contents:
    include "../../lib/database/cars.php";
} else {
    // If it is not terminate the script with relevant error message:
    exit("Unable to load dependency file: cars.php");
}

// Check to see if the formatting.php file exists and is readable:
if (file_exists("../../lib/formatting.php") && is_readable("../../lib/formatting.php")) {
    // If it is import the files contents:
    include "../../lib/formatting.php";
} else {
    // If it is not terminate the script with relevant error message:
    exit("Unable to load dependency file: formatting.php");
}

// Check to see if the form to reset all filters and sorting of results button has been pressed:
if (isset($_POST["reset_cars_filters_button"])) {
    // If it has unset all of the session variables that control the filters and sortting of results:
    // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
    unset($_SESSION["cars_sort"], $_SESSION["cars_sort_by"], $_SESSION["cars_filter_by"], $_SESSION["cars_manufacturer_filter"], $_SESSION["cars_model_filter"], $_SESSION["cars_fuel_type_filter"]);
}

// Delcaring the sort variable, responsible for controlling the drop down sort by drop down box:
$sort = "created-asc";
// Declaring the sort by variable, responsible for actually sorting the results from the database:
$sortBy = "cars.created_at ASC";

// If the sort results button has been pressed:
if (isset($_POST["sort_cars_button"], $_POST["sort"])) {
    // Change the sort variable to what the user has chosen from the dropdown box:
    $sort = $_POST["sort"];

    // Mapping to convert the selected sort option into a sort by clause for MySQL:
    $sortMapping = [
        "manufacturer-model-asc" => "manufacturers.manufacturer ASC, models.model ASC",
        "manufacturer-model-desc" => "manufacturers.manufacturer DESC, models.model DESC",
        "year-asc" => "cars.year ASC",
        "year-desc" => "cars.year DESC",
        "price-asc" => "cars.target_sale_price ASC",
        "price-desc" => "cars.target_sale_price DESC",
        "created-asc" => "cars.created_at ASC",
        "created-desc" => "cars.created_at DESC"
    ];

    // Checking to see if the sort results option is present in the mapping:
    // Array_key_exists function reference: Php.net. (2024). PHP: array_key_exists - Manual. [online] Available at: https://www.php.net/manual/en/function.array-key-exists.php [Accessed 16 May 2024].
    if (array_key_exists($sort, $sortMapping)) {
        // If it is set the sort by variable to change how the results are sorted:
        $sortBy = $sortMapping[$sort];
    }

    // Add the sort results variables to the users session:
    $_SESSION["cars_sort"] = $sort;
    $_SESSION["cars_sort_by"] = $sortBy;

    // If the sort results button has not been pressed:
    // The session variable will be searched to see if the sort and sort by data has been set:
} else if (isset($_SESSION["cars_sort"], $_SESSION["cars_sort_by"])) {
    // Change the sort and sort by variable to the session variables for sorting results:
    $sort = $_SESSION["cars_sort"];
    $sortBy = $_SESSION["cars_sort_by"];
}

// Initialize variables for filtering cars
$filterBy = null; // Stores the filter by clause for cars
$manufacturerFilter = null; // Stores the manufacturer filter value
$modelFilter = null; // Stores the model filter value
$fuelTypeFilter = null; // Stores the fuel type filter value

// Check if the form to filter cars has been submitted
if (isset($_POST["filter_cars_button"])) {
    // Array to store individual filter conditions
    $filters = [];

    // Check if manufacturer filter is set and not "any"
    if (isset($_POST["manufacturer"]) && $_POST["manufacturer"] !== "any") {
        // Construct filter condition for manufacturer
        $filter = "cars.manufacturer_id = " . $_POST["manufacturer"];
        // Set manufacturer filter value
        $manufacturerFilter = $_POST["manufacturer"];
        // Add filter condition to filters array
        array_push($filters, $filter);
    }

    // Check if model filter is set and not "any"
    if (isset($_POST["model"]) && $_POST["model"] !== "any") {
        // Construct filter condition for model
        $filter = "cars.model_id = " . $_POST["model"];
        // Set model filter value
        $modelFilter = $_POST["model"];
        // Add filter condition to filters array
        array_push($filters, $filter);
    }

    // Check if fuel type filter is set and not "any"
    if (isset($_POST["fuel_type"]) && $_POST["fuel_type"] !== "any") {
        // Construct filter condition for fuel type
        $filter = "cars.fuel_type_id = " . $_POST["fuel_type"];
        // Set fuel type filter value
        $fuelTypeFilter = $_POST["fuel_type"];
        // Add filter condition to filters array
        array_push($filters, $filter);
    }

    // If there are any filters, construct the overall filter by clause
    if (!empty($filters)) {
        // Implode function reference: Php.net. (2024). PHP: implode - Manual. [online] Available at: https://www.php.net/manual/en/function.implode.php [Accessed 16 May 2024].
        $filterBy = implode(" AND ", $filters);
    }

    // Store filter values in session variables
    $_SESSION["cars_filter_by"] = $filterBy;
    $_SESSION["manufacturer_filter"] = $manufacturerFilter;
    $_SESSION["model_filter"] = $modelFilter;
    $_SESSION["fuel_type_filter"] = $fuelTypeFilter;
    // If the session variable for cars filter exists, use it
} else if (isset($_SESSION["cars_filter_by"])) {
    // Retrieve filter by clause from session
    $filterBy = $_SESSION["cars_filter_by"];

    // Retrieve filter values from session if they exist
    if (isset($_SESSION["manufacturer_filter"])) {
        $manufacturerFilter = $_SESSION["manufacturer_filter"];
    }

    if (isset($_SESSION["model_filter"])) {
        $modelFilter = $_SESSION["model_filter"];
    }

    if (isset($_SESSION["fuel_type_filter"])) {
        $fuelTypeFilter = $_SESSION["fuel_type_filter"];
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
    <title>CarCulture Classics: Cars</title>
</head>

<body class="bg-gray-100">
    <!-- Import JavaScript scripts -->
    <script src="../../lib/scripts/misc.js"></script>
    <script src="../../lib/scripts/cars.js"></script>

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
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="index.php">Cars</a>
                </li>
                <?php
                
                // Check if a user is logged in
                if ($loggedIn) {

                ?>
                    
                    <!-- Show the your account button in the nav bar -->
                    <li>
                        <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../404.php">Your Account</a>
                    </li>

                <?php

                }

                ?>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../admin/index.php">Admin Portal</a>
                </li>
            </ul>
            <?php

            // Check if a user is logged in
            if ($loggedIn) {

            ?>  

                <!-- Show the logout button -->
                <div class="ml-4">
                    <form action="../../lib/logout.php" method="POST">
                        <button type="submit" class="align-middle select-none font-sans font-bold text-center uppercase transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-white text-black hover:cursor-pointer active:opacity-[0.85] rounded-full">
                            LOGOUT
                        </button>
                    </form>
                </div>
            <?php

            } else {

            ?>

                <!-- Show the login button -->
                <button class="align-middle select-none font-sans font-bold text-center uppercase transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-white text-black hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="login(); removeErrorMessage('login-customer-user-account');">
                    LOGIN
                </button>


            <?php

            }

            ?>
        </div>
    </div>

    <div id="mobile-nav" class="hidden md:hidden bg-cyan-700 text-white p-4">
        <ul class="space-y-2">
            <li>
                <a href="../dashboard/index.php" class="p-2 flex justify-center">Cars</a>
            </li>
            <?php

            // Check if a user is logged in
            if ($loggedIn) {

            ?>

                <!-- Show the your account button in the nav bar -->
                <li>
                    <a href="../404.php" class="p-2 flex justify-center">Your Account</a>
                </li>

            <?php

            }

            ?>
            <li>
                <a href="../../admin/index.php" class="p-2 flex justify-center">Admin Portal</a>
            </li>
        </ul>
    </div>

    <!-- Page body -->
    <div class="container mx-auto py-8">

        <?php

        // Check if a user is logged in
        if ($loggedIn) {

        ?>
            <!-- Personalised welcome message for the user with customer name -->
            <h1 class="text-2xl font-bold mb-6">Welcome to Car Culture Classics, <?php echo $_SESSION["customer_name"]; ?></h1>

        <?php

        } else {

        ?>
            <!-- Default welcome message -->
            <h1 class="text-2xl font-bold mb-6">Welcome to Car Culture Classics</h1>

        <?php

        }

        ?>

        <!-- List of all cars for sale -->
        <div class="mb-4 flex justify-between items-center">
            <h2 class="text-2xl font-bold">Our Cars:</h2>
            <div class="flex">
                <!-- Form to sort results -->
                <form action="index.php" method="POST">
                    <div class="flex">
                        <select id="sort" name="sort" class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 mr-4">
                            <option value="manufacturer-model-asc" <?php if ($sort == "manufacturer-model-asc") echo "selected"; ?>>Manufacturer & Model A-Z</option>
                            <option value="manufacturer-model-desc" <?php if ($sort == "manufacturer-model-desc") echo "selected"; ?>>Manufacturer & Model Z-A</option>
                            <option value="year-asc" <?php if ($sort == "year-asc") echo "selected"; ?>>Year Old-New</option>
                            <option value="year-desc" <?php if ($sort == "year-desc") echo "selected"; ?>>Year New-Old</option>
                            <option value="price-asc" <?php if ($sort == "price-asc") echo "selected"; ?>>Price Low-High</option>
                            <option value="price-desc" <?php if ($sort == "price-desc") echo "selected"; ?>>Price High-Low</option>
                            <option value="created-asc" <?php if ($sort == "created-asc") echo "selected"; ?>>Added Old-New</option>
                            <option value="created-desc" <?php if ($sort == "created-desc") echo "selected"; ?>>Added New-Old</option>
                        </select>
                        <input id="sort-cars-button" name="sort_cars_button" type="submit" value="SORT" class="sort-cars-button select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                    </div>
                </form>
                <!-- Button to open results filter -->
                <div class="ml-4">
                    <button class="align-middle select-none font-sans font-bold text-center uppercase transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="openFilters()">
                        FILTERS
                    </button>
                </div>
                <!-- Form to reset all sort and filters on results -->
                <form class="ml-4" action="index.php" method="POST">
                    <div class="flex">
                        <input id="reset-cars-filters-button" name="reset_cars_filters_button" type="submit" value="RESET" class="reset-cars-filters-button select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full">
                    </div>
                </form>
            </div>
        </div>

        <hr class="mb-4 h-0.5 border-gray-400">
        
        <div class="mb-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

                <?php

                // Fetch all cars from the database that have the status of active, with filter and sort clause
                $cars = fetch_cars($database, $sortBy, $filterBy, null, 2);

                // Check if there are cars in the system
                if (empty($cars)) {

                ?>

                    <!-- If there are no cars in the system show message -->
                    <p>Sorry it looks like we do not have any cars available at the moment, please try again later!</p>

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
                                <p class="text-gray-600"><?php echo format_to_currency($car["target_sale_price"]); ?></p>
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
            
        <!-- Filter cars modal -->
        <div id="filter-cars" class="hidden fixed inset-0 overflow-y-auto justify-center bg-black bg-opacity-60 p-8 items-center">
            <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8 overflow-y-auto scrollbar-hidden h-fit">
                <button class="absolute top-0 right-0 m-4" onclick="hideElement('filter-cars')"><i class="fas fa-times"></i></button>
                <h2 class="text-2xl font-bold mb-6 text-center">Filter Cars</h2>
                <form class="mb-4" action="index.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="block text-black">Manufacturer</label>
                        <select name="manufacturer" class="manufacturer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="updateFilterInputs('../../lib/update_cars_filters.php', false, true, true, false, false, null, true);">

                            <?php

                            $sql = "SELECT manufacturers.id, manufacturers.manufacturer FROM cars INNER JOIN manufacturers ON cars.manufacturer_id = manufacturers.id WHERE cars.status_id = 2";

                            $statement = $database->prepare($sql);

                            $statement->execute();

                            $manufacturers = $statement->fetchAll(PDO::FETCH_ASSOC);

                            // $manufacturers = fetch_manufacturers_from_cars($database);

                            if (empty($manufacturers)) {

                            ?>

                                <option value="" disabled selected>No manufacturers to choose from</option>

                            <?php

                            } else {

                            ?>

                                <option value="any" selected>Any Manufacturer</option>

                                <?php

                                foreach ($manufacturers as $manufacturer) {

                                    if (isset($_POST["manufacturer"]) && $_POST["manufacturer"] == $manufacturer["id"]) {

                                ?>

                                        <option value="<?php echo $manufacturer["id"]; ?>" selected><?php echo $manufacturer["manufacturer"]; ?></option>

                                    <?php

                                    } else {

                                    ?>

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
                        <select name="model" class="model w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" disabled onchange="updateFilterInputs('../../lib/update_cars_filters.php', true, false, true, false, false, null, true);">
                            <option value="" disabled selected>Please select a Manufacturer first</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Fuel Type</label>
                        <select name="fuel_type" class="fuel-type w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" onchange="updateFilterInputs('../../lib/update_cars_filters.php', true, true, false, false, false, null, true);">
                            <?php

                            // Fetch all fuel types from cars
                            $fuelTypes = fetch_fuel_types_from_cars($database);

                            // Check if there are any fuel types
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
                    <button name="reset_cars_filters_button" class="reset-cars-filters-button w-fit bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" onclick="updateFilterInputs('../../lib/update_cars_filters.php', true, true, true, true, false, false, null, true);">Reset Filters</button>
                </div>
            </div>
        </div>

        <!-- Login Customer User Account Modal -->
        <div id="login-customer-user-account" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
            <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
                <button class="absolute top-0 right-0 m-4" onclick="hideElement('login-customer-user-account')"><i class="fas fa-times"></i></button>
                <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
                <form class="mb-4" action="submit_login_request.php" method="POST">
                    <div class="mb-4">
                        <label class="block text-black">Username *</label>
                        <input type="text" name="username" class="username w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" pattern="[a-zA-Z0-9_]+" placeholder="Enter username" autocomplete="FALSE" maxlength="255" title="Usernames must contain only alpabetical characters, underscores and numbers and be no longer than 255 characters long." required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Password *</label>
                        <input type="password" name="password" class="password w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter password" autocomplete="FALSE" maxlength="255" required>
                    </div>
                    <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                    <button name="login_customer_user_account_button" type="submit" class="login-customer-user-account-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Login</button>
                </form>
                <div>
                    <p class="text-center">Don't have an account? <a href="javascript:void(0);" onclick="createAccount(); removeErrorMessage('add-customer-user-account');">Create one</a>.</p>
                </div>
            </div>
        </div>

        <!-- Create new customer user account -->
        <div id="add-customer-user-account" class="hidden fixed inset-0 overflow-y-auto justify-center bg-black bg-opacity-60 p-8">
            <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8 overflow-y-auto scrollbar-hidden">
                <button class="absolute top-0 right-0 m-4" onclick="hideElement('add-customer-user-account')"><i class="fas fa-times"></i></button>
                <h2 class="text-2xl font-bold mb-6 text-center">Create An Account</h2>
                <form action="add.php" method="POST">
                    <div class="mb-4">
                        <label class="block text-black">First Name *</label>
                        <input type="text" name="first_name" class="first-name w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z ]+" placeholder="Enter first name" autocomplete="FALSE" maxlength="255" title="Names must contain only alpabetical characters and spaces and be no longer than 255 characters long." required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Last Name *</label>
                        <input type="text" name="last_name" class="last-name w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z ]+" placeholder="Enter last name" maxlength="255" title="Names must contain only alpabetical characters and spaces and be no longer than 255 characters long." required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Phone Number</label>
                        <input type="tel" name="phone_number" class="phone-number w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" pattern="^(01|02|07)\d{9}$" placeholder="Enter phone number" title="Phone numbers must start with '01', '02' or '07' and must be 11 digits long.">
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Email Address</label>
                        <input type="email" name="email_address" class="email-address w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter email address" maxlength="255" title="Email addresses should be in the format 'example@example.com' and must not exceed 255 characters.">
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Address</label>
                        <input type="text" name="postal_address" class="postal-address w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700 capitalize" pattern="[a-zA-Z0-9\s]+" placeholder="Enter address" maxlength="255" title="Postal addresses should only contain letters, numbers, and spaces and must not exceed 255 characters.">
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Username *</label>
                        <input type="text" name="username" class="username w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" pattern="[a-zA-Z0-9_]+" placeholder="Enter username" autocomplete="FALSE" maxlength="255" title="Usernames must contain only alpabetical characters, underscores and numbers and be no longer than 255 characters long." required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Password *</label>
                        <input type="password" name="password" class="password w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter password" autocomplete="FALSE" maxlength="255" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-black">Confirm Password *</label>
                        <input type="password" name="confirm_password" class="confirm-password w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Confirm password" autocomplete="FALSE" maxlength="255" required>
                    </div>
                    <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                    <button name="add_customer_user_account_button" type="submit" class="add-customer-user-account-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Create Account</button>
                </form>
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

                // If login customer user account fails
            } else if (isset($_SESSION["login_customer_user_account_error"], $_SESSION["customer_user_account_username"])) {

            ?>

                // Show the login modal with pre populated fields from session
                login("<?php echo $_SESSION["customer_user_account_username"]; ?>");

                // Remove error message in the login modal
                removeErrorMessage("login-customer-user-account");

                // Show error message in the login modal from session
                showErrorMessage("login-customer-user-account", "<?php echo $_SESSION["login_customer_user_account_error"]; ?>");

            <?php

                // If creating an account fails
            } else if (isset($_SESSION["add_customer_user_account_error"], $_SESSION["customer_first_name"], $_SESSION["customer_last_name"], $_SESSION["customer_phone_number"], $_SESSION["customer_email_address"], $_SESSION["customer_postal_address"], $_SESSION["customer_user_account_username"])) {

            ?>

                // Open the add customer user account modal with pre populated fields from session
                createAccount("<?php echo $_SESSION["customer_first_name"]; ?>", "<?php echo $_SESSION["customer_last_name"]; ?>", "<?php echo $_SESSION["customer_phone_number"]; ?>", "<?php echo $_SESSION["customer_email_address"]; ?>", "<?php echo $_SESSION["customer_postal_address"]; ?>", "<?php echo $_SESSION["customer_user_account_username"]; ?>");

                // Remove error message in the add customer user account modal
                removeErrorMessage("add-customer-user-account");

                // Show error message in the add cusotmer user account modal from session
                showErrorMessage("add-customer-user-account", "<?php echo $_SESSION["add_customer_user_account_error"]; ?>");

            <?php

            }

            // Unset all of the temp session variables for this page
            // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
            unset($_SESSION["show_success_notification"], $_SESSION["login_customer_user_account_error"], $_SESSION["customer_user_account_username"], $_SESSION["add_customer_user_account_error"], $_SESSION["customer_first_name"], $_SESSION["customer_last_name"], $_SESSION["customer_phone_number"], $_SESSION["customer_email_address"], $_SESSION["customer_postal_address"], $_SESSION["customer_user_account_username"]);

            // Check if the model filter isset and not null or equal to any
            if (isset($modelFilter) && $modelFilter != null && $modelFilter != "any") {

            ?>
                
                // Update the filter inputs with the model filter value
                updateFilterInputs("../../lib/update_cars_filters.php", true, true, true, false, true, "<?php echo $modelFilter; ?>", true);

            <?php

            } else {

            ?>

                // Update the filter inputs without the model filter value
                updateFilterInputs("../../lib/update_cars_filters.php", true, true, true, false, false, null, true);

            <?php

            }

            ?>
        </script>

</body>

</html>