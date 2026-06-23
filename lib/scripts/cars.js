/**
 * cars.js - Controls interactions on the dashboard and view car pages.
 * 
 * This JavaScript file is responsible for managing interactions and data retrieval
 * related to the dashboard and view car pages of the system. It contains functions
 * to fetch cars from the database, display car details on the UI, and initialize
 * the dashboard and view car page.
 */

"use strict";

/**
 * Displays the form for adding a new car with pre-filled data if provided.
 * 
 * @param {string} script - The script file name.
 * @param {number|null} manufacturerId - The ID of the manufacturer.
 * @param {number|null} modelId - The ID of the car model.
 * @param {number|null} year - The year of the car.
 * @param {string|null} registrationNumber - The registration number of the car.
 * @param {number|null} mileage - The mileage of the car.
 * @param {number|null} fuelTypeId - The ID of the fuel type.
 * @param {number|null} purchasePrice - The purchase price of the car.
 * @param {string|null} purchaseDate - The purchase date of the car.
 */
function addCar(script, manufacturerId = null, modelId = null, year = null, registrationNumber = null, mileage = null, fuelTypeId = null, purchasePrice = null, purchaseDate = null) {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-car");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the form
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get form input elements
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let manufacturerInput = element.querySelector(".manufacturer");
        let modelInput = element.querySelector(".model");
        let yearInput = element.querySelector(".year");
        let registrationNumberInput = element.querySelector(".registration-number");
        let mileageInput = element.querySelector(".mileage");
        let fuelTypeInput = element.querySelector(".fuel-type")
        let purchasePriceInput = element.querySelector(".purchase-price");
        let purchaseDateInput = element.querySelector(".purchase-date");

        // Set pre-filled values if provided
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (manufacturerInput && manufacturerId) {
            manufacturerInput.value = manufacturerId;
        }

        if (modelInput && modelId) {
            fetchModels("add-car", script, modelId);
        }

        if (yearInput && year) {
            yearInput.value = year;
        }

        if (registrationNumberInput && registrationNumber) {
            registrationNumberInput.value = registrationNumber;
        }

        if (mileageInput && registrationNumber) {
            mileageInput.value = mileage;
        }

        if (fuelTypeInput && fuelTypeId) {
            fuelTypeInput.value = fuelTypeId;
        }

        if (purchasePriceInput && purchasePrice) {
            purchasePriceInput.value = purchasePrice;
        }

        if (purchaseDateInput && purchaseDate) {
            purchaseDateInput.value = purchaseDate;
        }
    }
}

/**
 * Displays the form for editing a car with pre-filled data.
 * 
 * @param {string} script - The script file name.
 * @param {number} manufacturerId - The ID of the manufacturer.
 * @param {number} modelId - The ID of the car model.
 * @param {number} year - The year of the car.
 * @param {string} registrationNumber - The registration number of the car.
 * @param {number} mileage - The mileage of the car.
 * @param {number} fuelTypeId - The ID of the fuel type.
 * @param {string|null} profilePicture - The profile picture of the car.
 * @param {number} purchasePrice - The purchase price of the car.
 * @param {string} purchaseDate - The purchase date of the car.
 * @param {number} targetSalePrice - The target sale price of the car.
 */
function editCar(script, manufacturerId, modelId, year, registrationNumber, mileage, fuelTypeId, profilePicture, purchasePrice, purchaseDate, targetSalePrice) {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-car");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the form
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get form input elements
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let manufacturerInput = element.querySelector(".manufacturer");
        let modelInput = element.querySelector(".model");
        let yearInput = element.querySelector(".year");
        let registrationNumberInput = element.querySelector(".registration-number");
        let mileageInput = element.querySelector(".mileage");
        let fuelTypeInput = element.querySelector(".fuel-type");
        let existingProfilePictureInput = element.querySelector(".existing-profile-picture");
        let purchasePriceInput = element.querySelector(".purchase-price");
        let purchaseDateInput = element.querySelector(".purchase-date");
        let targetSalePriceInput = element.querySelector(".target-sale-price");

        // Set pre-filled values
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (manufacturerInput) {
            manufacturerInput.value = manufacturerId;
        }

        if (modelInput) {
            fetchModels("edit-car", script, modelId);
        }

        if (yearInput) {
            yearInput.value = year;
        }

        if (registrationNumberInput) {
            registrationNumberInput.value = registrationNumber;
        }

        if (mileageInput) {
            mileageInput.value = mileage;
        }

        if (fuelTypeInput) {
            fuelTypeInput.value = fuelTypeId;
        }

        if (profilePicture) {
            existingProfilePictureInput.value = profilePicture;
        }

        if (purchasePriceInput) {
            purchasePriceInput.value = purchasePrice;
        }

        if (purchaseDateInput) {
            purchaseDateInput.value = purchaseDate;
        }

        if (targetSalePriceInput) {
            targetSalePriceInput.value = targetSalePrice;
        }
    }
}

/**
 * Displays the delete car confirmation modal.
 */
function deleteCar() {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-car");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the modal
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

/**
 * Displays the mark car as active confirmation modal.
 */
function markAsActive() {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("mark-car-active");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the modal
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

/**
 * Displays the mark car as in progress confirmation modal.
 */
function markAsInProgress() {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("mark-car-inprogress");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the modal
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

/**
 * Fetches models based on the selected manufacturer and populates the model select input.
 * 
 * @param {string} elementId - The ID of the element containing manufacturer and model inputs.
 * @param {string} script - The URL to which the request will be sent.
 * @param {string} selectedModel - Optional. The ID of the model to be pre-selected.
 */
function fetchModels(elementId, script, selectedModel = null) {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById(elementId);

    if (element) {
        // Get the manufacturer and model input elements
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let manufacturerInput = element.querySelector(".manufacturer");
        let modelInput = element.querySelector(".model");

        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (manufacturerInput && modelInput) {
            // Get the ID of the selected manufacturer
            let manufacturerId = manufacturerInput.value;

            // Prepare parameters for the request
            let params = ["filter_cars_button=1", "fetch_manufacturer_models=1", "manufacturer=" + manufacturerId];
            // Join function reference: W3schools.com. (2024). JavaScript Array join() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_join.asp [Accessed 23 May 2024].
            params = params.join("&");

            // Create a new XMLHttpRequest object
            // XMLHttpRequest class reference: W3schools.com. (2015). AJAX The XMLHttpRequest Object. [online] Available at: https://www.w3schools.com/js/js_ajax_http.asp [Accessed 23 May 2024].
            const request = new XMLHttpRequest();

            // Define the callback function for handling the response
            request.onreadystatechange = function () {
                if (request.readyState === XMLHttpRequest.DONE) {
                    if (request.status === 200) {
                        // Json parse function reference: W3schools.com. (2015). JSON.parse(). [online] Available at: https://www.w3schools.com/js/js_json_parse.asp [Accessed 23 May 2024].
                        const models = JSON.parse(request.responseText);

                        if (!models.error) {
                            // Clear the model select input and add default options
                            // Inner HTML attribute reference: MDN Web Docs. (2024). Element: innerHTML property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/innerHTML [Accessed 23 May 2024].
                            if (models.length == 0) {
                                modelInput.innerHTML = "<option value='' disabled selected>No models found</option>";
                            } else {
                                modelInput.innerHTML = "<option value='' disabled selected>Select Model</option>";
                            }

                            // Populate the model select input with fetched models
                            models.forEach(model => {
                                // Create element function reference: MDN Web Docs. (2023). Document: createElement() method - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement [Accessed 23 May 2024].
                                const option = document.createElement("option");
                                // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
                                option.value = model.id;
                                // Text content property reference: MDN Web Docs. (2023). Node: textContent property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent [Accessed 23 May 2024].
                                option.textContent = model.model;
                                // Append child function reference: W3schools.com. (2024). HTML DOM Element appendChild() Method. [online] Available at: https://www.w3schools.com/jsref/met_node_appendchild.asp [Accessed 23 May 2024].
                                modelInput.appendChild(option);
                            });

                            // Enable the model select input
                            // Disabled property reference: W3schools.com. (2024). HTML DOM Select disabled Property. [online] Available at: https://www.w3schools.com/jsref/prop_select_disabled.asp [Accessed 23 May 2024].
                            modelInput.disabled = false;

                            // Pre-select the specified model, if provided
                            if (selectedModel) {
                                modelInput.value = selectedModel;
                            }

                            return;
                        }
                    }

                    // Display an error message if fetching models fails
                    modelInput.innerHTML = "<option value='' disabled selected>Error fetching models</option>";
                }
            };

            // Open and send the POST request
            request.open("POST", script, true);
            request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            request.send(params);
        }
    }
}

/**
 * Opens the filters section for cars.
 */
function openFilters() {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-cars");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the filters
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

// function openFilters() {
//     let element = document.getElementById("filter-cars");

//     if (element) {
//         element.classList.remove("hidden");
//         element.classList.add("flex");
//     }
// }

/**
 * Updates filter inputs for cars based on the provided script URL.
 * @param {string} script - The URL to send the POST request.
 * @param {boolean} updateManufacturers - Flag to update manufacturers.
 * @param {boolean} updateModels - Flag to update models.
 * @param {boolean} updateFuelTypes - Flag to update fuel types.
 * @param {boolean} [reset=false] - Flag to reset filter inputs.
 * @param {boolean} [modelOverride=false] - Flag to override model selection.
 * @param {string|null} [modelOverrideValue=null] - The value to override the model selection.
 * @param {boolean} [onlyActiveCars=false] - Flag to filter only active cars.
 */
function updateFilterInputs(script, updateManufacturers, updateModels, updateFuelTypes, reset = false, modelOverride = false, modelOverrideValue = null, onlyActiveCars = false) {
    // Get the element with ID "filter-cars"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-cars");

    // If element exists
    if (element) {
        // Get manufacturer, model, and fuel type inputs
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let manufacturerInput = element.querySelector(".manufacturer");
        let modelInput = element.querySelector(".model");
        let fuelTypeInput = element.querySelector(".fuel-type");

        // If all inputs are found
        if (manufacturerInput && modelInput && fuelTypeInput) {
            let params = null;

            // If filtering only active cars, add specific parameters
            if (onlyActiveCars) {
                params = ["filter_cars_button=1", "only_active_cars=1"];
            } else {
                params = ["filter_cars_button=1"];
            }

            let manufacturerId = null;
            let modelId = null;
            let fuelTypeId = null;

            // If not resetting filters
            if (!reset) {
                // Check if manufacturer value is set
                // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
                if (manufacturerInput.value != "any" && manufacturerInput.value != "") {
                    manufacturerId = manufacturerInput.value;
                    params.push("manufacturer=" + manufacturerId);
                }

                // Check if model value is set
                if (modelInput.value != "any" && modelInput.value != "") {
                    modelId = modelInput.value;
                    params.push("model=" + modelId);
                }

                // Check if fuel type value is set
                if (fuelTypeInput.value != "any" && fuelTypeInput.value != "") {
                    fuelTypeId = fuelTypeInput.value;
                    params.push("fuel_type=" + fuelTypeId);
                }
            }

            // Convert parameters array to string
            // Join function reference: W3schools.com. (2024). JavaScript Array join() Method. [online] Available at: https://www.w3schools.com/jsref/jsref_join.asp [Accessed 23 May 2024].
            params = params.join("&");

            // Create a new XMLHttpRequest
            // XMLHttpRequest class reference: W3schools.com. (2015). AJAX The XMLHttpRequest Object. [online] Available at: https://www.w3schools.com/js/js_ajax_http.asp [Accessed 23 May 2024].
            const request = new XMLHttpRequest();

            // Open a POST request to the provided script URL
            request.open("POST", script, true);
            request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            // Define event handler for state change
            request.onreadystatechange = function () {
                // When the request is done
                if (request.readyState === XMLHttpRequest.DONE) {
                    // If request is successful
                    if (request.status === 200) {
                        // Parse response JSON
                        // Json parse function reference: W3schools.com. (2015). JSON.parse(). [online] Available at: https://www.w3schools.com/js/js_json_parse.asp [Accessed 23 May 2024].
                        const results = JSON.parse(request.responseText);

                        // If no error in results
                        if (!results.error) {
                            let manufacturers = [];
                            let models = [];
                            let fuelTypes = [];

                            // Loop through results
                            for (let index = 0; index < results.length; index++) {
                                // Extract manufacturer, model, and fuel type data
                                let manufacturer = { "id": results[index]["manufacturer_id"], "manufacturer": results[index]["manufacturer"] };
                                let model = { "id": results[index]["model_id"], "model": results[index]["model"] };
                                let fuelType = { "id": results[index]["fuel_type_id"], "fuel_type": results[index]["fuel_type"] };

                                // Add unique manufacturers
                                if (!manufacturers.some(item => item.id === manufacturer.id)) {
                                    manufacturers.push(manufacturer);
                                }

                                // Add unique models
                                if (!models.some(item => item.id === model.id)) {
                                    models.push(model);
                                }

                                // Add unique fuel types
                                if (!fuelTypes.some(item => item.id === fuelType.id)) {
                                    fuelTypes.push(fuelType);
                                }
                            }

                            // Update manufacturer input
                            if (updateManufacturers) {
                                // Inner HTML attribute reference: MDN Web Docs. (2024). Element: innerHTML property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/innerHTML [Accessed 23 May 2024].
                                if (manufacturers.length == 0) {
                                    manufacturerInput.innerHTML = "<option value='' disabled selected>No manufacturers found</option>";
                                } else {
                                    manufacturerInput.innerHTML = "<option value='any' selected>Any Manufacturer</option>";
                                }

                                // Populate manufacturer options
                                manufacturers.forEach(manufacturer => {
                                    // Create element function reference: MDN Web Docs. (2023). Document: createElement() method - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement [Accessed 23 May 2024].
                                    const option = document.createElement("option");
                                    // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
                                    option.value = manufacturer.id;
                                    // Text content property reference: MDN Web Docs. (2023). Node: textContent property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent [Accessed 23 May 2024].
                                    option.textContent = manufacturer.manufacturer;
                                    if (manufacturer.id == manufacturerId) {
                                        option.selected = true;
                                    }
                                    // Append child function reference: W3schools.com. (2024). HTML DOM Element appendChild() Method. [online] Available at: https://www.w3schools.com/jsref/met_node_appendchild.asp [Accessed 23 May 2024].
                                    manufacturerInput.appendChild(option);
                                });
                            }

                            // Update model input
                            if (updateModels) {
                                if (manufacturerId || modelOverride) {
                                    if (models.length == 0) {
                                        modelInput.innerHTML = "<option value='' disabled selected>No models found</option>";
                                    } else {
                                        modelInput.innerHTML = "<option value='any' selected>Any Model</option>";
                                    }

                                    // Populate model options
                                    models.forEach(model => {
                                        // Create element function reference: MDN Web Docs. (2023). Document: createElement() method - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement [Accessed 23 May 2024].
                                        const option = document.createElement("option");
                                        option.value = model.id;
                                        option.textContent = model.model;
                                        if (model.id == modelId) {
                                            option.selected = true;
                                        }
                                        if (modelOverride) {
                                            if (model.id == modelOverrideValue) {
                                                option.selected = true;
                                            }
                                        }  
                                        // Append child function reference: W3schools.com. (2024). HTML DOM Element appendChild() Method. [online] Available at: https://www.w3schools.com/jsref/met_node_appendchild.asp [Accessed 23 May 2024].
                                        modelInput.appendChild(option);
                                    });

                                    // Disabled property reference: W3schools.com. (2024). HTML DOM Select disabled Property. [online] Available at: https://www.w3schools.com/jsref/prop_select_disabled.asp [Accessed 23 May 2024].
                                    modelInput.disabled = false;
                                } else {
                                    // Disable model input if manufacturer not selected
                                    modelInput.innerHTML = "<option value='' disabled selected>Please select a Manufacturer first</option>";
                                    modelInput.disabled = true;
                                }
                            }

                            // Update fuel type input
                            if (updateFuelTypes) {
                                if (fuelTypes.length == 0) {
                                    fuelTypeInput.innerHTML = "<option value='' disabled selected>No fuel types found</option>";
                                } else {
                                    fuelTypeInput.innerHTML = "<option value='any' selected>Any Fuel Type</option>";
                                }

                                // Populate fuel type options
                                fuelTypes.forEach(fuelType => {
                                    const option = document.createElement("option");
                                    option.value = fuelType.id;
                                    option.textContent = fuelType.fuel_type;
                                    if (fuelType.id == fuelTypeId) {
                                        option.selected = true;
                                    }
                                    fuelTypeInput.appendChild(option);
                                });
                            }

                            return;
                        }
                    }
                }
            };

            // Send the request with parameters
            request.send(params);
        }
    }
}

/**
 * Displays the login form for the customer user account.
 * @param {string|null} username - The username to pre-fill in the login form.
 */
function login(username = null) {
    // Get the login form element
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("login-customer-user-account");

    // If the element exists
    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the form
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the username input element within the form
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let usernameInput = element.querySelector(".username");

        // If the username input exists and a username is provided, pre-fill the input
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (usernameInput && username) {
            usernameInput.value = username;
        }
    }
}

/**
 * Displays the purchase car form.
 */
function purchaseCar() {
    // Get the purchase car form element
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("purchase-car");

    // If the element exists
    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the form
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}