document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const BASE_URL = "/computerproject";

    const page = document.querySelector(".edit-job-page");
    if (!page) return;

    const jobId = Number(page.dataset.jobId);

    const $ = id => document.getElementById(id);

    const form = $("edit-job-form");
    const loadingElement = $("job-loading");
    const messageElement = $("job-message");

    const saveButton = $("save-button");
    const saveButtonText = $("save-button-text");
    const statusButton = $("status-button");
    const statusElement = $("job-status");

    const fields = {
        title: $("title"),
        description: $("description"),
        location_id: $("location_id"),
        category_id: $("category_id"),
        price: $("price"),
        skills_required: $("skills_required")
    };

    let currentJob = null;
    let isSaving = false;
    let isChangingStatus = false;

    /* ======================================================
       HELPERS
       ====================================================== */

    const isEnabled = value =>
        value === true ||
        value === 1 ||
        value === "1";

    function csrfToken() {
        return document.querySelector(
            'meta[name="csrf-token"]'
        )?.content || "";
    }

    function showMessage(text, success = false) {
        messageElement.textContent = String(text);

        messageElement.className = success
            ? "create-job-message is-success"
            : "create-job-message is-error";

        messageElement.hidden = false;
    }

    function clearMessage() {
        messageElement.textContent = "";
        messageElement.hidden = true;

        messageElement.classList.remove(
            "is-success",
            "is-error"
        );
    }

    function clearFieldError(name) {
        const field = fields[name];
        const error = $("error-" + name);

        if (error) {
            error.hidden = true;
            error.textContent = "";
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
        const field = fields[name];
        const error = $("error-" + name);

        if (!field || !error) return;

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

    function updateCounters() {
        $("title-counter").textContent =
            `${fields.title.value.length} / 70`;

        $("description-counter").textContent =
            `${fields.description.value.length} / 400`;
    }

    /* ======================================================
       API
       ====================================================== */

    async function apiRequest(url, method = "GET", data = null) {
        const options = {
            method,
            credentials: "same-origin",
            headers: {
                "Accept": "application/json"
            }
        };

        if (method !== "GET") {
            const token = csrfToken();

            if (!token) {
                throw new Error(
                    "Security token is unavailable. Please refresh."
                );
            }

            options.headers["X-CSRF-Token"] = token;
        }

        if (data !== null) {
            options.headers["Content-Type"] = "application/json";
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);

        let result;

        try {
            result = await response.json();
        } catch {
            throw new Error(
                "The server returned an invalid response."
            );
        }

        if (!response.ok || result.success !== true) {
            const error = new Error(
                result.message || "The operation failed."
            );

            error.fieldErrors = result.errors || null;
            throw error;
        }

        return result;
    }

    /* ======================================================
       FORM OPTIONS
       ====================================================== */

    function populateSelect(select, items, idKey, nameKey) {
        const placeholder = select.options[0];

        select.replaceChildren();

        if (placeholder) {
            select.appendChild(placeholder);
        }

        items.forEach(item => {
            const option = document.createElement("option");

            option.value = String(item[idKey]);
            option.textContent = String(item[nameKey]);

            select.appendChild(option);
        });
    }

    async function loadOptions() {
        const result = await apiRequest(
            `${BASE_URL}/api/employer/job-options`
        );

        const locations = result.data?.locations;
        const categories = result.data?.categories;

        if (
            !Array.isArray(locations) ||
            !Array.isArray(categories)
        ) {
            throw new Error("Invalid form options.");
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
    }

    /* ======================================================
       JOB STATUS
       ====================================================== */

    function updateStatusDisplay() {
        if (!currentJob) return;

        const open = isEnabled(currentJob.j_available);

        statusElement.textContent = open ? "Open" : "Closed";

        statusElement.classList.toggle("is-open", open);
        statusElement.classList.toggle("is-closed", !open);

        statusButton.textContent = open
            ? "Close Job"
            : "Reopen Job";

        statusButton.classList.toggle("is-close", open);
        statusButton.classList.toggle("is-reopen", !open);
    }

    /* ======================================================
       LOAD CURRENT JOB
       ====================================================== */

    async function loadJob() {
        const result = await apiRequest(
            `${BASE_URL}/api/employer/jobs/${jobId}`
        );

        if (!result.data || typeof result.data !== "object") {
            throw new Error("Invalid job data.");
        }

        currentJob = result.data;

        fields.title.value = currentJob.j_title ?? "";
        fields.description.value = currentJob.j_descr ?? "";
        fields.price.value = currentJob.j_price ?? "";

        fields.skills_required.checked = isEnabled(
            currentJob.j_skills_required
        );

        fields.location_id.value = String(
            currentJob.j_location ?? ""
        );

        fields.category_id.value = String(
            currentJob.j_category ?? ""
        );

        updateCounters();
        updateStatusDisplay();
    }

    /* ======================================================
       INITIALISATION
       ====================================================== */

    async function initialise() {
        loadingElement.hidden = false;
        form.hidden = true;

        if (!Number.isSafeInteger(jobId) || jobId <= 0) {
            showMessage("Invalid job ID.");
            loadingElement.hidden = true;
            return;
        }

        try {
            // Locations and categories must exist first.
            await loadOptions();
            await loadJob();

            form.hidden = false;

        } catch (error) {
            console.error("Edit job loading error:", error);

            showMessage(
                error.message || "Unable to load this job."
            );

        } finally {
            loadingElement.hidden = true;
        }
    }

    /* ======================================================
       FIELD EVENTS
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

            if (name === "title" || name === "description") {
                updateCounters();
            }
        });
    });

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
       SAVE CHANGES
       ====================================================== */

    form.addEventListener("submit", async event => {
        event.preventDefault();

        if (isSaving || isChangingStatus || !currentJob) return;

        clearErrors();

        if (!validateForm()) return;

        const jobData = {
            title: fields.title.value.trim(),
            description: fields.description.value.trim(),
            location_id: Number(fields.location_id.value),
            category_id: Number(fields.category_id.value),
            price: Number(fields.price.value),
            skills_required: fields.skills_required.checked
        };

        isSaving = true;
        saveButton.disabled = true;
        statusButton.disabled = true;
        saveButtonText.textContent = "Saving...";

        try {
            const result = await apiRequest(
                `${BASE_URL}/api/employer/jobs/${jobId}`,
                "PUT",
                jobData
            );

            // Keep local state consistent with saved fields.
            currentJob.j_title = jobData.title;
            currentJob.j_descr = jobData.description;
            currentJob.j_location = jobData.location_id;
            currentJob.j_category = jobData.category_id;
            currentJob.j_price = jobData.price;
            currentJob.j_skills_required =
                jobData.skills_required;

            showMessage(
                result.message || "Job updated successfully.",
                true
            );

        } catch (error) {
            console.error("Update job error:", error);

            showMessage(
                error.message || "Unable to update job."
            );

            showFieldErrors(error.fieldErrors);

        } finally {
            isSaving = false;
            saveButton.disabled = false;
            statusButton.disabled = false;
            saveButtonText.textContent = "Save Changes";
        }
    });

    /* ======================================================
       CLOSE / REOPEN
       ====================================================== */

    statusButton.addEventListener("click", async () => {
        if (!currentJob || isSaving || isChangingStatus) return;

        clearErrors();

        const newAvailability = !isEnabled(
            currentJob.j_available
        );

        isChangingStatus = true;
        statusButton.disabled = true;
        saveButton.disabled = true;

        const previousLabel = statusButton.textContent;
        statusButton.textContent = "Updating...";

        try {
            const result = await apiRequest(
                `${BASE_URL}/api/employer/jobs/${jobId}/status`,
                "PATCH",
                { available: newAvailability }
            );

            currentJob.j_available =
                result.data?.available ?? newAvailability;

            updateStatusDisplay();

            showMessage(
                result.message ||
                "Job status updated successfully.",
                true
            );

        } catch (error) {
            console.error("Job status error:", error);

            statusButton.textContent = previousLabel;

            showMessage(
                error.message ||
                "Unable to change job status."
            );

        } finally {
            isChangingStatus = false;
            statusButton.disabled = false;
            saveButton.disabled = false;
        }
    });

    initialise();
});