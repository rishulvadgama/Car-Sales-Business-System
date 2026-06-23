/**
 * expenses.js - Controls interactions on the view car -> expenses page.
 * 
 * This JavaScript file is responsible for managing interactions and data retrieval
 * related to the view car page of the system. It contains functions to enable the ability
 * to add, edit, and remove expenses through the UI on the system.
 */

"use strict";

/**
 * Open the form to add an expense to a car with pre populated fields if data is provided
 * 
 * @param {string} expenseDate - The date of the expense.
 * @param {string} description - The description of the expense.
 * @param {number} expensePrice - The price of the expense.
 * @param {number} supplierId - The ID of the supplier related to the expense.
 */
function addExpense(expenseDate = null, description = null, expensePrice = null, supplierId = null) {
    // Get the DOM element corresponding to the "add-expense" container
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-expense");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display it
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get input fields for expense date, description, expense price, and supplier
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let expenseDateInput = element.querySelector(".expense_date");
        let descriptionInput = element.querySelector(".description");
        let expensePriceInput = element.querySelector(".expense_price");
        let supplierInput = element.querySelector(".supplier");

        // Set values to the input fields if provided
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (expenseDateInput && expenseDate) {
            expenseDateInput.value = expenseDate;
        }

        if (descriptionInput && description) {
            descriptionInput.value = description;
        }

        if (expensePriceInput && expensePrice) {
            expensePriceInput.value = expensePrice;
        }

        if (supplierInput && supplierId) {
            supplierInput.value = supplierId;
        }
    }
}

/**
 * Open the form to edit an expense with pre populated fields if data is provided
 * 
 * @param {number} expenseId - The ID of the expense entry.
 * @param {string} expenseDate - The updated date of the expense.
 * @param {string} description - The updated description of the expense.
 * @param {number} expensePrice - The updated price of the expense.
 * @param {number} supplierId - The updated ID of the supplier related to the expense.
 */
function editExpense(expenseId, expenseDate, description, expensePrice, supplierId) {
    // Get the DOM element corresponding to the "edit-expense" container
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-expense");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display it
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get input fields and submit button for editing expense
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".edit-expense-button");
        let expenseDateInput = element.querySelector(".expense_date");
        let descriptionInput = element.querySelector(".description");
        let expensePriceInput = element.querySelector(".expense_price");
        let supplierInput = element.querySelector(".supplier");

        // Set values to the input fields and submit button
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (submitButton && expenseId) {
            submitButton.value = expenseId;
        }

        if (expenseDateInput) {
            expenseDateInput.value = expenseDate;
        }

        if (descriptionInput) {
            descriptionInput.value = description;
        }

        if (expensePriceInput) {
            expensePriceInput.value = expensePrice;
        }

        if (supplierInput) {
            supplierInput.value = supplierId;
        }
    }
}

/**
 * Display the delete expense confirmation dialog.
 * 
 * @param {number} expenseId - The ID of the expense to be deleted.
 */
function deleteExpense(expenseId) {
    // Get the DOM element corresponding to the "delete-expense" container
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-expense");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display it
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the submit button for deleting expense
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".delete-expense-button");

        // Set the value of the submit button to the expense ID
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (submitButton && expenseId) {
            submitButton.value = expenseId;
        }
    }
}

/**
 * Open the filters section for expenses.
 */
function openFilters() {
    // Get the DOM element corresponding to the "filter-expenses" container
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-expenses");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display it
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

/**
 * Update the filter inputs for expenses based on the selected options.
 * 
 * @param {string} script - The URL to which the filter parameters will be sent.
 * @param {boolean} updateSuppliers - Whether to update the suppliers dropdown.
 * @param {boolean} updateMinDate - Whether to update the minimum date input.
 * @param {boolean} updateMaxDate - Whether to update the maximum date input.
 * @param {boolean} updateMinPrice - Whether to update the minimum price input.
 * @param {boolean} updateMaxPrice - Whether to update the maximum price input.
 * @param {boolean} [reset=false] - Whether to reset the filters.
 */
function updateFilterInputs(script, updateSuppliers, updateMinDate, updateMaxDate, reset = false) {
    // Get the DOM element corresponding to the "filter-expenses" container
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-expenses");

    // If the element exists
    if (element) {
        // Get the necessary input elements
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let supplierInput = element.querySelector(".supplier");
        let minDateInput = element.querySelector(".min-expense-date");
        let maxDateInput = element.querySelector(".max-expense-date");
        let submitButton = element.querySelector(".filter-expenses-button");

        // If all necessary inputs exist
        if (supplierInput && minDateInput && maxDateInput && submitButton) {
            let carId = null;

            // Set the car ID from the submit button's value
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            if (submitButton.value) {
                carId = submitButton.value;
            }

            // Initialize an array to store filter parameters
            let params = ["filter_expenses_button=" + carId];

            let supplierId = null;
            let minDate = null;
            let maxDate = null;

            // If not resetting filters
            if (!reset) {
                // Check and set the supplier ID filter parameter
                if (supplierInput.value != "any" && supplierInput.value != "") {
                    supplierId = supplierInput.value;
                    params.push("supplier=" + supplierId);
                }

                // Check and set the minimum date filter parameter
                if (minDateInput.value != "any" && minDateInput.value != "") {
                    minDate = minDateInput.value;
                    params.push("min_expense_date=" + minDate);
                }

                // Check and set the maximum date filter parameter
                if (maxDateInput.value != "any" && maxDateInput.value != "") {
                    maxDate = maxDateInput.value;
                    params.push("max_expense_date=" + maxDate);
                }
            }

            // Convert the array of parameters into a query string
            // Join function reference: W3schools.com. (2024). JavaScript Array join() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_join.asp [Accessed 23 May 2024].
            params = params.join("&");

            // Create a new XMLHttpRequest object
            // XMLHttpRequest class reference: W3schools.com. (2015). AJAX The XMLHttpRequest Object. [online] Available at: https://www.w3schools.com/js/js_ajax_http.asp [Accessed 23 May 2024].
            const request = new XMLHttpRequest();

            // Set up the request
            request.open("POST", script, true);
            request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            // Define what happens when the request state changes
            request.onreadystatechange = function () {
                if (request.readyState === XMLHttpRequest.DONE) {
                    if (request.status === 200) {
                        // Json parse function reference: W3schools.com. (2015). JSON.parse(). [online] Available at: https://www.w3schools.com/js/js_json_parse.asp [Accessed 23 May 2024].
                        const results = JSON.parse(request.responseText);

                        if (!results.error) {
                            let suppliers = [];
                            let expenseDates = [];

                            // Extract unique suppliers and expense dates from the results
                            for (let index = 0; index < results.length; index++) {
                                let supplier = { "id": results[index]["supplier_id"], "supplier": results[index]["name"] };

                                if (!suppliers.some(item => item.id === supplier.id)) {
                                    suppliers.push(supplier);
                                }

                                let expenseDate = results[index]["expense_date"];

                                if (!expenseDates.includes(expenseDate)) {
                                    expenseDates.push(expenseDate);
                                }
                            }

                            // Convert expense date strings to Date objects
                            let dateObjects = expenseDates.map(dateString => new Date(dateString));

                            // Find the earliest and latest expense dates
                            // Min function reference: W3schools.com. (2024). JavaScript Math min() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_min.asp [Accessed 23 May 2024].
                            let lowestDate = new Date(Math.min(...dateObjects));
                            // Max function reference: W3schools.com. (2024). JavaScript Math max() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_max.asp [Accessed 23 May 2024].
                            let highestDate = new Date(Math.max(...dateObjects));

                            // Format the earliest and latest expense dates as strings in ISO format
                            // toISOString function reference: W3schools.com. (2024). JavaScript Date toISOString() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_toisostring.asp [Accessed 23 May 2024].
                            // Slice function reference: W3schools.com. (2024). JavaScript Array slice() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_slice_array.asp [Accessed 23 May 2024].
                            let minExpenseDate = lowestDate.toISOString().slice(0, 10);
                            let maxExpenseDate = highestDate.toISOString().slice(0, 10);

                            // Update the suppliers dropdown if required
                            if (updateSuppliers) {
                                if (suppliers.length == 0) {
                                    // Inner HTML attribute reference: MDN Web Docs. (2024). Element: innerHTML property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/innerHTML [Accessed 23 May 2024].
                                    supplierInput.innerHTML = "<option value='' disabled selected>No suppliers found</option>";
                                } else {
                                    supplierInput.innerHTML = "<option value='any' selected>Any Supplier</option>";
                                }

                                // Add supplier options to the dropdown
                                suppliers.forEach(supplier => {
                                    // Create element function reference: MDN Web Docs. (2023). Document: createElement() method - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement [Accessed 23 May 2024].
                                    const option = document.createElement("option");
                                    // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
                                    option.value = supplier.id;
                                    // Text content property reference: MDN Web Docs. (2023). Node: textContent property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent [Accessed 23 May 2024].
                                    option.textContent = supplier.supplier;
                                    if (supplier.id == supplierId) {
                                        // Selected property reference: W3schools.com. (2024). HTML DOM Option selected Property. [online] Available at: https://www.w3schools.com/jsref/prop_option_selected.asp [Accessed 23 May 2024].
                                        option.selected = true;
                                    }
                                    // Append child function reference: W3schools.com. (2024). HTML DOM Element appendChild() Method. [online] Available at: https://www.w3schools.com/jsref/met_node_appendchild.asp [Accessed 23 May 2024].
                                    supplierInput.appendChild(option);
                                });
                            }

                            // Update the minimum date input if required
                            if (updateMinDate) {
                                // Set the min and max attributes of the input
                                // Set attribute function reference: W3schools.com. (2024). HTML DOM Element setAttribute() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_setattribute.asp [Accessed 23 May 2024].
                                minDateInput.setAttribute("min", minExpenseDate);
                                minDateInput.setAttribute("max", maxExpenseDate);

                                // Reset the input value
                                minDateInput.value = null;

                                // If there's a selected min date within the allowed range, set it
                                // Date class reference: MDN Web Docs. (2024). Date - JavaScript | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Date [Accessed 23 May 2024].
                                if (minDate && new Date(minDate) >= minExpenseDate) {
                                    minDateInput.value = minDate;
                                }
                            }

                            // Update the maximum date input if required
                            if (updateMaxDate) {
                                // Set the min and max attributes of the input
                                maxDateInput.setAttribute("max", maxExpenseDate);
                                maxDateInput.setAttribute("min", minExpenseDate);

                                // Reset the input value
                                maxDateInput.value = null;

                                // If there's a selected max date within the allowed range, set it
                                if (maxDate && new Date(maxDate) <= maxExpenseDate) {
                                    maxDateInput.value = maxDate;
                                }
                            }

                            return;
                        }
                    }
                }
            };

            // Send the request with the parameters
            request.send(params);
        }
    }
}

/**
 * Validates the filter form for expenses.
 * 
 * @returns {boolean} Returns true if the form is valid, otherwise false.
 */
function validateFilterForm() {
    // Get the DOM element corresponding to the "filter-expenses" container
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-expenses");

    // If the element exists
    if (element) {
        // Get the input elements for min and max date and min and max price
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let minDateInput = element.querySelector(".min-expense-date");
        let maxDateInput = element.querySelector(".max-expense-date");
        let minPriceInput = element.querySelector(".min-expense-price");
        let maxPriceInput = element.querySelector(".max-expense-price");

        // If all input elements exist
        if (minDateInput && maxDateInput && minPriceInput && maxPriceInput) {
            let errorMessage = null;

            // Check if the max date is before the min date
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            if (new Date(maxDateInput.value) < new Date(minDateInput.value)) {
                errorMessage = "The max date must be after the min date!";
            }

            // Check if the max price is less than the min price
            // Parse float function reference: W3schools.com. (2024). JavaScript parseFloat() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_parsefloat.asp [Accessed 23 May 2024].
            if (parseFloat(maxPriceInput.value) < parseFloat(minPriceInput.value)) {
                errorMessage = "The max price must be greater than the min price!";
            }

            // If there's an error message
            if (errorMessage) {
                // Get the error element
                let errorElement = element.querySelector(".filter-error");

                // If the error element exists
                if (errorElement) {
                    // Set the error message and show the error element
                    // Text content property reference: MDN Web Docs. (2023). Node: textContent property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent [Accessed 23 May 2024].
                    errorElement.textContent = errorMessage;
                    // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
                    errorElement.classList.remove("hidden");
                }

                // Return false to indicate form validation failure
                return false;
            }
        }
    }

    // Return true to indicate form validation success
    return true;
}