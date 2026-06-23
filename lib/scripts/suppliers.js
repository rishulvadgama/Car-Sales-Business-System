/**
 * suppliers.js - Controls interactions on the suppliers page.
 * 
 * This JavaScript file is responsible for managing interactions and data retrieval
 * related to the suppliers page of the system. It contains functions
 * to fetch suppliers from the database, display order details on the UI, and initialize
 * the suppliers page.
 */

"use strict";

/**
 * Displays the form to add a new supplier.
 * 
 * @param {string|null} name - The name of the supplier to prefill in the form.
 * @param {string|null} phoneNumber - The phone number of the supplier to prefill in the form.
 * @param {string|null} emailAddress - The email address of the supplier to prefill in the form.
 * @param {string|null} address - The postal address of the supplier to prefill in the form.
 */
function addSupplier(name = null, phoneNumber = null, emailAddress = null, address = null) {
    // Get the element with the ID "add-supplier"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("add-supplier");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the name input field, phone number input field, email address input field, and address input field within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let nameInput = element.querySelector(".name");
        let phoneNumberInput = element.querySelector(".phone-number");
        let emailAddressInput = element.querySelector(".email-address");
        let addressInput = element.querySelector(".postal-address");

        // If the name input field exists, set its value to the provided name
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024]
        if (nameInput) {
            nameInput.value = name;
        }
        // If the phone number input field exists, set its value to the provided phone number
        if (phoneNumberInput) {
            phoneNumberInput.value = phoneNumber;
        }
        // If the email address input field exists, set its value to the provided email address
        if (emailAddressInput) {
            emailAddressInput.value = emailAddress;
        }
        // If the address input field exists, set its value to the provided address
        if (addressInput) {
            addressInput.value = address;
        }
    }
}

/**
 * Displays the form to edit a supplier.
 * 
 * @param {string} supplierId - The ID of the supplier to be edited.
 * @param {string} name - The new name of the supplier.
 * @param {string|null} phoneNumber - The new phone number of the supplier.
 * @param {string|null} emailAddress - The new email address of the supplier.
 * @param {string|null} address - The new postal address of the supplier.
 */
function editSupplier(supplierId, name, phoneNumber = null, emailAddress = null, address = null) {
    // Get the element with the ID "edit-supplier"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("edit-supplier");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the submit button, name input field, phone number input field, email address input field, and address input field within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".edit-supplier-button");
        let nameInput = element.querySelector(".name");
        let phoneNumberInput = element.querySelector(".phone-number");
        let emailAddressInput = element.querySelector(".email-address");
        let addressInput = element.querySelector(".postal-address");

        // If the submit button exists and the supplierId is provided, set its value to the supplierId
        // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024]
        if (submitButton && supplierId) {
            submitButton.value = supplierId;
        }
        // If the name input field exists, set its value to the new name of the supplier
        if (nameInput) {
            nameInput.value = name;
        }
        // If the phone number input field exists, set its value to the new phone number of the supplier
        if (phoneNumberInput) {
            phoneNumberInput.value = phoneNumber;
        }
        // If the email address input field exists, set its value to the new email address of the supplier
        if (emailAddressInput) {
            emailAddressInput.value = emailAddress;
        }
        // If the address input field exists, set its value to the new postal address of the supplier
        if (addressInput) {
            addressInput.value = address;
        }
    }
}

/**
 * Displays the form to delete a supplier.
 * 
 * @param {string} supplierId - The ID of the supplier to be deleted.
 */
function deleteSupplier(supplierId) {
    // Get the element with the ID "delete-supplier"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("delete-supplier");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get the submit button within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let submitButton = element.querySelector(".delete-supplier-button");

        // If the submit button exists and the supplierId is provided, set its value to the supplierId
        if (submitButton && supplierId) {
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            submitButton.value = supplierId;
        }
    }
}

/**
 * Displays the form to open filters for suppliers.
 */
function openFilters() {
    // Get the element with the ID "filter-suppliers"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-suppliers");

    // If the element exists
    if (element) {
        // Remove the "hidden" class and add the "flex" class to display the element
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }
}

/**
 * Validates the filter form for suppliers.
 * 
 * @returns {boolean} - Returns true if the filter form is valid; otherwise, returns false.
 */
function validateFilterForm() {
    // Get the element with the ID "filter-suppliers"
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("filter-suppliers");

    // If the element exists
    if (element) {
        // Get the checkboxes for filtering suppliers with and without expenses within the element
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let withOrdersInput = element.querySelector(".with-expenses");
        let withoutOrdersInput = element.querySelector(".without-expenses");

        // If both checkboxes exist
        if (withOrdersInput && withoutOrdersInput) {
            // If neither checkbox is checked
            // Checked property reference: W3schools.com. (2024). HTML DOM Input Checkbox checked Property. [online] Available at: https://www.w3schools.com/jsref/prop_checkbox_checked.asp [Accessed 23 May 2024].
            if (!withOrdersInput.checked && !withoutOrdersInput.checked) {
                // Show the filter error message
                let errorElement = element.querySelector(".filter-error");
                if (errorElement) {
                    // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
                    errorElement.classList.remove("hidden");
                }
                // Return false to indicate that the filter form is not valid
                return false;
            }
        }
    }
    // Return true to indicate that the filter form is valid
    return true;
}