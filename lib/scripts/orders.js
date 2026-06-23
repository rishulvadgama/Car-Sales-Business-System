/**
 * orders.js - Controls interactions on the orders page.
 * 
 * This JavaScript file is responsible for managing interactions and data retrieval
 * related to the orders page of the system. It contains functions
 * to fetch orders from the database, display order details on the UI, and initialize
 * the orders page.
 */

"use strict";

/**
 * Adds an order to the form with provided details.
 * 
 * @param {string|null} orderDate - The date of the order.
 * @param {string|null} customerId - The ID of the customer.
 * @param {string|null} carId - The ID of the car.
 * @param {number|null} salePrice - The sale price of the car.
 */
function addOrder(orderDate = null, customerId = null, carId = null, salePrice = null) {
    // Get the element with the ID "add-order"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-order");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the input fields within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let orderDateInput = element.querySelector(".order-date");
        let customerInput = element.querySelector(".customer");
        let carInput = element.querySelector(".car");
        let priceInput = element.querySelector(".price");

        // If orderDateInput and orderDate are provided, set the value of orderDateInput
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (orderDateInput && orderDate) {
            orderDateInput.value = orderDate;
        }

        // If customerInput and customerId are provided, set the value of customerInput
        if (customerInput && customerId) {
            customerInput.value = customerId;
        }

        // If carInput and carId are provided, set the value of carInput
        if (carInput && carId) {
            carInput.value = carId;
        }

        // If priceInput and salePrice are provided, set the value of priceInput
        if (priceInput && salePrice) {
            priceInput.value = salePrice;
        }
    }
}

/**
 * Edits an existing order with the provided details.
 * 
 * @param {string} orderId - The ID of the order to be edited.
 * @param {string} orderDate - The updated date of the order.
 * @param {string} customerId - The updated ID of the customer.
 * @param {string} carId - The updated ID of the car.
 * @param {string} carLabel - The label of the updated car.
 * @param {number} salePrice - The updated sale price of the car.
 * @param {string|null} previousCarId - The ID of the previous car, if applicable.
 */
function editOrder(orderId, orderDate, customerId, carId, carLabel, salePrice, previousCarId = null) {
    // Get the element with the ID "edit-order"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-order");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the input fields within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".edit-order-button");
        let orderDateInput = element.querySelector(".order-date");
        let customerInput = element.querySelector(".customer");
        let existingCarOption = element.querySelector(".existing-car");
        let carInput = element.querySelector(".car");
        let priceInput = element.querySelector(".price");
        let previousCarInput = element.querySelector(".previous-car");
        let previousCarLabelInput = element.querySelector(".previous-car-label");

        // Set the value of submitButton to orderId if both are provided
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (submitButton && orderId) {
            submitButton.value = orderId;
        }

        // Set the value of orderDateInput to orderDate
        if (orderDateInput) {
            orderDateInput.value = orderDate;
        }

        // Set the value of customerInput to customerId
        if (customerInput) {
            customerInput.value = customerId;
        }

        // Set the value and text content of existingCarOption to carId and carLabel, respectively,
        // and set the value of carInput to carId
        if (carInput) {
            existingCarOption.value = carId;
            existingCarOption.textContent = carLabel;
            carInput.value = carId;
        }

        // Set the value of priceInput to salePrice
        if (priceInput) {
            priceInput.value = salePrice;
        }

        // Set the value of previousCarInput to previousCarId if provided, else set it to carId
        if (previousCarInput) {
            if (previousCarId) {
                previousCarInput.value = previousCarId;
            } else {
                previousCarInput.value = carId;
            }
        }

        // Set the value of previousCarLabelInput to carLabel
        if (previousCarLabelInput) {
            previousCarLabelInput.value = carLabel;
        }
    }
}

/**
 * Deletes an order with the provided orderId and carId.
 * 
 * @param {string} orderId - The ID of the order to be deleted.
 * @param {string} carId - The ID of the car associated with the order.
 */
function deleteOrder(orderId, carId) {
    // Get the element with the ID "delete-order"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-order");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the input fields within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".delete-order-button");
        let carInput = element.querySelector(".car");

        // Set the value of submitButton to orderId if both are provided
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (submitButton && orderId) {
            submitButton.value = orderId;
        }

        // Set the value of carInput to carId
        if (carInput) {
            carInput.value = carId;
        }
    }
}

/**
 * Updates filter inputs based on the provided parameters.
 * 
 * @param {string} script - The URL of the script to handle the filter request.
 * @param {boolean} updateCustomers - Flag indicating whether to update customer inputs.
 * @param {boolean} updateManufacturers - Flag indicating whether to update manufacturer inputs.
 * @param {boolean} updateMinDate - Flag indicating whether to update minimum date input.
 * @param {boolean} updateMaxDate - Flag indicating whether to update maximum date input.
 * @param {boolean} [reset=false] - Flag indicating whether to reset the filter inputs.
 */
function updateFilterInputs(script, updateCustomers, updateManufacturers, updateMinDate, updateMaxDate, reset = false) {
    // Get the element with the ID "filter-orders"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-orders");

    // If the element exists
    if (element) {
        // Get the input fields within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let customerInput = element.querySelector(".customer");
        let manufacturerInput = element.querySelector(".manufacturer");
        let minDateInput = element.querySelector(".min-order-date");
        let maxDateInput = element.querySelector(".max-order-date");

        // If all required inputs exist
        if (customerInput && manufacturerInput && minDateInput && maxDateInput) {
            // Create an array to store parameter strings
            let params = ["filter_orders_button=1"];

            // Initialize variables for customer, manufacturer, minDate, and maxDate
            let customerId = null;
            let manufacturerId = null;
            let minDate = null;
            let maxDate = null;

            // If not resetting the filter
            if (!reset) {
                // Check if customerInput and manufacturerInput have valid values and add parameters accordingly
                // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
                if (customerInput.value != "any" && customerInput.value != "") {
                    customerId = customerInput.value;
                    params.push("customer=" + customerId);
                }

                if (manufacturerInput.value != "any" && manufacturerInput.value != "") {
                    manufacturerId = manufacturerInput.value;
                    params.push("manufacturer=" + manufacturerId);
                }

                if (minDateInput.value != "any" && minDateInput.value != "") {
                    minDate = minDateInput.value;
                    params.push("min_order_date=" + minDate);
                }

                if (maxDateInput.value != "any" && maxDateInput.value != "") {
                    maxDate = maxDateInput.value;
                    params.push("max_order_date=" + maxDate);
                }
            }

            // Join parameters into a single string
            // Join function reference: W3schools.com. (2024). JavaScript Array join() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_join.asp [Accessed 23 May 2024].
            params = params.join("&");

            // Create a new XMLHttpRequest object
            // XMLHttpRequest class reference: W3schools.com. (2015). AJAX The XMLHttpRequest Object. [online] Available at: https://www.w3schools.com/js/js_ajax_http.asp [Accessed 23 May 2024].
            const request = new XMLHttpRequest();

            // Open a POST request to the provided script URL
            request.open("POST", script, true);
            request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            // Define the function to handle the state change of the request
            request.onreadystatechange = function () {
                // If the request is done
                if (request.readyState === XMLHttpRequest.DONE) {
                    // If the request was successful
                    if (request.status === 200) {
                        // Parse the response as JSON
                        // Json parse function reference: W3schools.com. (2015). JSON.parse(). [online] Available at: https://www.w3schools.com/js/js_json_parse.asp [Accessed 23 May 2024].
                        const results = JSON.parse(request.responseText);

                        // If there are no errors in the response
                        if (!results.error) {
                            // Initialize arrays to store customer, manufacturer, and order date data
                            let customers = [];
                            let manufacturers = [];
                            let orderDates = [];

                            // Loop through the results
                            for (let index = 0; index < results.length; index++) {
                                // Extract customer data
                                let customer = { "id": results[index]["customer_id"], "first_name": results[index]["first_name"], "last_name": results[index]["last_name"]};
                                // Add unique customers to the customers array
                                if (!customers.some(item => item.id === customer.id)) {
                                    customers.push(customer);
                                }

                                // Extract manufacturer data
                                let manufacturer = { "id": results[index]["manufacturer_id"], "manufacturer": results[index]["manufacturer"]};
                                // Add unique manufacturers to the manufacturers array
                                if (!manufacturers.some(item => item.id === manufacturer.id)) {
                                    manufacturers.push(manufacturer);
                                }

                                // Extract order date data
                                let orderDate = results[index]["order_date"];
                                // Add unique order dates to the orderDates array
                                if (!orderDates.includes(orderDate)) {
                                    orderDates.push(orderDate);
                                }
                            }

                            // Convert order dates to date objects
                            // Date class reference: MDN Web Docs. (2024). Date - JavaScript | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Date [Accessed 23 May 2024].
                            // Map function reference: W3schools.com. (2024). JavaScript Array map() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_map.asp [Accessed 23 May 2024].
                            let dateObjects = orderDates.map(dateString => new Date(dateString));

                            // Find the earliest and latest order dates
                            // Min function reference: W3schools.com. (2024). JavaScript Math min() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_min.asp [Accessed 23 May 2024].
                            let lowestDate = new Date(Math.min(...dateObjects));
                            // Max function reference: W3schools.com. (2024). JavaScript Math max() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_max.asp [Accessed 23 May 2024].
                            let highestDate = new Date(Math.max(...dateObjects));

                            // Format the earliest and latest order dates as strings
                            // toISOString function reference: W3schools.com. (2024). JavaScript Date toISOString() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_toisostring.asp [Accessed 23 May 2024].
                            // Slice function reference: W3schools.com. (2024). JavaScript Array slice() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_slice_array.asp [Accessed 23 May 2024].
                            let minOrderDate = lowestDate.toISOString().slice(0, 10);
                            let maxOrderDate = highestDate.toISOString().slice(0, 10);

                            // Update customer inputs if needed
                            if (updateCustomers) {
                                if (customers.length == 0) {
                                    customerInput.innerHTML = "<option value='' disabled selected>No customers found</option>";
                                } else {
                                    customerInput.innerHTML = "<option value='any' selected>Any Customer</option>";
                                }

                                customers.forEach(customer => {
                                    const option = document.createElement("option");
                                    // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
                                    option.value = customer.id;
                                    // Text content property reference: MDN Web Docs. (2023). Node: textContent property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent [Accessed 23 May 2024].
                                    option.textContent = customer.first_name + " " + customer.last_name;
                                    if (customer.id == customerId) {
                                        option.selected = true;
                                    }
                                    // Append child function reference: W3schools.com. (2024). HTML DOM Element appendChild() Method. [online] Available at: https://www.w3schools.com/jsref/met_node_appendchild.asp [Accessed 23 May 2024].
                                    customerInput.appendChild(option);
                                });
                            }

                            // Update manufacturer inputs if needed
                            if (updateManufacturers) {
                                if (manufacturers.length == 0) {
                                    manufacturerInput.innerHTML = "<option value='' disabled selected>No manufacturers found</option>";
                                } else {
                                    manufacturerInput.innerHTML = "<option value='any' selected>Any Manufacturer</option>";
                                }

                                manufacturers.forEach(manufacturer => {
                                    // Create element function reference: MDN Web Docs. (2023). Document: createElement() method - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement [Accessed 23 May 2024].
                                    const option = document.createElement("option");
                                    option.value = manufacturer.id;
                                    option.textContent = manufacturer.manufacturer;
                                    if (manufacturer.id == manufacturerId) {
                                        // Selected property reference: W3schools.com. (2024). HTML DOM Option selected Property. [online] Available at: https://www.w3schools.com/jsref/prop_option_selected.asp [Accessed 23 May 2024].
                                        option.selected = true;
                                    }
                                    manufacturerInput.appendChild(option);
                                });
                            }

                            // Update minimum date input if needed
                            if (updateMinDate) {
                                // Set attribute function reference: W3schools.com. (2024). HTML DOM Element setAttribute() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_setattribute.asp [Accessed 23 May 2024].
                                minDateInput.setAttribute("min", minOrderDate);
                                minDateInput.setAttribute("max", maxOrderDate);

                                minDateInput.value = null;

                                if (minDate && new Date(minDate) >= minOrderDate) {
                                    minDateInput.value = minDate;
                                }
                            }

                            // Update maximum date input if needed
                            if (updateMaxDate) {
                                maxDateInput.setAttribute("max", maxOrderDate);
                                maxDateInput.setAttribute("min", minOrderDate);

                                maxDateInput.value = null;

                                if (maxDate && new Date(maxDate) <= maxOrderDate) {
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
 * Opens the filters section for orders.
 */
function openFilters() {
    // Get the element with the ID "filter-orders"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-orders");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

/**
 * Validates the filter form for orders.
 * 
 * @returns {boolean} Returns true if the form is valid, otherwise false.
 */
function validateFilterForm() {
    // Get the element with the ID "filter-orders"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-orders");

    // If the element exists
    if (element) {
        // Get the input fields within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let minDateInput = element.querySelector(".min-order-date");
        let maxDateInput = element.querySelector(".max-order-date");
        
        // If both input fields exist
        if (minDateInput && maxDateInput) {
            // Initialize an error message variable
            let errorMessage = null;

            // Check if the max date is before the min date
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            // Date class reference: MDN Web Docs. (2024). Date - JavaScript | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Date [Accessed 23 May 2024].
            if (new Date(maxDateInput.value) < new Date(minDateInput.value)) {
                errorMessage = "The max date must be after the min date!";
            }

            // If there's an error message
            if (errorMessage) {
                // Get the error element within the form
                let errorElement = element.querySelector(".filter-error");
    
                // If the error element exists
                if (errorElement) {
                    // Set the error message and display the error element
                    errorElement.textContent = errorMessage;
                    // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
                    errorElement.classList.remove("hidden");
                }
    
                return false; // Return false to indicate the form is not valid
            }
        }
    }

    return true; // Return true to indicate the form is valid
}