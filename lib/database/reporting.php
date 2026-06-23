<?php

function fetch_reports($database) {
    try {
        // Construct SQL query to fetch orders
        $sql = "SELECT orders.order_date, cars.id AS car_id, cars.final_sale_price, cars.purchase_price 
                FROM orders 
                INNER JOIN cars ON orders.car_id = cars.id";

        // Prepare and execute SQL statement
        $statement = $database->prepare($sql);
        $statement->execute();

        // Fetch order data
        $orders = $statement->fetchAll(PDO::FETCH_ASSOC);

        // Data structure to store sales summary
        $salesSummary = [];

        foreach ($orders as $order) {
            $year = date("Y", strtotime($order["order_date"]));

            // Fetch total expenses for the car
            $expenseSql = "SELECT COALESCE(SUM(expense_price), 0) AS total_expenses FROM expenses WHERE car_id = :car_id";
            $expenseStmt = $database->prepare($expenseSql);
            $expenseStmt->execute(['car_id' => $order['car_id']]);
            $expense = $expenseStmt->fetch(PDO::FETCH_ASSOC);
            $totalExpenses = $expense['total_expenses'];

            // Calculate profit
            $profit = $order['final_sale_price'] - ($order['purchase_price'] + $totalExpenses);

            // If year entry doesn't exist, initialize it
            if (!isset($salesSummary[$year])) {
                $salesSummary[$year] = [
                    "year" => $year,
                    "number_sales" => 0,
                    "profit" => 0
                ];
            }

            // Update sales count and profit
            $salesSummary[$year]["number_sales"] += 1;
            $salesSummary[$year]["profit"] += $profit;
        }

        // Convert associative array to indexed array
        $salesList = array_values($salesSummary);

        // Sort by year (ascending)
        usort($salesList, function ($a, $b) {
            return $a["year"] <=> $b["year"];
        });

        return $salesList;
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage(); // Debugging purposes
    }

    return [];
}

?>