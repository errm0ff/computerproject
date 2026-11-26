document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const OPTIONS_API =
        "/computerproject/api/employer/job-options";

    const CREATE_API =
        "/computerproject/api/employer/jobs";

    const DASHBOARD_URL =
        "/computerproject/employer";

    const $ = id => document.getElementById(id);

    const form = $("create-job-form");
    if (!form) return;

    const button = $("create-job-button");
    const buttonText = $("create-job-button-text");
    const message = $("job-message");
    const loading = $("options-loading");

    const fields = {
        title: $("title"),
        description: $("description"),
        location_id: $("location_id"),
        category_id: $("category_id"),
        price: $("price"),
        skills_required: $("skills_required")
    };

    let submitting = false;
    let created = false;

    /* ======================================================
       GENERAL HELPERS
       ====================================================== */

    function showMessage(value, success = false) {
        message.textContent = String(value);
        message.className = success
            ? "create-job-message is-success"
            : "create-job-message is-error";

        message.hidden = false;
    }

    function clearMessage() {
        message.textContent = "";
        message.hidden = true;
        message.classList.remove("is-error", "is-success");
    }

    function clearFieldError(name) {
        const error = $("error-" + name);
        const field = fields[name];

        if (error) {
            error.textContent = "";
            error.hidden = true;
        }

        if (field) {
            field.classList.remove("is-invalid");
            field.removeAttribute("aria-invalid");

            field.closest(".create-job-payment-wrapper")
                ?.classList.remove("is-invalid");
        }
    }

    function clearErrors() {
        clearMessage();

        [
            "title",
            "description",
            "location_id",
            "category_id",
            "price"
        ].forEach(clearFieldError);
    }

    function showFieldError(name, value) {
        const error = $("error-" + name);
        const field = fields[name];

        if (!error || !field) return;

        error.textContent = Array.isArray(value)
            ? value.join(" ")
            : String(value);

        error.hidden = false;
        field.classList.add("is-invalid");
        field.setAttribute("aria-invalid", "true");

        field.closest(".create-job-payment-wrapper")
            ?.classList.add("is-invalid");
    }

    function showFieldErrors(errors) {
        if (!errors || typeof errors !== "object") return;

        Object.entries(errors).forEach(([name, value]) => {
            if (Object.prototype.hasOwnProperty.call(fields, name)) {
                showFieldError(name, value);
            }
        });
    }

    function setSubmitting(value) {
        button.disabled = value;

        buttonText.textContent = value
            ? "Creating Job..."
            : "Create Job";

        Object.values(fields).forEach(field => {
            field.disabled = value;
        });
    }

    /* ======================================================
       CHARACTER COUNTERS
       ====================================================== */

    function updateCounters() {
        $("title-counter").textContent =
            `${fields.title.value.length} / 70`;

        $("description-counter").textContent =
            `${fields.description.value.length} / 400`;
    }

    fields.title.addEventListener("input", updateCounters);
    fields.description.addEventListener("input", updateCounters);

    /* ======================================================
       CLEAR ERRORS WHEN EDITING
       ====================================================== */

    Object.entries(fields).forEach(([name, field]) => {
        const eventName =
            field.tagName === "SELECT" ||
            field.type === "checkbox"
                ? "change"
                : "input";

        field.addEventListener(eventName, () => {
            clearFieldError(name);
            clearMessage();
        });
    });

    /* ======================================================
       POPULATE SELECT
       ====================================================== */

    function populateSelect(select, items, idKey, nameKey) {
        // Keep the first placeholder option.
        select.replaceChildren(select.options[0]);

        items.forEach(item => {
            const option = document.createElement("option");

            option.value = String(item[idKey]);
            option.textContent = String(item[nameKey]);

            select.appendChild(option);
        });
    }

    /* ======================================================
       LOAD FORM OPTIONS
       ====================================================== */

    async function loadOptions() {
        loading.hidden = false;
        form.hidden = true;

        try {
            const response = await fetch(OPTIONS_API, {
                method: "GET",
                credentials: "same-origin",
                headers: {
                    "Accept": "application/json"
                }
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
                throw new Error(
                    result.message ||
                    "Unable to load form options."
                );
            }

            const locations = result.data?.locations;
            const categories = result.data?.categories;

            if (
                !Array.isArray(locations) ||
                !Array.isArray(categories)
            ) {
                throw new Error(
                    "Invalid locations or categories data."
                );
            }

            populateSelect(
                fields.location_id,
                locations,
                "l_id",
                "l_name"
            );

            populateSelect(
                fields.category_id,
                categories,
                "cat_id",
                "cat_name"
            );

            form.hidden = false;

        } catch (error) {
            console.error("Job options API error:", error);

            showMessage(
                error.message ||
                "Unable to load job form."
            );

        } finally {
            loading.hidden = true;
        }
    }

    /* ======================================================
       VALIDATION
       ====================================================== */

    function validateForm() {
        let valid = true;
        let firstInvalid = null;

        for (const name of [
            "title",
            "description",
            "location_id",
            "category_id",
            "price"
        ]) {
            const field = fields[name];

            if (!field.checkValidity()) {
                showFieldError(
                    name,
                    field.validationMessage ||
                    "Please check this field."
                );

                firstInvalid ??= field;
                valid = false;
            }
        }

        // Whitespace-only content must not be accepted.
        for (const name of ["title", "description"]) {
            if (!fields[name].value.trim()) {
                showFieldError(
                    name,
                    "This field cannot be empty."
                );

                firstInvalid ??= fields[name];
                valid = false;
            }
        }

        if (!valid) firstInvalid?.focus();

        return valid;
    }

    /* ======================================================
       SAFE REDIRECT
       ====================================================== */

    function resolveRedirect(value) {
        if (typeof value !== "string") {
            return DASHBOARD_URL;
        }

        try {
            const target = new URL(
                value,
                window.location.origin
            );

            if (
                target.origin === window.location.origin &&
                (
                    target.pathname === "/computerproject" ||
                    target.pathname.startsWith("/computerproject/")
                )
            ) {
                return target.href;
            }
        } catch {
            // Use the dashboard fallback.
        }

        return DASHBOARD_URL;
    }

    /* ======================================================
       CREATE JOB
       ====================================================== */

    form.addEventListener("submit", async event => {
        event.preventDefault();

        if (submitting || created) return;

        clearErrors();

        if (!validateForm()) return;

        const csrfElement = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (!csrfElement) {
            showMessage(
                "Security token is unavailable. Please refresh the page."
            );
            return;
        }

        const jobData = {
            title: fields.title.value.trim(),
            description: fields.description.value.trim(),
            location_id: Number(fields.location_id.value),
            category_id: Number(fields.category_id.value),
            price: Number(fields.price.value),
            skills_required: fields.skills_required.checked
        };

        submitting = true;
        setSubmitting(true);

        try {
            const response = await fetch(CREATE_API, {
                method: "POST",
                credentials: "same-origin",

                headers: {
                    "Accept": "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-Token": csrfElement.content
                },

                body: JSON.stringify(jobData)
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
                    result.message || "Unable to create job."
                );

                showFieldErrors(result.errors);

                const firstInvalid = form.querySelector(
                    '[aria-invalid="true"]'
                );

                firstInvalid?.focus();
                return;
            }

            created = true;

            showMessage(
                result.message ||
                "Job created successfully. Redirecting...",
                true
            );

            buttonText.textContent = "Job Created";

            window.setTimeout(() => {
                window.location.assign(
                    resolveRedirect(result.redirect)
                );
            }, 800);

        } catch (error) {
            console.error("Create job API error:", error);

            showMessage(
                error.message ||
                "Unable to contact the server. Please try again."
            );

        } finally {
            submitting = false;

            if (!created) {
                setSubmitting(false);
            }
        }
    });

    /* ======================================================
       INITIALISE
       ====================================================== */

    updateCounters();
    loadOptions();
});