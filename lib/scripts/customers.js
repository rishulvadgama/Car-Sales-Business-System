/**
 * customers.js - Controls interactions on the customers page.
 * 
 * This JavaScript file is responsible for managing interactions and data retrieval
 * related to the customers page of the system. It contains functions to enable the ability
 * to add, edit, and remove customers through the UI on the system.
 */

"use strict";

/**
 * Function to display the add customer form and populate it with provided data.
 * @param {string} firstName - The first name of the customer.
 * @param {string} lastName - The last name of the customer.
 * @param {string} phoneNumber - The phone number of the customer.
 * @param {string} emailAddress - The email address of the customer.
 * @param {string} address - The postal address of the customer.
 */
function addCustomer(firstName = null, lastName = null, phoneNumber = null, emailAddress = null, address = null) {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-customer");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the form
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get form input elements
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let firstNameInput = element.querySelector(".first-name");
        let lastNameInput = element.querySelector(".last-name");
        let phoneNumberInput = element.querySelector(".phone-number");
        let emailAddressInput = element.querySelector(".email-address");
        let addressInput = element.querySelector(".postal-address");

        // Set pre-filled values if provided
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (firstNameInput) {
            firstNameInput.value = firstName;
        }
        if (lastNameInput) {
            lastNameInput.value = lastName;
        }
        if (phoneNumberInput) {
            phoneNumberInput.value = phoneNumber;
        }
        if (emailAddressInput) {
            emailAddressInput.value = emailAddress;
        }
        if (addressInput) {
            addressInput.value = address;
        }
    }
}

/**
 * Function to display the edit customer form and populate it with provided data.
 * @param {string} customerId - The ID of the customer being edited.
 * @param {string} firstName - The first name of the customer.
 * @param {string} lastName - The last name of the customer.
 * @param {string} phoneNumber - The phone number of the customer.
 * @param {string} emailAddress - The email address of the customer.
 * @param {string} address - The postal address of the customer.
 */
function editCustomer(customerId, firstName, lastName, phoneNumber = null, emailAddress = null, address = null) {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-customer");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the form
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get form input elements
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".edit-customer-button");
        let firstNameInput = element.querySelector(".first-name");
        let lastNameInput = element.querySelector(".last-name");
        let phoneNumberInput = element.querySelector(".phone-number");
        let emailAddressInput = element.querySelector(".email-address");
        let addressInput = element.querySelector(".postal-address");
        
        // Set pre-filled values if provided
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (submitButton && customerId) {
            submitButton.value = customerId;
        }
        if (firstNameInput) {
            firstNameInput.value = firstName;
        }
        if (lastNameInput) {
            lastNameInput.value = lastName;
        }
        if (phoneNumberInput) {
            phoneNumberInput.value = phoneNumber;
        }
        if (emailAddressInput) {
            emailAddressInput.value = emailAddress;
        }
        if (addressInput) {
            addressInput.value = address;
        }
    }
}

/**
 * Function to display the delete customer confirmation dialog.
 * @param {string} customerId - The ID of the customer being deleted.
 */
function deleteCustomer(customerId) {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-customer");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the form
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get form input elements
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".delete-customer-button");

        // Set pre-filled values if provided
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
        if (submitButton && customerId) {
            submitButton.value = customerId;
        }
    }
}

/**
 * Function to open the filters section for customer filtering.
 */
function openFilters() {
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-customers");

    if (element) {
        // Remove the 'hidden' class and add the 'flex' class to display the form
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

/**
 * Function to validate the filter form for customers.
 * @returns {boolean} Returns true if the form is valid, otherwise false.
 */
function validateFilterForm() {
    // Get the filter form element
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-customers");

    if (element) {
        // Get the 'with orders' and 'without orders' input elements
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let withOrdersInput = element.querySelector(".with-orders");
        let withoutOrdersInput = element.querySelector(".without-orders");

        // Check if both input elements exist
        if (withOrdersInput && withoutOrdersInput) {
            // Check if neither 'with orders' nor 'without orders' option is selected
            // Checked property reference: W3schools.com. (2024). HTML DOM Input Checkbox checked Property. [online] Available at: https://www.w3schools.com/jsref/prop_checkbox_checked.asp [Accessed 23 May 2024].
            if (!withOrdersInput.checked && !withoutOrdersInput.checked) {
                // Get the error message element
                let errorElement = element.querySelector(".filter-error");

                // Display the error message by removing the 'hidden' class
                if (errorElement) {
                    // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
                    errorElement.classList.remove("hidden");
                }

                // Return false indicating the form is invalid
                return false;
            }
        }
    }

    // Return true indicating the form is valid
    return true;
}