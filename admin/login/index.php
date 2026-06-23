<?php

// Start the PHP session
session_start();

// Check if the user is logged into the system as an admin
if (isset($_SESSION["logged_in"], $_SESSION["is_admin"], $_SESSION["username"], $_SESSION["user_account_id"])) {
  // Check if the user is an admin
  if ($_SESSION["is_admin"]) {
    // If they are redirect them to the dashboard page as they are already logged in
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
}

// Check if the session variable is set for the admin login username
if (isset($_SESSION["admin_login_username"])) {
  // Set the username variable
  $username = $_SESSION["admin_login_username"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../../styles.css">
  <title>CarCulture Classics: Login</title>
</head>

<body class="bg-gray-200 flex justify-center items-center h-screen">
  <!-- Import JavaScript scripts -->
  <script src="../../lib/scripts/misc.js"></script>

  <div class="bg-white p-8 rounded shadow-lg max-w-md w-full">
    <div class="flex justify-center mb-6">
      <img src="../../assets/blue-transparent-logo.png" alt="CarCulture Classics Logo" class="w-9/12">
    </div>

    <div id="admin-login">
      <!-- Login form -->
      <form action="submit_login_request.php" method="POST">
        <div class="mb-4">
          <label class="block text-gray-700">Username</label>
          <input type="text" name="username" class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan-700" placeholder="Enter your username" value="<?php if (isset($username) && $username) echo $username; ?>" required>
        </div>
        <div class="mb-6">
          <label class="block text-gray-700">Password</label>
          <input type="password" name="password" class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:border-cyan700" placeholder="Enter your password" required>
        </div>
        <p class="error-message text-red-500 text-sm mb-4 text-center"></p>
        <input name="login_button" type="submit" value="Login" class="login-button w-full bg-cyan-700 text-white rounded-md py-2 px-4 hover:bg-cyan-700 focus:outline-none cursor-pointer focus:bg-cyan-700">
      </form>
    </div>
  </div>

  <script>
    <?php

    // If login has failed
    if (isset($_SESSION["admin_login_error"])) {

    ?>

      // Show error message in the login form from session
      showErrorMessage("admin-login", "<?php echo $_SESSION["admin_login_error"]; ?>");

    <?php

    }
    
    // Unset temp session variables for this page
    // Unset function reference: Php.net. (2024). PHP: unset - Manual. [online] Available at: https://www.php.net/manual/en/function.unset.php#:~:text=unset()%20destroys%20the%20specified,the%20local%20variable%20is%20destroyed. [Accessed 16 May 2024].
    unset($_SESSION["admin_login_error"], $_SESSION["admin_login_username"]);

    ?>
  </script>

</body>

</html>