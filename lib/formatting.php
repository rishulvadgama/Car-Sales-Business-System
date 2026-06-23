<?php

/*
 * formatting.php
 *
 * This PHP file contains functions to format numeric values in a user-friendly way,
 * to help improve the presentation of numeric data for better user readability.
 */

/**
 * Format a numeric value as currency.
 *
 * This function takes a numeric value and formats it as currency, with two decimal places,
 * using dot as decimal separator and comma as thousands separator. It prepends the pound
 * sterling symbol to the formatted value.
 *
 * @param float|int $value The numeric value to format.
 * @return string|null The formatted value as a string or null if the input value is not numeric.
 */
function format_to_currency($value) {
    // Check if the input value is numeric
    if (!is_numeric($value)) {
        // If the value is not numeric, return null
        return null;
    }
    
    // Format the numeric value with two decimal places, using dot as decimal separator and comma as thousands separator
    // Number format function reference: Php.net. (2024). PHP: number_format - Manual. [online] Available at: https://www.php.net/manual/en/function.number-format.php [Accessed 21 May 2024].
    $formattedValue = number_format((float)$value, 2, ".", ",");
    
    // Prepend the pound sterling symbol to the formatted value
    $formattedValue = "£" . $formattedValue;

    // Return the formatted value
    return $formattedValue;
}

/**
 * Format a numeric value as mileage.
 *
 * This function takes a numeric value and formats it as mileage, adding commas to represent
 * thousands and appending "Miles" to the formatted value.
 *
 * @param float|int $value The numeric value to format.
 * @return string|null The formatted value as a string or null if the input value is not numeric.
 */
function format_to_mileage($value) {
    // Check if the input value is numeric
    if (!is_numeric($value)) {
        // If the value is not numeric, return null
        return null;
    }

    // Format the numeric value with commas to represent thousands and append "Miles"
    // Number format function reference: Php.net. (2024). PHP: number_format - Manual. [online] Available at: https://www.php.net/manual/en/function.number-format.php [Accessed 21 May 2024].
    $formattedValue = number_format($value) . " Miles";

    // Return the formatted value
    return $formattedValue;
}

?>
