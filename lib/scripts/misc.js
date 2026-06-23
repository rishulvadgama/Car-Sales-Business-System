/**
 * misc.js - Controls general interactions around the system.
 * 
 * This file contains functions that are commonly shared by multiple pages
 * across the system. These functions are utilized for various purposes such as
 * handling common interactions, managing shared components, or implementing
 * utility functionalities that are needed in different parts of the system.
 */

"use strict";

/**
 * Toggles the visibility of the mobile navigation menu.
 */
function openMenu() {
    // Get the mobile navigation element
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let mobileNav = document.getElementById("mobile-nav");

    // Toggle its visibility class
    // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
    if (mobileNav.classList.contains("hidden")) {
        mobileNav.classList.replace("hidden", "block");
    } else {
        mobileNav.classList.replace("block", "hidden");
    }
}

/**
 * Hides the specified element by adding the 'hidden' class.
 * @param {string} elementId - The ID of the element to hide.
 */
function hideElement(elementId) {
    // Get the specified element
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById(elementId);

    // If the element exists, hide it
    if (element) {
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("flex");
        element.classList.add("hidden");
    }
}

/**
 * Displays a notification with an optional error message.
 * @param {string} message - The notification message to display.
 * @param {string|null} errorMessage - Optional error message to display.
 */
function showNotification(message, errorMessage = null) {
    // Get the notification element and its message and error elements
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("notification");
    // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
    let messageElement = element.querySelector(".notification-message");
    let errorElement = element.querySelector(".error-message");

    // If the notification element exists, display it
    if (element) {
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");
    }

    // Set the notification message
    if (messageElement) {
        // Text content property reference: MDN Web Docs. (2023). Node: textContent property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent [Accessed 23 May 2024].
        messageElement.textContent = message;
    }

    // Set the error message if provided
    if (errorElement) {
        errorElement.textContent = errorMessage;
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

    // If the element exists, display it and pre-fill the username if provided
    if (element) {
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let usernameInput = element.querySelector(".username");

        if (usernameInput && username) {
            // Value attribute reference: W3schools.com. (2024). HTML DOM Attribute value Property. [online] Available at: https://www.w3schools.com/jsref/prop_attr_value.asp [Accessed 23 May 2024].
            usernameInput.value = username;
        }
    }

    // Remove any error messages
    removeErrorMessage();
}

/**
 * Displays the account creation form with optional pre-filled data.
 * @param {string|null} firstName - The first name to pre-fill.
 * @param {string|null} lastName - The last name to pre-fill.
 * @param {string|null} phoneNumber - The phone number to pre-fill.
 * @param {string|null} emailAddress - The email address to pre-fill.
 * @param {string|null} postalAddress - The postal address to pre-fill.
 * @param {string|null} username - The username to pre-fill.
 */
function createAccount(firstName = null, lastName = null, phoneNumber = null, emailAddress = null, postalAddress = null, username = null) {
    // Hide the login form
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById("login-customer-user-account");

    if (element) {
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("flex");
        element.classList.add("hidden");
    }

    // Display the account creation form
    element = document.getElementById("add-customer-user-account");

    if (element) {
        // Classlist element reference: MDN Web Docs. (2023). Element: classList property - Web APIs | MDN. [online] Available at: https://developer.mozilla.org/en-US/docs/Web/API/Element/classList [Accessed 23 May 2024].
        element.classList.remove("hidden");
        element.classList.add("flex");

        // Get form inputs and pre-fill if provided
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let firstNameInput = element.querySelector(".first-name");
        let lastNameInput = element.querySelector(".last-name");
        let phoneNumberInput = element.querySelector(".phone-number");
        let emailAddressInput = element.querySelector(".email-address");
        let postalAddressInput = element.querySelector(".postal-address");
        let usernameInput = element.querySelector(".username");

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
        
        if (postalAddressInput) {
            postalAddressInput.value = postalAddress;
        }

        if (usernameInput) {
            usernameInput.value = username;
        }
    }

    // Remove any error messages
    removeErrorMessage();
}

/**
 * Displays an error message for the specified element.
 * @param {string} elementId - The ID of the element to display the error message for.
 * @param {string} message - The error message to display.
 */
function showErrorMessage(elementId, message) {
    // Get the specified element and its error message element
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById(elementId);

    // If the element exists, display the error message
    if (element) {
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let errorMessage = element.querySelector(".error-message");

        if (errorMessage) {
            errorMessage.innerText = message;
        }
    }
}

/**
 * Removes any error message for the specified element.
 * @param {string} elementId - The ID of the element to remove the error message from.
 */
function removeErrorMessage(elementId) {
    // Get the specified element and its error message element
    // Get element by id function reference: W3schools.com. (2024). HTML DOM Document getElementById() Method. [online] Available at: https://www.w3schools.com/jsref/met_document_getelementbyid.asp [Accessed 23 May 2024].
    let element = document.getElementById(elementId);

    // If the element exists, remove the error message
    if (element) {
        // Query selector function reference: W3schools.com. (2024). HTML DOM querySelector() Method. [online] Available at: https://www.w3schools.com/jsref/met_element_queryselector.asp#:~:text=The%20querySelector()%20method%20returns,the%20querySelectorAll()%20method%20instead. [Accessed 23 May 2024].
        let errorMessage = element.querySelector(".error-message");

        if (errorMessage) {
            errorMessage.innerText = null;
        }
    }
}