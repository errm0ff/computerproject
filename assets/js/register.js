document.addEventListener("DOMContentLoaded", () => {

    const API_URL = "/computerproject/api/auth/register";
    const LOGIN_URL = "/computerproject/auth/login";

    const form = document.getElementById("register-form");

    if (!form) return;

    const button = document.getElementById("register-button");
    const buttonText = document.getElementById("register-button-text");
    const buttonArrow = document.getElementById("register-button-arrow");
    const message = document.getElementById("register-message");

    const fields = {
        first_name: document.getElementById("first_name"),
        last_name: document.getElementById("last_name"),
        email: document.getElementById("email"),
        phone: document.getElementById("phone"),
        dob: document.getElementById("dob"),
        education_level: document.getElementById("education_level"),
        password: document.getElementById("password"),
        password_confirmation: document.getElementById(
            "password_confirmation"
        )
    };

    let submitting = false;
    let registered = false;

    /* ======================================================
       MESSAGES AND ERRORS
       ====================================================== */

    function clearMessage() {
        message.hidden = true;
        message.textContent = "";
        message.classList.remove("is-error", "is-success");
    }

    function showMessage(text, type = "error") {
        message.textContent = text;
        message.classList.remove("is-error", "is-success");
        message.classList.add(
            type === "success" ? "is-success" : "is-error"
        );
        message.hidden = false;
    }

    function clearFieldError(fieldName) {
        const field = fields[fieldName];
        const error = document.getElementById("error-" + fieldName);

        if (error) {
            error.textContent = "";
            error.hidden = true;
        }

        if (field) {
            field.classList.remove("is-invalid");
            field.removeAttribute("aria-invalid");

            const wrapper = field.closest(
                ".register-password-wrapper"
            );

            wrapper?.classList.remove("is-invalid");
        }
    }

    function setFieldError(fieldName, errorText) {
        const field = fields[fieldName];
        const error = document.getElementById("error-" + fieldName);

        if (!field || !error) return;

        error.textContent = Array.isArray(errorText)
            ? errorText.join(" ")
            : String(errorText);

        error.hidden = false;

        field.classList.add("is-invalid");
        field.setAttribute("aria-invalid", "true");

        field.closest(".register-password-wrapper")
            ?.classList.add("is-invalid");
    }

    function clearErrors() {
        clearMessage();

        Object.keys(fields).forEach(clearFieldError);
    }

    function showFieldErrors(errors) {
        if (!errors || typeof errors !== "object") return;

        Object.entries(errors).forEach(([name, errorText]) => {
            if (Object.hasOwn(fields, name)) {
                setFieldError(name, errorText);
            }
        });
    }

    function setLoading(loading) {
        button.disabled = loading;
        buttonText.textContent = loading
            ? "Creating account..."
            : "Create account";

        buttonArrow.hidden = loading;

        Object.values(fields).forEach(field => {
            field.disabled = loading;
        });

        document.querySelectorAll(
            ".register-password-toggle"
        ).forEach(toggle => {
            toggle.disabled = loading;
        });
    }

    /* ======================================================
       PASSWORD VISIBILITY
       ====================================================== */

    document.querySelectorAll(
        ".register-password-toggle"
    ).forEach(toggle => {

        toggle.addEventListener("click", () => {
            const targetId = toggle.dataset.target;
            const input = fields[targetId];

            if (!input) return;

            const show = input.type === "password";

            input.type = show ? "text" : "password";
            toggle.textContent = show ? "Hide" : "Show";

            const label = targetId === "password"
                ? "password"
                : "password confirmation";

            toggle.setAttribute(
                "aria-label",
                `${show ? "Hide" : "Show"} ${label}`
            );

            toggle.setAttribute("aria-pressed", String(show));
        });
    });

    /* ======================================================
       PASSWORD REQUIREMENTS
       ====================================================== */

    const passwordRules = {
        length: value => value.length >= 8,
        upper: value => /[A-Z]/.test(value),
        lower: value => /[a-z]/.test(value),
        number: value => /[0-9]/.test(value)
    };

    function updatePasswordRules() {
        const password = fields.password.value;

        Object.entries(passwordRules).forEach(([name, check]) => {
            const element = document.getElementById(
                "rule-" + name
            );

            element?.classList.toggle("is-met", check(password));
        });
    }

    fields.password.addEventListener("input", updatePasswordRules);

    /* ======================================================
       CLEAR INDIVIDUAL ERRORS
       ====================================================== */

    Object.entries(fields).forEach(([name, field]) => {

        const eventName = field.tagName === "SELECT"
            ? "change"
            : "input";

        field.addEventListener(eventName, () => {
            clearFieldError(name);
            clearMessage();
        });
    });

    /* ======================================================
       FORM VALIDATION
       ====================================================== */

    function validateForm() {
        let valid = true;
        let firstInvalidField = null;

        Object.entries(fields).forEach(([name, field]) => {

            if (!field.checkValidity()) {
                setFieldError(
                    name,
                    field.validationMessage ||
                    "Please check this field."
                );

                if (!firstInvalidField) {
                    firstInvalidField = field;
                }

                valid = false;
            }
        });

        const password = fields.password.value;

        if (
            password &&
            !Object.values(passwordRules).every(check => check(password))
        ) {
            setFieldError(
                "password",
                "Password must contain at least 8 characters, " +
                "an uppercase letter, a lowercase letter and a number."
            );

            if (!firstInvalidField) {
                firstInvalidField = fields.password;
            }

            valid = false;
        }

        if (
            fields.password_confirmation.value &&
            fields.password_confirmation.value !== password
        ) {
            setFieldError(
                "password_confirmation",
                "Passwords do not match."
            );

            if (!firstInvalidField) {
                firstInvalidField = fields.password_confirmation;
            }

            valid = false;
        }

        if (!valid) {
            firstInvalidField?.focus();
        }

        return valid;
    }

    /* ======================================================
       REGISTRATION SUBMISSION
       ====================================================== */

    form.addEventListener("submit", async event => {

        event.preventDefault();

        if (submitting || registered) return;

        clearErrors();

        if (!validateForm()) return;

        const csrfElement = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (!csrfElement) {
            showMessage(
                "Security token is missing. Please refresh the page."
            );
            return;
        }

        const registrationData = {
            first_name: fields.first_name.value.trim(),
            last_name: fields.last_name.value.trim(),
            email: fields.email.value.trim(),
            phone: fields.phone.value.trim(),
            dob: fields.dob.value,
            education_level: Number(fields.education_level.value),
            password: fields.password.value,
            password_confirmation: fields.password_confirmation.value
        };

        submitting = true;
        setLoading(true);

        try {

            const response = await fetch(API_URL, {
                method: "POST",
                credentials: "same-origin",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-Token": csrfElement.content
                },

                body: JSON.stringify(registrationData)
            });

            let result;

            try {
                result = await response.json();
            } catch {
                throw new Error(
                    "The server returned an invalid response."
                );
            }

            if (!response.ok || result.success !== true) {

                showMessage(
                    typeof result.message === "string"
                        ? result.message
                        : "Registration failed. Please try again."
                );

                showFieldErrors(result.errors);

                const firstInvalid = form.querySelector(
                    '[aria-invalid="true"]'
                );

                firstInvalid?.focus();

                return;
            }

            /* Registration successful */

            registered = true;

            showMessage(
                result.message ||
                "Account created successfully. Redirecting to login...",
                "success"
            );

            form.reset();
            updatePasswordRules();

            buttonText.textContent = "Account created";
            buttonArrow.hidden = true;

            // Preserve the original redirect behaviour.
            window.setTimeout(() => {
                window.location.assign(LOGIN_URL);
            }, 1500);

        } catch (error) {

            console.error("Registration error:", error);

            showMessage(
                error.message ||
                "Unable to contact the server. Please try again."
            );

        } finally {

            submitting = false;

            if (!registered) {
                setLoading(false);
            }
        }
    });

    updatePasswordRules();
});