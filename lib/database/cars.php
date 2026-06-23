<?php

/*
* cars.php
*
* This PHP file manages interactions with car-related tables in the database.
* It offers functions for fetching, adding, editing, and removing data from
* tables like cars, manufacturers, models, fuel types, and statuses.
*
*/

/**
 * Fetches cars from the database based on optional sorting and filtering parameters.
 *
 * @param PDO $database The PDO database connection.
 * @param string|null $sortBy The column to sort by.
 * @param string|null $filterBy The filter condition to apply.
 * @param int|null $carId The specific car ID to fetch.
 * @param int|null $statusId The specific status ID to filter by.
 * @return array The fetched cars as an associative array.
 */
function fetch_cars($database, $sortBy = null, $filterBy = null, $carId = null, $statusId = null)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct the SQL query to fetch cars and related data
        $sql = "SELECT cars.id, cars.manufacturer_id, cars.model_id, cars.fuel_type_id, cars.year, cars.registration_number, cars.mileage, cars.profile_picture, cars.purchase_price, cars.purchase_date, cars.target_sale_price, cars.final_sale_price, cars.status_id, manufacturers.manufacturer, models.model, fuel_types.fuel_type, statuses.status FROM cars INNER JOIN manufacturers ON cars.manufacturer_id = manufacturers.id INNER JOIN models ON cars.model_id = models.id INNER JOIN fuel_types ON cars.fuel_type_id = fuel_types.id INNER JOIN statuses ON cars.status_id = statuses.id";

        // Append WHERE clause for filtering if necessary
        if ($filterBy || $carId || $statusId) {
            $sql .= " WHERE ";
            $conditions = [];

            if ($filterBy) {
                $conditions[] = $filterBy;
            }

            if ($carId !== null) {
                $conditions[] = "cars.id = :car_id";
            }

            if ($statusId !== null) {
                $conditions[] = "cars.status_id = :status_id";
            }

            // Join filter conditions with AND
            $sql .= implode(" AND ", $conditions);
        }

        // Append ORDER BY clause if sorting is specified
        if ($sortBy) {
            $sql .= " ORDER BY " . $sortBy;
        }

        // Prepare and execute the SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters for specific car ID and status ID if provided
        if ($carId !== null) {
            $statement->bindParam(":car_id", $carId, PDO::PARAM_INT);
        }

        if ($statusId !== null) {
            $statement->bindParam(":status_id", $statusId, PDO::PARAM_INT);
        }

        // Execute the SQL statement
        $statement->execute();

        // Fetch all cars as associative array
        $cars = $statement->fetchAll(PDO::FETCH_ASSOC);

        // Return the fetched cars
        return $cars;
    } catch (PDOException) {
        // Do nothing in case of exception
    }

    // Return an empty array if an exception occurs or no cars are found
    return [];
}

/**
 * Adds a new car to the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $manufacturerId The ID of the manufacturer of the car.
 * @param int $modelId The ID of the model of the car.
 * @param int $year The year of the car.
 * @param string $registrationNumber The registration number of the car.
 * @param float $mileage The mileage of the car.
 * @param int $fuelTypeId The ID of the fuel type of the car.
 * @param string $profilePicture The profile picture URL of the car.
 * @param float $purchasePrice The purchase price of the car.
 * @param string $purchaseDate The purchase date of the car (in YYYY-MM-DD format).
 * @return bool True if the car was successfully added, false otherwise.
 */
function add_car($database, $manufacturerId, $modelId, $year, $registrationNumber, $mileage, $fuelTypeId, $profilePicture, $purchasePrice, $purchaseDate)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for adding a car
        $sql = "CALL add_car(:manufacturer_id, :model_id, :fuel_type_id, :year, :registration_number, :mileage, :profile_picture, :purchase_price, :purchase_date)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        $statement->bindParam(":model_id", $modelId);
        $statement->bindParam(":fuel_type_id", $fuelTypeId);
        $statement->bindParam(":year", $year);
        $statement->bindParam(":registration_number", $registrationNumber);
        $statement->bindParam(":mileage", $mileage);
        $statement->bindParam(":profile_picture", $profilePicture);
        $statement->bindParam(":purchase_price", $purchasePrice);
        $statement->bindParam(":purchase_date", $purchaseDate);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Car added successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to add car
}

/**
 * Edits an existing car in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $carId The ID of the car to be edited.
 * @param int $manufacturerId The ID of the manufacturer of the car.
 * @param int $modelId The ID of the model of the car.
 * @param int $year The year of the car.
 * @param string $registrationNumber The registration number of the car.
 * @param float $mileage The mileage of the car.
 * @param int $fuelTypeId The ID of the fuel type of the car.
 * @param float $purchasePrice The purchase price of the car.
 * @param string $purchaseDate The purchase date of the car (in YYYY-MM-DD format).
 * @param float $targetSalePrice The target sale price of the car.
 * @return bool True if the car was successfully edited, false otherwise.
 */
function edit_car($database, $carId, $manufacturerId, $modelId, $year, $registrationNumber, $mileage, $fuelTypeId, $purchasePrice, $purchaseDate, $targetSalePrice)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for editing a car
        $sql = "CALL edit_car(:car_id, :manufacturer_id, :model_id, :fuel_type_id, :year, :registration_number, :mileage, :purchase_price, :purchase_date, :target_sale_price)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":car_id", $carId);
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        $statement->bindParam(":model_id", $modelId);
        $statement->bindParam(":fuel_type_id", $fuelTypeId);
        $statement->bindParam(":year", $year);
        $statement->bindParam(":registration_number", $registrationNumber);
        $statement->bindParam(":mileage", $mileage);
        $statement->bindParam(":purchase_price", $purchasePrice);
        $statement->bindParam(":purchase_date", $purchaseDate);
        $statement->bindParam(":target_sale_price", $targetSalePrice);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Car edited successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to edit car
}

/**
 * Deletes a car from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $carId The ID of the car to be deleted.
 * @return bool True if the car was successfully deleted, false otherwise.
 */
function delete_car($database, $carId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for deleting a car
        $sql = "CALL delete_car(:car_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":car_id", $carId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Car deleted successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to delete car
}

/**
 * Deletes expenses related to a car from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $carId The ID of the car whose expenses are to be deleted.
 * @return bool True if the expenses were successfully deleted, false otherwise.
 */
function delete_car_expenses($database, $carId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for deleting car expenses
        $sql = "CALL delete_car_expenses(:car_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":car_id", $carId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Car expenses deleted successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to delete car expenses
}

/**
 * Fetches manufacturers from the database.
 *
 * @param PDO $database The PDO database connection.
 * @return array An array of manufacturers fetched from the database.
 */
function fetch_manufacturers($database)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for fetching manufacturers
        $sql = "CALL fetch_manufacturers()";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch all manufacturers as associative array
        $manufacturers = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the fetched manufacturers
        return $manufacturers;
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return []; // Return an empty array if an exception occurs
}


/**
 * Fetches manufacturers from the cars table in the database.
 *
 * @param PDO $database The PDO database connection.
 * @return array An array of manufacturers fetched from the cars table.
 */
function fetch_manufacturers_from_cars($database)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for fetching manufacturers from cars
        $sql = "CALL fetch_manufacturers_from_cars()";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch all manufacturers as associative array
        $manufacturers = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the fetched manufacturers
        return $manufacturers;
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return []; // Return an empty array if an exception occurs
}


/**
 * Fetches models of a manufacturer from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $manufacturerId The ID of the manufacturer whose models are to be fetched.
 * @return array An array of models belonging to the specified manufacturer.
 */
function fetch_manufacturer_models($database, $manufacturerId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for fetching manufacturer models
        $sql = "CALL fetch_manufacturer_models(:manufacturer_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch all models as associative array
        $models = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the fetched models
        return $models;
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return []; // Return an empty array if an exception occurs
}


/**
 * Fetches models of a manufacturer from the cars table in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $manufacturerId The ID of the manufacturer whose models are to be fetched.
 * @return array An array of models belonging to the specified manufacturer fetched from the cars table.
 */
function fetch_manufacturer_models_from_cars($database, $manufacturerId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for fetching manufacturer models from cars
        $sql = "CALL fetch_manufacturer_models_from_cars(:manufacturer_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch all models as associative array
        $models = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the fetched models
        return $models;
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return []; // Return an empty array if an exception occurs
}


/**
 * Fetches expenses from the database based on optional sorting and filtering parameters.
 *
 * @param PDO $database The PDO database connection.
 * @param string|null $sortBy The column to sort by.
 * @param string|null $filterBy The filter condition to apply.
 * @param int|null $carId The specific car ID to filter expenses by.
 * @return array The fetched expenses as an associative array.
 */
function fetch_expenses($database, $sortBy = null, $filterBy = null, $carId = null)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Construct the SQL query to fetch expenses and related data
        $sql = "SELECT expenses.id, expenses.supplier_id, expenses.description, expenses.expense_price, expenses.expense_date, suppliers.name FROM expenses INNER JOIN suppliers ON expenses.supplier_id = suppliers.id";

        // Append WHERE clause for filtering if necessary
        if ($filterBy || $carId) {
            $sql .= " WHERE ";
            $conditions = [];

            if ($filterBy) {
                $conditions[] = $filterBy;
            }

            if ($carId !== null) {
                $conditions[] = "expenses.car_id = :car_id";
            }

            // Join filter conditions with AND
            // Implode function reference: Php.net. (2024). PHP: implode - Manual. [online] Available at: https://www.php.net/manual/en/function.implode.php [Accessed 16 May 2024].
            $sql .= implode(" AND ", $conditions);
        }

        // Append ORDER BY clause if sorting is specified
        if ($sortBy) {
            $sql .= " ORDER BY " . $sortBy;
        }

        // Prepare and execute the SQL statement
        $statement = $database->prepare($sql);

        // Bind parameters for specific car ID if provided
        if ($carId !== null) {
            $statement->bindParam(":car_id", $carId, PDO::PARAM_INT);
        }

        // Execute the SQL statement
        $statement->execute();

        // Fetch all expenses as associative array
        $expenses = $statement->fetchAll(PDO::FETCH_ASSOC);

        // Return the fetched expenses
        return $expenses;
    } catch (PDOException) {
        // Do nothing in case of exception
    }

    return []; // Return an empty array if an exception occurs
}

/**
 * Edits the status of a car in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $carId The ID of the car to be edited.
 * @param int $statusId The ID of the new status for the car.
 * @param float $finalSalePrice The final sale price of the car (optional, defaults to 0).
 * @return bool True if the status of the car was successfully edited, false otherwise.
 */
function edit_car_status($database, $carId, $statusId, $finalSalePrice = 0)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for editing car status
        $sql = "CALL edit_car_status(:car_id, :status_id, :final_sale_price)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":car_id", $carId);
        $statement->bindParam(":status_id", $statusId);
        $statement->bindParam(":final_sale_price", $finalSalePrice);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Car status edited successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to edit car status
}


/**
 * Fetches statuses from the database.
 *
 * @param PDO $database The PDO database connection.
 * @return array An array of statuses fetched from the database.
 */
function fetch_statuses($database)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for fetching statuses
        $sql = "CALL fetch_statuses()";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch all statuses as associative array
        $statuses = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the fetched statuses
        return $statuses;
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return []; // Return an empty array if an exception occurs
}

/**
 * Adds an expense to the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $carId The ID of the car associated with the expense.
 * @param int $supplierId The ID of the supplier associated with the expense.
 * @param string $description The description of the expense.
 * @param float $expensePrice The price of the expense.
 * @param string $expenseDate The date of the expense (in YYYY-MM-DD format).
 * @return bool True if the expense was successfully added, false otherwise.
 */
function add_expense($database, $carId, $supplierId, $description, $expensePrice, $expenseDate)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for adding an expense
        $sql = "CALL add_expense(:car_id, :supplier_id, :description, :expense_price, :expense_date)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":car_id", $carId);
        $statement->bindParam(":supplier_id", $supplierId);
        $statement->bindParam(":description", $description);
        $statement->bindParam(":expense_price", $expensePrice);
        $statement->bindParam(":expense_date", $expenseDate);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Expense added successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to add expense
}

/**
 * Edits an existing expense in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $expenseId The ID of the expense to be edited.
 * @param int $supplierId The ID of the supplier associated with the expense.
 * @param string $description The description of the expense.
 * @param float $expensePrice The price of the expense.
 * @param string $expenseDate The date of the expense (in YYYY-MM-DD format).
 * @return bool True if the expense was successfully edited, false otherwise.
 */
function edit_expense($database, $expenseId, $supplierId, $description, $expensePrice, $expenseDate)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for editing an expense
        $sql = "CALL edit_expense(:expense_id, :supplier_id, :description, :expense_price, :expense_date)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":expense_id", $expenseId);
        $statement->bindParam(":supplier_id", $supplierId);
        $statement->bindParam(":description", $description);
        $statement->bindParam(":expense_price", $expensePrice);
        $statement->bindParam(":expense_date", $expenseDate);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Expense edited successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to edit expense
}

/**
 * Deletes an expense from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $expenseId The ID of the expense to be deleted.
 * @return bool True if the expense was successfully deleted, false otherwise.
 */
function delete_expense($database, $expenseId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for deleting an expense
        $sql = "CALL delete_expense(:expense_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":expense_id", $expenseId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Expense deleted successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to delete expense
}

/**
 * Fetches fuel types from the database.
 *
 * @param PDO $database The PDO database connection.
 * @return array An array of fuel types fetched from the database.
 */
function fetch_fuel_types($database)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for fetching fuel types
        $sql = "CALL fetch_fuel_types()";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch all fuel types as associative array
        $fuelTypes = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the fetched fuel types
        return $fuelTypes;
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return []; // Return an empty array if an exception occurs
}

/**
 * Fetches fuel types associated with cars from the database.
 *
 * @param PDO $database The PDO database connection.
 * @return array An array of fuel types associated with cars fetched from the database.
 */
function fetch_fuel_types_from_cars($database)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for fetching fuel types from cars
        $sql = "CALL fetch_fuel_types_from_cars()";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch all fuel types associated with cars as associative array
        $fuelTypes = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the fetched fuel types associated with cars
        return $fuelTypes;
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return []; // Return an empty array if an exception occurs
}

/**
 * Fetches expenses associated with a supplier from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $supplierId The ID of the supplier whose expenses are to be fetched.
 * @return array An array of expenses associated with the specified supplier fetched from the database.
 */
function fetch_supplier_expenses($database, $supplierId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for fetching supplier expenses
        $sql = "CALL fetch_supplier_expenses(:supplier_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":supplier_id", $supplierId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch all expenses associated with the supplier as associative array
        $expenses = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Return the fetched expenses associated with the supplier
        return $expenses;
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return []; // Return an empty array if an exception occurs
}

/**
 * Checks if a manufacturer exists in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string $manufacturer The name of the manufacturer to check.
 * @return bool True if the manufacturer exists, false otherwise.
 */
function check_manufacturer_exists($database, $manufacturer)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for checking manufacturer existence
        $sql = "CALL check_manufacturer_exists(:manufacturer)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer", $manufacturer);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch manufacturers matching the name as associative array
        $manufacturers = $statement->fetchAll(PDO::FETCH_ASSOC);
        
        // Check if any manufacturer was found
        if (count($manufacturers) > 0) {
            return true; // Manufacturer exists
        }
        
        return false; // Manufacturer does not exist
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return true; // Return true by default if an exception occurs
}

/**
 * Adds a manufacturer to the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string $manufacturer The name of the manufacturer to add.
 * @return bool True if the manufacturer was successfully added, false otherwise.
 */
function add_manufacturer($database, $manufacturer)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for adding a manufacturer
        $sql = "CALL add_manufacturer(:manufacturer)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer", $manufacturer);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Manufacturer added successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to add manufacturer
}

/**
 * Edits a manufacturer in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $manufacturerId The ID of the manufacturer to be edited.
 * @param string $manufacturer The new name of the manufacturer.
 * @return bool True if the manufacturer was successfully edited, false otherwise.
 */
function edit_manufacturer($database, $manufacturerId, $manufacturer)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for editing a manufacturer
        $sql = "CALL edit_manufacturer(:manufacturer_id, :manufacturer)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer", $manufacturer);
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Manufacturer edited successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to edit manufacturer
}

/**
 * Checks if a manufacturer exists in the cars table.
 *
 * @param PDO $database The PDO database connection.
 * @param int $manufacturerId The ID of the manufacturer to check.
 * @return bool True if the manufacturer exists in the cars table, false otherwise.
 */
function check_manufacturer_exists_in_cars($database, $manufacturerId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for checking manufacturer existence in cars table
        $sql = "CALL check_manufacturer_exists_in_cars(:manufacturer_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch the result indicating whether the manufacturer exists in cars table
        $hasCars = $statement->fetch();
        
        // Check if the manufacturer exists in cars table
        if ($hasCars["car_count"] === 1) {
            return true; // Manufacturer exists in cars table
        }
        
        return false; // Manufacturer does not exist in cars table
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return true; // Return true by default if an exception occurs
}

/**
 * Deletes models associated with a manufacturer from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $manufacturerId The ID of the manufacturer whose models are to be deleted.
 * @return bool True if the models were successfully deleted, false otherwise.
 */
function delete_manufacturer_models($database, $manufacturerId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for deleting models associated with a manufacturer
        $sql = "CALL delete_manufacturer_models(:manufacturer_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Models deleted successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to delete models
}

/**
 * Deletes a manufacturer from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $manufacturerId The ID of the manufacturer to be deleted.
 * @return bool True if the manufacturer was successfully deleted, false otherwise.
 */
function delete_manufacturer($database, $manufacturerId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for deleting a manufacturer
        $sql = "CALL delete_manufacturer(:manufacturer_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Manufacturer deleted successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to delete manufacturer
}

/**
 * Checks if a model exists for a manufacturer in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param string $model The name of the model to check.
 * @param int $manufacturerId The ID of the manufacturer to check the model for.
 * @return bool True if the model exists for the manufacturer, false otherwise.
 */
function check_model_exists($database, $model, $manufacturerId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for checking model existence
        $sql = "CALL check_model_exists(:manufacturer_id, :model)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        $statement->bindParam(":model", $model);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch the result indicating whether the model exists for the manufacturer
        $models = $statement->fetch();
        
        // Check if the model exists for the manufacturer
        if ($models["model_count"] === 1) {
            return true; // Model exists for the manufacturer
        }
        
        return false; // Model does not exist for the manufacturer
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return true; // Return true by default if an exception occurs
}

/**
 * Adds a model for a manufacturer to the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $manufacturerId The ID of the manufacturer to add the model for.
 * @param string $model The name of the model to add.
 * @return bool True if the model was successfully added, false otherwise.
 */
function add_model($database, $manufacturerId, $model)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for adding a model
        $sql = "CALL add_model(:manufacturer_id, :model)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":manufacturer_id", $manufacturerId);
        $statement->bindParam(":model", $model);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Model added successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to add model
}

/**
 * Edits a model in the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $modelId The ID of the model to be edited.
 * @param string $model The new name of the model.
 * @return bool True if the model was successfully edited, false otherwise.
 */
function edit_model($database, $modelId, $model)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for editing a model
        $sql = "CALL edit_model(:model_id, :model)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":model_id", $modelId);
        $statement->bindParam(":model", $model);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Model edited successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to edit model
}

/**
 * Checks if a model exists in the cars table.
 *
 * @param PDO $database The PDO database connection.
 * @param int $modelId The ID of the model to check.
 * @return bool True if the model exists in the cars table, false otherwise.
 */
function check_model_exists_in_cars($database, $modelId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for checking model existence in cars table
        $sql = "CALL check_model_exists_in_cars(:model_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":model_id", $modelId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Fetch the result indicating whether the model exists in cars table
        $cars = $statement->fetch();
        
        // Check if the model exists in cars table
        if ($cars["car_count"] === 1) {
            return true; // Model exists in cars table
        }
        
        return false; // Model does not exist in cars table
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return true; // Return true by default if an exception occurs
}

/**
 * Deletes a model from the database.
 *
 * @param PDO $database The PDO database connection.
 * @param int $modelId The ID of the model to be deleted.
 * @return bool True if the model was successfully deleted, false otherwise.
 */
function delete_model($database, $modelId)
{
    // Try and catch reference: Php.net. (2024). PHP: Exceptions - Manual. [online] Available at: https://www.php.net/manual/en/language.exceptions.php [Accessed 16 May 2024].
    try {
        // Prepare SQL statement to call stored procedure for deleting a model
        $sql = "CALL delete_model(:model_id)";
        
        // Prepare the SQL statement
        $statement = $database->prepare($sql);
        
        // Bind parameters
        $statement->bindParam(":model_id", $modelId);
        
        // Execute the SQL statement
        $statement->execute();
        
        // Check if the statement was executed successfully
        if ($statement) {
            return true; // Model deleted successfully
        }
    } catch (Exception) {
        // Do nothing in case of exception
    }
    
    return false; // Failed to delete model
}

?>