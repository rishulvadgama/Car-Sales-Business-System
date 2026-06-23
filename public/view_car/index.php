<?php

// Start the PHP session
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

// Check if the formatting.php file exists and is readable
if (file_exists("../../lib/formatting.php") && is_readable("../../lib/formatting.php")) {
    // Include the formatting.php file
    include "../../lib/formatting.php";
} else {
    // If failed exit and display relevant error message
    exit("Unable to load dependency file: formatting.php");
}

// Fetch the car from the database
$car = fetch_cars($database, null, null, $carId)[0];

// Assign default car data values
$manufacturer = $car["manufacturer"];
$model = $car["model"];
$fuelType = $car["fuel_type"];
$year = $car["year"];
$registrationNumber = $car["registration_number"];
$mileage = $car["mileage"];
$profilePicture = $car["profile_picture"];
$targetSalePrice = $car["target_sale_price"];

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
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../dashboard/index.php">Cars</a>
                </li>
                <?php

                // Check if a user is logged into the system
                if ($loggedIn) {

                ?>      

                    <!-- Show the your account button in the navigation bar -->
                    <li>
                        <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="">Your Account</a>
                    </li>

                <?php

                }

                ?>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../admin/index.php">Admin Portal</a>
                </li>
            </ul>
            <?php

            // Check if a user is logged into the system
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

    <!-- Mobile navigation bar -->
    <div id="mobile-nav" class="hidden md:hidden bg-cyan-700 text-white p-4">
        <ul class="space-y-2">
            <li>
                <a href="../dashboard/index.php" class="p-2 flex justify-center">Cars</a>
            </li>
            <?php

            // Check if a user is logged into the system
            if ($loggedIn) {

            ?>

                <!-- Show the your account button in the navigation bar -->
                <li>
                    <a href="" class="p-2 flex justify-center">Your Account</a>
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
    <div class="flex items-center justify-center mt-8">
        <div class="flex flex-col w-full max-w-4xl">
            <!-- Product Display -->
            <div class="flex flex-row">
                <!-- Left side (photo) -->
                <div class="w-1/2">
                    <img src="../../assets/car_profile_pictures/<?php echo $profilePicture; ?>" alt="Product Photo" class="w-full h-auto">
                </div>
                <!-- Right side (title, price, and button) -->
                <div class="w-1/2 p-8 bg-gray-100 flex flex-col justify-between">
                    <div>
                        <h2 class="text-2xl font-bold mb-4"><?php echo $manufacturer . " " . $model . " " . $year; ?></h2>
                        <p class="text-gray-700"><?php echo format_to_currency($targetSalePrice); ?></p>
                    </div>
                    <button class="bg-cyan-700 text-white font-bold py-2 px-4 rounded" onclick="purchaseCar(); removeErrorMessage('purchase-car');">
                        Purchase
                    </button>
                </div>
            </div>

            <!-- Product Specs -->
            <div class="mt-8">
                <h3 class="text-lg font-semibold mb-4">Car Specifications</h3>
                <hr class="mb-4 h-0.5 border-gray-400">
                <table class="w-full border-1 border-black border-opacity-100 border-solid text-center">
                    <tr class="text-black">
                        <td class="border border-black text-white px-4 py-2 bg-cyan-700 w-1/2">Manufacturer</td>
                        <td class="border border-black px-4 py-2 w-1/2">
                            <?php echo $manufacturer; ?>
                        </td>
                    </tr>
                    <tr class="text-black">
                        <td class="border border-black text-white px-4 py-2 bg-cyan-700 w-1/2">Model</td>
                        <td class="border border-black px-4 py-2 w-1/2">
                            <?php echo $model; ?>
                        </td>
                    </tr>
                    <tr class="text-black">
                        <td class="border border-black text-white px-4 py-2 bg-cyan-700 w-1/2">Fuel Type</td>
                        <td class="border border-black px-4 py-2 w-1/2">
                            <?php echo $fuelType; ?>
                        </td>
                    </tr>
                    <tr class="text-black">
                        <td class="border border-black text-white px-4 py-2 bg-cyan-700 w-1/2">Year</td>
                        <td class="border border-black px-4 py-2 w-1/2">
                            <?php echo $year; ?>
                        </td>
                    </tr>
                    <tr class="text-black">
                        <td class="border border-black text-white px-4 py-2 bg-cyan-700 w-1/2">Registration Number</td>
                        <td class="border border-black px-4 py-2 w-1/2">
                            <?php echo $registrationNumber; ?>
                        </td>
                    </tr>
                    <tr class="text-black">
                        <td class="border border-black text-white px-4 py-2 bg-cyan-700 w-1/2">Mileage</td>
                        <td class="border border-black px-4 py-2 w-1/2">
                            <?php echo format_to_mileage($mileage); ?>
                        </td>
                    </tr>

                </table>
            </div>
            <!-- Contact us message -->
            <div class="mt-8 text-center mb-8">
                <p>Any other enquires please contact us</p>
            </div>
        </div>
    </div>

    <!-- Purchase Car Modal -->
    <div id="purchase-car" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to purchase this car?</h2>
            <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
            <div class="flex justify-center items-center">
                <div class="w-full pr-1.5">
                    <form action="submit_purchase_request.php" method="POST">
                        <button name="submit_purchase_request_button" type="submit" class="submit-purchase-request-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700" value="<?php echo $carId; ?>">Yes</button>
                    </form>
                </div>
                <div class="w-full pl-1.5">
                    <button onclick="hideElement('purchase-car')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
                </div>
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

            // Open the add cusotmer user account modal with pre populated fields from session
            createAccount("<?php echo $_SESSION["customer_first_name"]; ?>", "<?php echo $_SESSION["customer_last_name"]; ?>", "<?php echo $_SESSION["customer_phone_number"]; ?>", "<?php echo $_SESSION["customer_email_address"]; ?>", "<?php echo $_SESSION["customer_postal_address"]; ?>", "<?php echo $_SESSION["customer_user_account_username"]; ?>");

            // Remove error message in the add customer user account modal
            removeErrorMessage("add-customer-user-account");

            // Show error message in the add cusotmer user account modal from session
            showErrorMessage("add-customer-user-account", "<?php echo $_SESSION["add_customer_user_account_error"]; ?>");

        <?php
            
            // If purchasing a car fails
        } else if (isset($_SESSION["purchase_car_error"])) {

        ?>

            // Open the purchase car modal
            purchaseCar();

            // Remove error messsage in the purchase car modal
            removeErrorMessage("purchase-car");

            // Show error message in the purchase car modal from session
            showErrorMessage("purchase-car", "<?php echo $_SESSION["purchase_car_error"]; ?>");

        <?php

        }

        // Unset all of the temp session variables for this page
        // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
        unset($_SESSION["login_customer_user_account_error"], $_SESSION["customer_user_account_username"], $_SESSION["add_customer_user_account_error"], $_SESSION["customer_first_name"], $_SESSION["customer_last_name"], $_SESSION["customer_phone_number"], $_SESSION["customer_email_address"], $_SESSION["customer_postal_address"], $_SESSION["customer_user_account_username"], $_SESSION["purchase_car_error"]);

        ?>
    </script>

</body>

</html>