<?php

// Start the PHP session
session_start();

// Check if the user is logged into the system as an admin
if (!isset($_SESSION["logged_in"], $_SESSION["is_admin"], $_SESSION["username"], $_SESSION["user_account_id"]) || !$_SESSION["is_admin"]) {
    // If failed redirect the user to the login page
    // Check if the login/index.php file exists and is readable
    if (file_exists("../../../login/index.php") && is_readable("../../../login/index.php")) {
        // Redirect the user to the login page
        header("Location: ../../../login/index.php");
        
        // Exit the script
        exit;
    }

    // If failed exit and display relevant error message
    exit("Unable to load page: Login");
}

// Check if the db_connection.php file exists and is readable
if (file_exists("../../../../lib/database/db_connection.php") && is_readable("../../../../lib/database/db_connection.php")) {
    // Include the db_connection.php file
    include "../../../../lib/database/db_connection.php";
} else {
     // If failed exit and display relevant error message
    exit("Unable to load dependency file: db_connection.php");
}

// Check if the user_accounts.php file exists and is readable
if (file_exists("../../../../lib/database/user_accounts.php") && is_readable("../../../../lib/database/user_accounts.php")) {
    // Include the user_accounts.php file
    include "../../../../lib/database/user_accounts.php";
} else {
     // If failed exit and display relevant error message
    exit("Unable to load dependency file: user_accounts.php");
}

// Check if the customers.php file exists and is readable
if (file_exists("../../../../lib/database/customers.php") && is_readable("../../../../lib/database/customers.php")) {
    // Include the customers.php file
    include "../../../../lib/database/customers.php";
} else {
     // If failed exit and display relevant error message
    exit("Unable to load dependency file: customers.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../../styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <title>CarCulture Classics: Manage customer accounts</title>
</head>

<body class="bg-gray-100">
    <!-- Import javascript scripts -->
    <script src="../../../../lib/scripts/misc.js"></script>
    <script src="../../../../lib/scripts/settings.js"></script>

    <div class="bg-cyan-700 text-white p-4 w-full flex justify-between items-center">
        <!-- Burger menu button for mobile view only -->
        <div class="md:hidden">
            <button class="burger-menu text-white px-4 rounded-md flex items-center text-4xl" onclick="openMenu()">
                <i class="fas fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- Company logo in the banner of the website -->
        <picture>
            <source media="(max-width: 980px)" srcset="../../../../assets/white-transparent-logo.png">
            <img class="h-12" src="../../../../assets/left-white-transparent-logo.png" alt="Car Culture Classics Logo">
        </picture>

        <!-- Navigation bar for non mobile view only -->
        <div class="flex align-center">
            <ul class="hidden md:flex items-center space-x-6 font-bold px-4">
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../../dashboard/index.php">Home</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../../customers/index.php">Customers</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../../suppliers/index.php">Suppliers</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../../orders/index.php">Orders</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../../reporting/index.php">Reporting</a>
                </li>
                <li>
                    <a class="flex transition duration-300 border-b-2 border-transparent text-white hover:cursor-pointer hover:border-white" href="../../../settings/index.php">Settings</a>
                </li>
            </ul>
            <!-- Logout button -->
            <div class="ml-4">
                <form action="../../../../lib/logout.php" method="POST">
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
                <a href="../../../dashboard/index.php" class="p-2 flex justify-center">Home</a>
            </li>
            <li>
                <a href="../../../customers/index.php" class="p-2 flex justify-center">Customers</a>
            </li>
            <li>
                <a href="../../../suppliers/index.php" class="p-2 flex justify-center">Suppliers</a>
            </li>
            <li>
                <a href="../../../orders/index.php" class="p-2 flex justify-center">Orders</a>
            </li>
            <li>
                <a href="../../../reporting/index.php" class="p-2 flex justify-center">Reporting</a>
            </li>
            <li>
                <a href="../../../settings/index.php" class="p-2 flex justify-center">Settings</a>
            </li>
        </ul>
    </div>  

    <!-- Page body -->
    <div class="container mx-auto py-8">
        <div class="mb-8">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold">Customer User Accounts:</h2>
            </div>

            <hr class="mb-4 h-0.5 border-gray-400">

            <!-- Table showing all customer user account information -->
            <table class="w-full border-1 border-black border-opacity-100 border-solid text-center">
                <thead>
                    <tr class="bg-cyan-700 text-white">
                        <th class="border border-black px-4 py-2">ID</th>
                        <th class="border border-black px-4 py-2">Username</th>
                        <th class="border border-black px-4 py-2">Customer</th>
                        <th class="border border-black px-4 py-2">Reset Password</th>
                        <th class="border border-black px-4 py-2">Change Username</th>
                        <th class="border border-black px-4 py-2">Change Customer</th>
                        <th class="border border-black px-4 py-2">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    // Fetch all customer user accounts from  the database
                    $userAccounts = fetch_all_user_accounts($database);

                    // Check if there are any customer user accounts on the system
                    if (empty($userAccounts)) {

                    ?>

                        <!-- If there are no customer user accounts in the system show message and add customer user account button -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="7">

                                <p class="mb-4">There are no customer user accounts on the system, why not add one!</p>
                                <button class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="addCustomerUserAccount(); removeErrorMessage('add-customer-user-account');">
                                    ADD CUSTOMER USER ACCOUNT
                                </button>

                            </td>
                        </tr>

                        <?php

                    } else {
                        
                        // Loop through each customer user account
                        foreach ($userAccounts as $userAccount) {
                            
                            // Check if a customer is linked to the user account
                            // Set the customer label and customer id
                            if ($userAccount["customer_id"] == null) {
                                $customerLabel = " ";
                                $customerId = "none";
                            } else {
                                $customerLabel = $userAccount["customer_id"] . ": " . $userAccount["first_name"] . " " . $userAccount["last_name"];
                                $customerId = $userAccount["customer_id"];
                            }

                        ?>  
                            <!-- Insert a row into the table with the customer user account information -->
                            <tr class="bg-gray-100">
                                <td class="border border-black px-4 py-2"><?php echo $userAccount["id"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $userAccount["username"]; ?></td>
                                <td class="border border-black px-4 py-2"><?php echo $customerLabel ?></td>
                                <td class="border border-black px-4 py-2">
                                    <!-- Edit customer user account password button -->
                                    <div class="flex items-center justify-center">
                                        <button onclick="editCustomerAccountPassword('<?php echo $userAccount['id']; ?>'); removeErrorMessage('edit-customer-user-account-password');"><i class="fas fa-pen"></i></button>
                                    </div>
                                </td>
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <!-- Edit customer user account username button -->
                                        <button onclick="editCustomerUserAccountUsername('<?php echo $userAccount['id']; ?>', '<?php echo $userAccount['username']; ?>', '<?php echo $userAccount['username']; ?>'); removeErrorMessage('edit-customer-user-account-username');"><i class="fas fa-pen"></i></button>
                                    </div>
                                </td>
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <!-- Edit customer user account customer button -->
                                        <button onclick="editCustomerUserAccountCustomer('<?php echo $userAccount['id']; ?>', '<?php echo $customerId; ?>', '<?php echo $customerId; ?>', '<?php echo $customerLabel; ?>'); removeErrorMessage('edit-customer-user-account-customer');"><i class="fas fa-pen"></i></button>
                                    </div>
                                </td>
                                <td class="border border-black px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <!-- Delete customer user account button -->
                                        <button onclick="deleteCustomerUserAccount('<?php echo $userAccount['id']; ?>', '<?php echo $customerId; ?>'); removeErrorMessage('delete-customer-user-account');"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php

                        }

                        ?>

                        <!-- Add customer user account button -->
                        <tr class="bg-gray-100">
                            <td class="border border-black px-4 py-4" colspan="7">
                                <button class="select-none transition-all disabled:opacity-50 disabled:shadow-none disabled:pointer-events-none text-xs font-bold py-3 px-6 bg-cyan-700 text-white hover:cursor-pointer active:opacity-[0.85] rounded-full" onclick="addCustomerUserAccount(); removeErrorMessage('add-customer-user-account');">
                                    ADD CUSTOMER USER ACCOUNT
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

    <!-- Add New Customer User Account Modal -->
    <div id="add-customer-user-account" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('add-customer-user-account')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Add Customer User Account</h2>
            <form action="add.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">Customer</label>
                    <select name="customer" class="customer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" required>

                        <?php

                        // Fetch all customers without user accounts from the database
                        $customers = fetch_customers_without_user_account($database);

                        // Check if there are any customers without user accounts on the system
                        if (empty($customers)) {

                        ?>
                            <!-- Create an option to inform user that there are no customers to choose from -->
                            <option value="" disabled selected>No customers to choose from</option>
                            <!-- Add option to no link a customer to this account -->
                            <option value="none">Do not link to customer</option>

                        <?php

                        } else {

                        ?>
                            
                            <option value="" disabled selected>Select Customer</option>
                            <!-- Add option to no link a customer to this account -->
                            <option value="none">Do not link to customer</option>

                            <?php

                            // Loop through each customer
                            foreach ($customers as $customer) {

                            ?>

                                <!-- Create option to select the customer -->
                                <option value="<?php echo $customer["id"]; ?>"><?php echo $customer["id"] . ": " . $customer["first_name"] . " " . $customer["last_name"]; ?></option>

                        <?php

                            }
                        }

                        ?>

                    </select>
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
                <button name="add_customer_user_account_button" type="submit" class="add-customer-user-account-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Submit</button>
            </form>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div id="edit-customer-user-account-password" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('edit-customer-user-account-password')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Change customer account password</h2>
            <form action="edit.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">New Password *</label>
                    <input type="password" name="new_password" class="new-password w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter new password" autocomplete="FALSE" maxlength="255" required>
                </div>
                <div class="mb-4">
                    <label class="block text-black">Confirm New Password *</label>
                    <input type="password" name="confirm_new_password" class="confirm-new-password w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Confirm new password" autocomplete="FALSE" maxlength="255" required>
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="edit_customer_user_account_password_button" type="submit" class="edit-customer-user-account-password-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Change</button>
            </form>
        </div>
    </div>

    <!-- Change username -->
    <div id="edit-customer-user-account-username" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('edit-customer-user-account-username')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Change Customer User Account Username</h2>
            <form action="edit.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">Username *</label>
                    <input type="text" name="username" class="username w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" pattern="[a-zA-Z0-9_]+" placeholder="Enter username" autocomplete="FALSE" maxlength="255" title="Usernames must contain only alpabetical characters, underscores and numbers and be no longer than 255 characters long." required>
                    <input type="hidden" name="previous_username" class="previous-username">
                </div>
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="edit_customer_user_account_username_button" type="submit" class="edit-customer-user-account-username-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Save</button>
            </form>
        </div>
    </div>

    <!-- Change customer -->
    <div id="edit-customer-user-account-customer" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="relative bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <button class="absolute top-0 right-0 m-4" onclick="hideElement('edit-customer-user-account-customer')"><i class="fas fa-times"></i></button>
            <h2 class="text-2xl font-bold mb-6 text-center">Change Customer User Account Customer</h2>
            <form action="edit.php" method="POST">
                <div class="mb-4">
                    <label class="block text-black">Customer</label>
                    <select name="customer" class="customer w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" required>

                        <?php

                        // Fetch all customers without user accounts from the database
                        $customers = fetch_customers_without_user_account($database);   

                        // Check if there are any customers without user accounts in the system
                        if (empty($customers)) {

                        ?>

                            <!-- Create an option to inform user that there are no customers to choose from -->
                            <option value="" disabled selected>No customers to choose from</option>
                            <!-- Add option to no link a customer to this account -->
                            <option value="none">Do not link to customer</option>

                        <?php

                        } else {

                        ?>

                            <option value="" disabled selected>Select Customer</option>
                            <!-- Add option to no link a customer to this account -->
                            <option value="none">Do not link to customer</option>

                            <?php

                            // Loop through each customer
                            foreach ($customers as $customer) {

                            ?>

                                <!-- Create option to select the customer -->
                                <option value="<?php echo $customer["id"]; ?>"><?php echo $customer["id"] . ": " . $customer["first_name"] . " " . $customer["last_name"]; ?></option>

                        <?php

                            }
                        }

                        ?>

                    </select>
                </div>
                <input name="previous_customer" type="hidden" class="previous-customer">
                <input name="customer_label" type="hidden" class="customer-label">
                <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
                <button name="edit_customer_user_account_customer_button" type="submit" class="edit-customer-user-account-customer-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Save</button>
            </form>
        </div>
    </div>

    <!-- Delete Customer User Account Modal -->
    <div id="delete-customer-user-account" class="hidden fixed inset-0 overflow-y-auto items-center justify-center bg-black bg-opacity-60">
        <div class="bg-gray-100 sm:w-3/4 md:w-1/2 lg:w-1/3 rounded shadow-lg p-8">
            <h2 class="text-2xl font-bold mb-6 text-center">Are you sure you want to remove this customer user account?</h2>
            <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
            <div class="flex justify-center items-center">
                <div class="w-full pr-1.5">
                    <form action="delete.php" method="POST">
                        <input name="customer" type="hidden" class="customer">
                        <button name="delete_customer_user_account_button" type="submit" class="delete-customer-user-account-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">Yes</button>
                    </form>
                </div>
                <div class="w-full pl-1.5">
                    <button onclick="hideElement('delete-customer-user-account')" class="w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none focus:bg-cyan-700">No</button>
                </div>
            </div>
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
            // If adding a customer user account fails
        } else if (isset($_SESSION["add_customer_user_account_error"], $_SESSION["customer_user_account_username"])) {
            // Check if the user account needs to have a customer linked to it
            if (isset($_SESSION["customer_user_account_customer_id"])) {

            ?>

                // Open add customer user account modal with pre populated fields with the customer id from session
                addCustomerUserAccount("<?php echo $_SESSION["customer_user_account_username"]; ?>", "<?php echo $_SESSION["customer_user_account_customer_id"]; ?>");

            <?php

            } else {

            ?>

                // Open add customer user account modal with pre populated fields without the customer id from session
                addCustomerUserAccount("<?php echo $_SESSION["customer_user_account_username"]; ?>");

            <?php

            }

            ?>

            // Remove error message in the add customer user account modal from session
            removeErrorMessage("add-customer-user-account");

            // Show error message in the add customer user account modal from session
            showErrorMessage("add-customer-user-account", "<?php echo $_SESSION["add_customer_user_account_error"]; ?>");

        <?php
            // If editting a customer user account username fails
        } else if (isset($_SESSION["edit_customer_user_account_username_error"], $_SESSION["customer_user_account_username"], $_SESSION["customer_user_account_previous_username"], $_SESSION["customer_user_account_id"])) {

        ?>

            // Open the edit customer user account username modal with pre populated fields from session
            editCustomerUserAccountUsername("<?php echo $_SESSION["customer_user_account_id"]; ?>", "<?php echo $_SESSION["customer_user_account_username"]; ?>", "<?php echo $_SESSION["customer_user_account_previous_username"]; ?>");

            // Remove error message in the edit customer user account username modal
            removeErrorMessage("edit-customer-user-account-username");

            // Show error message in edit customer user account username modal from session 
            showErrorMessage("edit-customer-user-account-username", "<?php echo $_SESSION["edit_customer_user_account_username_error"]; ?>");

        <?php
            // If edit customer user account password fails
        } else if (isset($_SESSION["edit_customer_user_account_password_error"], $_SESSION["customer_user_account_id"])) {

        ?>

            // Open edit customer user account password modal with pre populated fields from session
            editCustomerAccountPassword("<?php echo $_SESSION["customer_user_account_id"]; ?>");

            // Remove error message in the edit customer user account password modal
            removeErrorMessage("edit-customer-user-account-password");

            // Show error message in edit customer user account password modal from session
            showErrorMessage("edit-customer-user-account-password", "<?php echo $_SESSION["edit_customer_user_account_password_error"]; ?>");


        <?php
            // If editting a customer user account customer fails
        } else if (isset($_SESSION["edit_customer_user_account_customer_error"], $_SESSION["customer_user_account_id"], $_SESSION["customer_user_account_previous_customer"], $_SESSION["customer_user_account_customer_label"])) {

        ?>

            // Open the edit customer user account customer modal with pre populated fields from session
            editCustomerUserAccountCustomer("<?php echo $_SESSION["customer_user_account_id"]; ?>", "<?php echo $_SESSION["customer_user_account_customer"]; ?>", "<?php echo $_SESSION["customer_user_account_previous_customer"]; ?>", "<?php echo $_SESSION["customer_user_account_customer_label"]; ?>");

            // Remove error message in the edit customer user account customer modal
            removeErrorMessage("edit-customer-user-account-customer");

            // Show error message in edit customer user account customer modal from session
            showErrorMessage("edit-customer-user-account-customer", "<?php echo $_SESSION["edit_customer_user_account_customer_error"]; ?>");

        <?php

            // If deleting a customer user account fails
        } else if (isset($_SESSION["delete_customer_user_account_error"], $_SESSION["customer_user_account_id"])) {

        ?>

            // Open the delete customer user account modal with pre populated fields from session
            deleteCustomerUserAccount("<?php echo $_SESSION["customer_user_account_id"]; ?>", "<?php echo $_SESSION["customer_user_account_customer"]; ?>");

            // Remove error messsage in the delete customer user account modal
            removeErrorMessage("delete-customer-user-account");

            // Show error message in delete customer user account modal from session
            showErrorMessage("delete-customer-user-account", "<?php echo $_SESSION["delete_customer_user_account_error"]; ?>");

        <?php

        }

        // Unset all of the temp session variables for this page
        unset($_SESSION["show_success_notification"], $_SESSION["add_customer_user_account_error"], $_SESSION["edit_customer_user_account_username_error"], $_SESSION["edit_customer_user_account_password_error"], $_SESSION["edit_customer_user_account_customer_error"], $_SESSION["delete_customer_user_account_error"], $_SESSION["customer_user_account_username"], $_SESSION["customer_user_account_previous_username"], $_SESSION["customer_user_account_id"], $_SESSION["customer_user_account_previous_customer"], $_SESSION["customer_user_account_customer_label"], $_SESSION["customer_user_account_customer_id"]);

        ?>
    </script>
</body>

</html>