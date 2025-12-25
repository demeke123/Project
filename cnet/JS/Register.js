const emailPattern = /^[a-zA-Z0-9._%+-]+@(gmail\.com|outlook\.com|yahoo\.com)$/;
const personalPattern = /^[A-Za-z\s]+$/;
const contactPattern = /^(\+2519\d{8}|09\d{8})$/;  // Ethiopian number format

// Validation rules for each field
const validationRules = {
    company_name: {
        errorId: 'comError',
        validate: (val) => val.trim() !== "",
        message: "Please fill in Company name"
    },
    personal_name: {
        errorId: 'perError',
        validate: (val) => val.trim() !== "" && personalPattern.test(val),
        message: "Name must contain letters only"
    },
    email: {
        errorId: 'emaError',
        validate: (val) => val.trim() !== "" && emailPattern.test(val),
        message: "Please enter a valid email (Gmail, Outlook, Yahoo)"
    },
    contact: {
        errorId: 'conError',
        validate: (val) => contactPattern.test(val),
        message: "Phone number must start with +2519 or 09 and be 10 digits"
    },
    adress: {
        errorId: 'addError',
        validate: (val) => val.trim() !== "",
        message: "Please enter Address"
    },
    tin: {
        errorId: 'tinError',
        validate: (val) => val.trim() !== "",
        message: "Please fill in TIN number"
    },
    service_number: {
        errorId: 'serError',
        validate: (val) => val.trim() !== "" && contactPattern.test(val),
        message: "Service number must start with +2519 or 09 and be 10 digits"
    },
    duration: {
        errorId: 'durError',
        validate: (val) => val.trim() !== "",
        message: "Please fill in Duration"
    },
    start_date: {
        errorId: 'staError',
        validate: (val) => val.trim() !== "",
        message: "Please fill in Start Date"
    }
};

// Add real-time validation
Object.keys(validationRules).forEach(fieldId => {
    const field = document.getElementById(fieldId);
    const { errorId, validate, message } = validationRules[fieldId];
    const errorElement = document.getElementById(errorId);

    field.addEventListener('input', function () {
        if (!validate(field.value)) {
            errorElement.textContent = message;
        } else {
            errorElement.textContent = '';
        }
    });
});

