/**
 * settings.js - Controls interactions on the settings page.
 * 
 * This JavaScript file is responsible for managing interactions and data retrieval
 * related to the settings page of the system.
 */

"use strict";

/**
 * Displays the change password form.
 */
function changePassword() {
    // Get the element with the ID "change-password"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("change-password");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

/**
 * Displays the form to add an admin user account.
 * 
 * @param {string|null} username - The username to prefill in the form.
 */
function addAdminUserAccount(username = null) {
    // Get the element with the ID "add-admin-user-account"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-admin-user-account");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the username input field within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let usernameInput = element.querySelector(".username");

        // If the username input field exists
        if (usernameInput) {
            // Set the value of the username input field to the provided username
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            usernameInput.value = username;
        }
    }
}

/**
 * Displays the form to add a customer user account.
 * 
 * @param {string|null} username - The username to prefill in the form.
 * @param {string|null} customerId - The ID of the associated customer.
 */
function addCustomerUserAccount(username = null, customerId = null) {
    // Get the element with the ID "add-customer-user-account"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-customer-user-account");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the customer input field and username input field within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let customerInput = element.querySelector(".customer");
        let usernameInput = element.querySelector(".username");

        // If the customer input field exists and customerId is provided
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (customerInput && customerId) {
            // Set the value of the customer input field to the provided customerId
            customerInput.value = customerId;
        } else {
            // Set the value of the customer input field to "none" if customerId is not provided
            customerInput.value = "none";
        }

        // If the username input field exists
        if (usernameInput) {
            // Set the value of the username input field to the provided username
            usernameInput.value = username;
        }
    }
}

/**
 * Displays the form to edit the username of an admin user account.
 * 
 * @param {string} userAccountId - The ID of the user account to be edited.
 * @param {string} username - The new username.
 * @param {string} previousUsername - The previous username.
 */
function editAdminUserAccountUsername(userAccountId, username, previousUsername) {
    // Get the element with the ID "edit-admin-user-account-username"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-admin-user-account-username");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the username input field and previous username input field within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let usernameInput = element.querySelector(".username");
        let previousUsernameInput = element.querySelector(".previous-username");
        let submitButton = element.querySelector(".edit-admin-user-account-username-button");

        // If the username input field exists
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (usernameInput) {
            // Set the value of the username input field to the new username
            usernameInput.value = username;
        }

        // If the previous username input field exists
        if (previousUsernameInput) {
            // Set the value of the previous username input field to the previous username
            previousUsernameInput.value = previousUsername;
        }

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the userAccountId
            submitButton.value = userAccountId;
        }
    }
}

/**
 * Displays the form to edit the password of an admin user account.
 * 
 * @param {string} userAccountId - The ID of the user account to be edited.
 */
function editAdminUserAccountPassword(userAccountId) {
    // Get the element with the ID "edit-admin-user-account-password"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-admin-user-account-password");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".edit-admin-user-account-password-button");

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the userAccountId
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            submitButton.value = userAccountId;
        }
    }
}

/**
 * Displays the form to delete an admin user account.
 * 
 * @param {string} userAccountId - The ID of the user account to be deleted.
 */
function deleteAdminUserAccount(userAccountId) {
    // Get the element with the ID "delete-admin-user-account"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-admin-user-account");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".delete-admin-user-account-button");

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the userAccountId
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            submitButton.value = userAccountId;
        }
    }
}

/**
 * Displays the form to edit the username of a customer user account.
 * 
 * @param {string} userAccountId - The ID of the user account to be edited.
 * @param {string} username - The new username.
 * @param {string} previousUsername - The previous username.
 */
function editCustomerUserAccountUsername(userAccountId, username, previousUsername) {
    // Get the element with the ID "edit-customer-user-account-username"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-customer-user-account-username");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the username input field and previous username input field within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let usernameInput = element.querySelector(".username");
        let previousUsernameInput = element.querySelector(".previous-username");
        let submitButton = element.querySelector(".edit-customer-user-account-username-button");

        // If the username input field exists
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (usernameInput) {
            // Set the value of the username input field to the new username
            usernameInput.value = username;
        }

        // If the previous username input field exists
        if (previousUsernameInput) {
            // Set the value of the previous username input field to the previous username
            previousUsernameInput.value = previousUsername;
        }

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the userAccountId
            submitButton.value = userAccountId;
        }
    }
}

/**
 * Displays the form to edit the password of a customer user account.
 * 
 * @param {string} userAccountId - The ID of the user account to be edited.
 */
function editCustomerAccountPassword(userAccountId) {
    // Get the element with the ID "edit-customer-user-account-password"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-customer-user-account-password");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".edit-customer-user-account-password-button");

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the userAccountId
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            submitButton.value = userAccountId;
        }
    }
}

/**
 * Displays the form to edit the associated customer of a customer user account.
 * 
 * @param {string} userAccountId - The ID of the user account to be edited.
 * @param {string} customerId - The ID of the new associated customer.
 * @param {string} previousCustomerId - The ID of the previous associated customer.
 * @param {string} customerLabel - The label of the new associated customer.
 */
function editCustomerUserAccountCustomer(userAccountId, customerId, previousCustomerId, customerLabel) {
    // Get the element with the ID "edit-customer-user-account-customer"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-customer-user-account-customer");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the customer input field, previous customer input field, customer label input field, and submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let customerInput = element.querySelector(".customer");
        let previousCustomerInput = element.querySelector(".previous-customer");
        let customerLabelInput = element.querySelector(".customer-label");
        let submitButton = element.querySelector(".edit-customer-user-account-customer-button");

        // If the customer input field exists
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (customerInput) {
            // If customerId is not "none", create an option element and add it to the customer input field
            if (customerId != "none") {
                // Create element function reference: MDN Web Docs. (2023). Document: createElement() method - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Document/createElement [Accessed 23 May 2024].
                var option = document.createElement("option");
                option.text = customerLabel;
                option.value = customerId;
                customerInput.add(option);
            }
            // Set the value of the customer input field to the new customerId
            customerInput.value = customerId;
        }

        // If the previous customer input field exists
        if (previousCustomerInput) {
            // Set the value of the previous customer input field to the previousCustomerId
            previousCustomerInput.value = previousCustomerId;
        }

        // If the customer label input field exists
        if (customerLabelInput) {
            // Set the value of the customer label input field to the customerLabel
            customerLabelInput.value = customerLabel;
        }

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the userAccountId
            submitButton.value = userAccountId;
        }
    }
}

/**
 * Displays the form to delete a customer user account.
 * 
 * @param {string} userAccountId - The ID of the user account to be deleted.
 * @param {string} customerId - The ID of the associated customer.
 */
function deleteCustomerUserAccount(userAccountId, customerId) {
    // Get the element with the ID "delete-customer-user-account"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-customer-user-account");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the customer input field and submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let customerInput = element.querySelector(".customer");
        let submitButton = element.querySelector(".delete-customer-user-account-button");

        // If the customer input field exists
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (customerInput) {
            // Set the value of the customer input field to the customerId
            customerInput.value = customerId;
        }

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the userAccountId
            submitButton.value = userAccountId;
        }
    }
}

/**
 * Displays the form to add a manufacturer.
 * 
 * @param {string|null} manufacturer - The manufacturer name to prefill in the form.
 */
function addManufacturer(manufacturer = null) {
    // Get the element with the ID "add-manufacturer"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-manufacturer");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the manufacturer input field within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let manufacturerInput = element.querySelector(".manufacturer");

        // If the manufacturer input field exists
        if (manufacturerInput) {
            // Set the value of the manufacturer input field to the provided manufacturer
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            manufacturerInput.value = manufacturer;
        }
    }
}

/**
 * Displays the form to edit a manufacturer.
 * 
 * @param {string} manufacturerId - The ID of the manufacturer to be edited.
 * @param {string} manufacturer - The new manufacturer name.
 * @param {string} previousManufacturer - The previous manufacturer name.
 */
function editManufacturer(manufacturerId, manufacturer, previousManufacturer) {
    // Get the element with the ID "edit-manufacturer"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-manufacturer");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the manufacturer input field, previous manufacturer input field, and submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let manufacturerInput = element.querySelector(".manufacturer");
        let previousManufacturerInput = element.querySelector(".previous-manufacturer");
        let submitButton = element.querySelector(".edit-manufacturer-button");

        // If the manufacturer input field exists
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (manufacturerInput) {
            // Set the value of the manufacturer input field to the new manufacturer name
            manufacturerInput.value = manufacturer;
        }

        // If the previous manufacturer input field exists
        if (previousManufacturerInput) {
            // Set the value of the previous manufacturer input field to the previous manufacturer name
            previousManufacturerInput.value = previousManufacturer;
        }

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the manufacturerId
            submitButton.value = manufacturerId;
        }
    }
}

/**
 * Displays the form to delete a manufacturer.
 * 
 * @param {string} manufacturerId - The ID of the manufacturer to be deleted.
 */
function deleteManufacturer(manufacturerId) {
    // Get the element with the ID "delete-manufacturer"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-manufacturer");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".delete-manufacturer-button");

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the manufacturerId
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            submitButton.value = manufacturerId;
        }
    }
}

/**
 * Displays the form to add a model.
 * 
 * @param {string|null} model - The model name to prefill in the form.
 */
function addModel(model = null) {
    // Get the element with the ID "add-model"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-model");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the model input field within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let modelInput = element.querySelector(".model");

        // If the model input field exists
        if (modelInput) {
            // Set the value of the model input field to the provided model
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            modelInput.value = model;
        }
    }
}

/**
 * Displays the form to edit a model.
 * 
 * @param {string} modelId - The ID of the model to be edited.
 * @param {string} model - The new model name.
 * @param {string} previousModel - The previous model name.
 */
function editModel(modelId, model, previousModel) {
    // Get the element with the ID "edit-model"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-model");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the model input field, previous model input field, and submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let modelInput = element.querySelector(".model");
        let previousModelInput = element.querySelector(".previous-model");
        let submitButton = element.querySelector(".edit-model-button");

        // If the model input field exists
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (modelInput) {
            // Set the value of the model input field to the new model name
            modelInput.value = model;
        }

        // If the previous model input field exists
        if (previousModelInput) {
            // Set the value of the previous model input field to the previous model name
            previousModelInput.value = previousModel;
        }

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the modelId
            submitButton.value = modelId;
        }
    }
}

/**
 * Displays the form to delete a model.
 * 
 * @param {string} modelId - The ID of the model to be deleted.
 */
function deleteModel(modelId) {
    // Get the element with the ID "delete-model"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-model");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".delete-model-button");

        // If the submit button exists
        if (submitButton) {
            // Set the value of the submit button to the modelId
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            submitButton.value = modelId;
        }
    }
}