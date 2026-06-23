<?php

/*
 * validation.php
 *
 * This PHP file contains functions for validating different types of data for the system.
 */

/**
 * Check if a value is a valid identifier key.
 *
 * This function checks if the given value is a valid identifier key,
 * typically used to identify records in the database. It also ensures
 * that the value is greater than 0.
 *
 * @param mixed $value The value to check.
 * @return mixed|false The filtered value if valid and greater than 0, false otherwise.
 */
function is_identifier_key($value)
{
    // Check if the value is less than or equal to 0
    if ($value <= 0) {
        return false;
    }
    
    // Validate the value as an integer
    // Filter var function reference: Php.net. (2020). PHP: filter_var - Manual. [online] Available at: https://www.php.net/manual/en/function.filter-var.php [Accessed 21 May 2024].
    $result = filter_var($value, FILTER_VALIDATE_INT);

    return $result;
}

/**
 * Check if a value is a valid name.
 *
 * This function checks if the given value consists only of alphabetic characters
 * and whitespace.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid name, false otherwise.
 */
function is_name($value)
{
    // Use regular expression to validate the value as alphabetic characters and whitespace only
    // Preq match function reference: Php.net. (2024). PHP: preg_match - Manual. [online] Available at: https://www.php.net/manual/en/function.preg-match.php#:~:text=preg_match()%20returns%201%20if,not%2C%20or%20false%20on%20failure.&text=This%20function%20may%20return%20Boolean,value%20which%20evaluates%20to%20false%20. [Accessed 21 May 2024].
    if (preg_match('/^[a-zA-Z\s]+$/', $value)) {
        return true;
    }

    return false;
}

/**
 * Check if a value is a valid model name.
 *
 * This function checks if the given value consists only of word characters,
 * including letters, digits, and underscores, as well as whitespace.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid model name, false otherwise.
 */
function is_model($value)
{
    // Use regular expression to validate the value as word characters and whitespace only
    // Preq match function reference: Php.net. (2024). PHP: preg_match - Manual. [online] Available at: https://www.php.net/manual/en/function.preg-match.php#:~:text=preg_match()%20returns%201%20if,not%2C%20or%20false%20on%20failure.&text=This%20function%20may%20return%20Boolean,value%20which%20evaluates%20to%20false%20. [Accessed 21 May 2024].
    if (preg_match("/^[\w\s]+$/", $value)) {
        return true;
    }

    return false;
}

/**
 * Check if a value consists only of whitespace characters.
 *
 * This function trims the given value and checks if it becomes empty after trimming,
 * indicating that it consists only of whitespace characters.
 *
 * @param string $value The value to check.
 * @return bool True if the value consists only of whitespace characters, false otherwise.
 */
function only_whitespaces($value)
{
    // Trim the value to remove leading and trailing whitespace
    // Trim function reference: Php.net. (2023). PHP: trim - Manual. [online] Available at: https://www.php.net/manual/en/function.trim.php [Accessed 21 May 2024].
    $trimmed = trim($value);

    // Check if the trimmed value is empty
    if (empty($trimmed)) {
        return true;
    }

    return false;
}

/**
 * Check if a value is a valid year.
 *
 * This function checks if the given value is a valid year in YYYY format,
 * and falls within the range from 1900 to the current year.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid year, false otherwise.
 */
function is_year($value)
{
    // Use regular expression to validate the value as a four-digit year
    // Preq match function reference: Php.net. (2024). PHP: preg_match - Manual. [online] Available at: https://www.php.net/manual/en/function.preg-match.php#:~:text=preg_match()%20returns%201%20if,not%2C%20or%20false%20on%20failure.&text=This%20function%20may%20return%20Boolean,value%20which%20evaluates%20to%20false%20. [Accessed 21 May 2024].
    if (!preg_match('/^\d{4}$/', $value)) {
        return false;
    }

    // Define the minimum and maximum allowable years
    $min = 1900;
    $max = date("Y");

    // Check if the value falls within the allowable range
    if ($value < $min || $value > $max) {
        return false;
    }

    return true;
}


/**
 * Check if a value is a valid registration number.
 *
 * This function checks if the given value is a valid registration number, which typically consists
 * of alphanumeric characters and whitespace, and does not exceed 7 characters in length.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid registration number, false otherwise.
 */
function is_registration_number($value)
{
    // Check if the length of the value exceeds 7 characters
    // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
    if (strlen($value) > 7) {
        return false;
    }

    // Use regular expression to validate the value as alphanumeric characters and whitespace only
    // Preq match function reference: Php.net. (2024). PHP: preg_match - Manual. [online] Available at: https://www.php.net/manual/en/function.preg-match.php#:~:text=preg_match()%20returns%201%20if,not%2C%20or%20false%20on%20failure.&text=This%20function%20may%20return%20Boolean,value%20which%20evaluates%20to%20false%20. [Accessed 21 May 2024].
    if (!preg_match('/^[a-zA-Z0-9\s]*$/', $value)) {
        return false;
    }

    // Check if there are any characters in the value that are not alphanumeric or whitespace
    // Preq match function reference: Php.net. (2024). PHP: preg_match - Manual. [online] Available at: https://www.php.net/manual/en/function.preg-match.php#:~:text=preg_match()%20returns%201%20if,not%2C%20or%20false%20on%20failure.&text=This%20function%20may%20return%20Boolean,value%20which%20evaluates%20to%20false%20. [Accessed 21 May 2024].
    if (preg_match('/[^\w\s]/', $value)) {
        return false;
    }

    return true;
}

/**
 * Check if a value is a valid date.
 *
 * This function checks if the given value is a valid date in 'Y-m-d' format and ensures
 * that it does not represent a date in the future.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid date, false otherwise.
 */
function is_date($value)
{
    // Attempt to create a DateTime object from the value
    // Create from format function reference: Php.net. (2024). PHP: DateTime::createFromFormat - Manual. [online] Available at: https://www.php.net/manual/en/datetime.createfromformat.php [Accessed 21 May 2024].
    $valueDate = DateTime::createFromFormat('Y-m-d', $value);
    // Get the current date
    $today = new DateTime();

    // Check if the value represents a date in the future
    if ($valueDate > $today) {
        return false;
    }

    return true;
}

/**
 * Check if a value is a valid email address.
 *
 * This function checks if the given value is a valid email address, ensuring that
 * it does not exceed 255 characters in length and passes the FILTER_VALIDATE_EMAIL filter.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid email address, false otherwise.
 */
function is_email_address($value)
{
    // Check if the length of the value exceeds 255 characters
    // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
    if (strlen($value) > 255) {
        return false;
    }

    // Use filter_var function to validate the value as an email address
    // Filter var function reference: Php.net. (2020). PHP: filter_var - Manual. [online] Available at: https://www.php.net/manual/en/function.filter-var.php [Accessed 21 May 2024].
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    return true;
}

/**
 * Check if a value is a valid phone number.
 *
 * This function checks if the given value is a valid phone number in the UK format,
 * starting with '01', '02', or '07', followed by 9 digits.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid phone number, false otherwise.
 */
function is_phone_number($value)
{
    // Define the pattern for a valid phone number
    $pattern = '/^(01|02|07)\d{9}$/';

    // Check if the value matches the defined pattern
    // Preq match function reference: Php.net. (2024). PHP: preg_match - Manual. [online] Available at: https://www.php.net/manual/en/function.preg-match.php#:~:text=preg_match()%20returns%201%20if,not%2C%20or%20false%20on%20failure.&text=This%20function%20may%20return%20Boolean,value%20which%20evaluates%20to%20false%20. [Accessed 21 May 2024].
    if (preg_match($pattern, $value)) {
        return true;
    }

    return false;
}

/**
 * Check if a value is a valid postal address.
 *
 * This function checks if the given value is a valid postal address, ensuring that
 * it does not exceed 255 characters in length and consists only of alphanumeric
 * characters, whitespace, and commas.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid postal address, false otherwise.
 */
function is_postal_address($value)
{
    // Check if the length of the value exceeds 255 characters
    // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
    if (strlen($value) > 255) {
        return false;
    }

    // Use regular expression to validate the value as alphanumeric characters, whitespace, and commas only
    // Preq match function reference: Php.net. (2024). PHP: preg_match - Manual. [online] Available at: https://www.php.net/manual/en/function.preg-match.php#:~:text=preg_match()%20returns%201%20if,not%2C%20or%20false%20on%20failure.&text=This%20function%20may%20return%20Boolean,value%20which%20evaluates%20to%20false%20. [Accessed 21 May 2024].
    if (!preg_match('/^[a-zA-Z0-9\s,]+$/', $value)) {
        return false;
    }

    return true;
}

/**
 * Check if a value is a valid username.
 *
 * This function checks if the given value is a valid username, ensuring that
 * it does not exceed 255 characters in length and consists only of alphanumeric
 * characters and underscores.
 *
 * @param string $value The value to check.
 * @return bool True if the value is a valid username, false otherwise.
 */
function is_username($value)
{
    // Check if the length of the value exceeds 255 characters
    // Strlen function reference: Php.net. (2024). PHP: strlen - Manual. [online] Available at: https://www.php.net/manual/en/function.strlen.php [Accessed 16 May 2024].
    if (strlen($value) > 255) {
        return false;
    }

    // Use regular expression to validate the value as alphanumeric characters and underscores only
    // Preq match function reference: Php.net. (2024). PHP: preg_match - Manual. [online] Available at: https://www.php.net/manual/en/function.preg-match.php#:~:text=preg_match()%20returns%201%20if,not%2C%20or%20false%20on%20failure.&text=This%20function%20may%20return%20Boolean,value%20which%20evaluates%20to%20false%20. [Accessed 21 May 2024].
    if (!preg_match("/^[a-zA-Z0-9_]+$/", $value)) {
        return false;
    }

    return true;
}

?>