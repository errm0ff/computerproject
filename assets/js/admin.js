document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const API = "/computerproject/api/admin";

    let adminData = null;
    let editingJob = null;
    let loading = false;

    const $ = id => document.getElementById(id);

    const sections = [
        "users-section",
        "jobs-section",
        "applications-section",
        "reference-section"
    ];

    const messageElement = $("admin-message");
    const statisticsElement = $("admin-statistics");

    const userEditor = $("user-editor");
    const userForm = $("user-form");
    const jobEditor = $("admin-job-editor");
    const jobForm = $("admin-job-form");
    const applicationEditor = $("admin-application-editor");
    const applicationForm = $("admin-application-form");

    /* ======================================================
       HELPERS
       ====================================================== */

    const text = value =>
        value === null || value === undefined
            ? ""
            : String(value);

    const number = value => Number(value) || 0;

    const bool = value =>
        value === true ||
        value === 1 ||
        value === "1";

    const money = value => {
        const price = Number(value);

        return Number.isFinite(price)
            ? new Intl.NumberFormat("en-GB", {
                style: "currency",
                currency: "GBP"
            }).format(price)
            : "—";
    };

    function create(tag, className = "", value = null) {
        const element = document.createElement(tag);

        if (className) {
            element.className = className;
        }

        if (value !== null) {
            element.textContent = text(value);
        }

        return element;
    }

    function cell(value) {
        return create("td", "", value);
    }

    function emptyRow(body, columns, message) {
        const row = create("tr");
        const td = create("td", "", message);
        td.colSpan = columns;
        td.className = "text-center py-4";
        row.appendChild(td);
        body.appendChild(row);
    }

    function setValue(id, value) {
        const element = $(id);
        if (element) element.value = text(value);
    }

    function getValue(id) {
        return $(id)?.value ?? "";
    }

    function checked(id) {
        return $(id)?.checked ?? false;
    }

    function showMessage(message, success = true) {
        messageElement.textContent = text(message);
        messageElement.className = success
            ? "admin-message alert alert-success"
            : "admin-message alert alert-danger";
        messageElement.hidden = false;

        messageElement.scrollIntoView({
            behavior: "smooth",
            block: "nearest"
        });
    }

    function hideMessage() {
        messageElement.textContent = "";
        messageElement.hidden = true;
    }

    function csrfToken() {
        return document.querySelector(
            'meta[name="csrf-token"]'
        )?.content ?? "";
    }

    /* ======================================================
       API REQUESTS
       ====================================================== */

    async function adminRequest(url, method = "GET", data = null) {
        const options = {
            method,
            credentials: "same-origin",
            headers: {
                "Accept": "application/json"
            }
        };

        if (method !== "GET") {
            options.headers["X-CSRF-Token"] = csrfToken();
        }

        if (data !== null) {
            options.headers["Content-Type"] = "application/json";
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const responseText = await response.text();

        let result;

        try {
            result = responseText
                ? JSON.parse(responseText)
                : {};
        } catch {
            console.error("Invalid API response:", responseText);
            throw new Error(
                "The server returned an invalid JSON response."
            );
        }

        if (!response.ok || result.success === false) {
            throw new Error(
                result.message || "Operation failed."
            );
        }

        return result;
    }

    async function performAction(url, method, data, successText) {
        try {
            const result = await adminRequest(url, method, data);

            await loadData();

            showMessage(result.message || successText, true);
            return true;
        } catch (error) {
            console.error("Admin operation:", error);
            showMessage(error.message, false);
            return false;
        }
    }

    /* ======================================================
       NAVIGATION
       ====================================================== */

    function activateSection(sectionId) {
        if (!sections.includes(sectionId)) return;

        hideMessage();

        sections.forEach(id => {
            const section = $(id);
            if (section) section.hidden = id !== sectionId;
        });

        document.querySelectorAll(
            ".admin-section-button"
        ).forEach(button => {
            const active = button.dataset.section === sectionId;

            button.classList.toggle("active", active);
            button.classList.toggle("btn-primary", active);
            button.classList.remove("btn-outline-primary");
            button.setAttribute("aria-pressed", String(active));
        });
    }

    document.querySelectorAll(
        ".admin-section-button"
    ).forEach(button => {
        button.addEventListener("click", () => {
            activateSection(button.dataset.section);
        });
    });

    /* ======================================================
       STATISTICS
       ====================================================== */

    function renderStatistics() {
        statisticsElement.replaceChildren();

        const stats = adminData.statistics || {};

        const items = [
            { label: "Users", value: stats.users ?? 0, icon: "♙" },
            { label: "Jobs", value: stats.jobs ?? 0, icon: "▣" },
            {
                label: "Applications",
                value: stats.applications ?? 0,
                icon: "☷"
            }
        ];

        items.forEach(item => {
            const card = create("div", "card shadow-sm");
            const body = create("div", "card-body");

            const icon = create("span", "admin-stat-icon", item.icon);
            const title = create("h5", "card-title", item.label);
            const value = create("div", "fs-3", item.value);

            body.append(icon, title, value);
            card.appendChild(body);
            statisticsElement.appendChild(card);
        });
    }

    /* ======================================================
       SELECT OPTIONS
       ====================================================== */

    function fillSelect(id, items, valueKey, labelKey) {
        const select = $(id);
        if (!select) return;

        select.replaceChildren();

        items.forEach(item => {
            const option = document.createElement("option");
            option.value = item[valueKey];
            option.textContent = text(item[labelKey]);
            select.appendChild(option);
        });
    }

    function fillUserSelects() {
        fillSelect(
            "user_privilege",
            adminData.privileges || [],
            "p_id",
            "p_name"
        );

        fillSelect(
            "user_status",
            adminData.account_statuses || [],
            "a_s_id",
            "a_s_name"
        );
    }

    function fillJobSelects() {
        const employers = (adminData.users || [])
            .filter(user => number(user.u_privilege) === 2)
            .map(user => ({
                id: user.u_id,
                name: `${user.u_fname} ${user.u_lname} — ${user.u_email}`
            }));

        fillSelect("admin_job_employer", employers, "id", "name");

        fillSelect(
            "admin_job_location",
            adminData.locations || [],
            "l_id",
            "l_name"
        );

        fillSelect(
            "admin_job_category",
            adminData.categories || [],
            "cat_id",
            "cat_name"
        );
    }

    function fillApplicationSelects() {
        const applicants = (adminData.users || [])
            .filter(user => number(user.u_privilege) === 1)
            .map(user => ({
                id: user.u_id,
                name: `${user.u_fname} ${user.u_lname} — ${user.u_email}`
            }));

        fillSelect(
            "admin_application_user",
            applicants,
            "id",
            "name"
        );

        const jobs = (adminData.jobs || []).map(job => ({
            id: job.j_id,
            name: `#${job.j_id} — ${job.j_title}`
        }));

        fillSelect(
            "admin_application_job",
            jobs,
            "id",
            "name"
        );

        fillSelect(
            "admin_application_status",
            adminData.application_statuses || [],
            "status_id",
            "status_name"
        );
    }

    /* ======================================================
       ACTION BUTTONS
       ====================================================== */

    function actionButton(label, className, callback) {
        const button = create(
            "button",
            `btn btn-sm ${className}`,
            label
        );

        button.type = "button";
        button.addEventListener("click", callback);

        return button;
    }

    function actionCell(buttons) {
        const td = create("td");
        const wrapper = create("div", "admin-row-actions");

        buttons.forEach(button => wrapper.appendChild(button));

        td.appendChild(wrapper);
        return td;
    }

    /* ======================================================
       USERS — EDITOR
       ====================================================== */

    function openUserEditor(user = null) {
        hideMessage();

        userForm.reset();

        const isEdit = !!user;

        setValue("user_id", isEdit ? user.u_id : "");
        setValue("user_first_name", user?.u_fname ?? "");
        setValue("user_last_name", user?.u_lname ?? "");
        setValue("user_email", user?.u_email ?? "");
        setValue("user_phone", user?.u_phone ?? "");

        if (isEdit) {
            setValue("user_privilege", user.u_privilege);
            setValue("user_status", user.u_account_status);
            setValue("user_education", user.u_education_lv);
            setValue("user_sharecode", user.u_sharecode);
            setValue(
                "user_dob",
                user.u_dob === "0000-00-00"
                    ? ""
                    : user.u_dob
            );
        } else {
            setValue("user_sharecode", 0);
            setValue("user_education", 1);
        }

        setValue("user_password", "");

        $("password-field").hidden = isEdit;

        $("user-editor-title").textContent = isEdit
            ? `Edit User #${user.u_id}`
            : "Create User";

        userEditor.hidden = false;

        userEditor.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    }

    $("new-user-button").addEventListener("click", () => {
        openUserEditor();
    });

    $("cancel-user-button").addEventListener("click", () => {
        userEditor.hidden = true;
    });

    /* ======================================================
       USERS — PASSWORD
       ====================================================== */

    async function changePassword(user) {
        const password = window.prompt(
            `Enter a new password for ${user.u_email}:`
        );

        if (password === null || password === "") return;

        await performAction(
            `${API}/users/${encodeURIComponent(user.u_id)}/password`,
            "PATCH",
            { password },
            "Password changed successfully."
        );
    }

    /* ======================================================
       USERS — DELETE
       ====================================================== */

    async function deleteUser(user) {
        const confirmed = window.confirm(
            `Delete ${user.u_fname} ${user.u_lname}?\n\n` +
            "Their applications, jobs and related data may also be deleted."
        );

        if (!confirmed) return;

        await performAction(
            `${API}/users/${encodeURIComponent(user.u_id)}`,
            "DELETE",
            null,
            "User deleted successfully."
        );
    }

    /* ======================================================
       USERS — RENDER
       ====================================================== */

    function renderUsers() {
        const body = $("users-table-body");
        body.replaceChildren();

        const users = adminData.users || [];

        if (!users.length) {
            emptyRow(body, 7, "No users found.");
            return;
        }

        users.forEach(user => {
            const row = create("tr");

            row.append(
                cell(user.u_id),
                cell(`${user.u_fname} ${user.u_lname}`),
                cell(user.u_email),
                cell(user.privilege_name),
                cell(user.account_status_name),
                cell(user.u_regdate)
            );

            row.appendChild(actionCell([
                actionButton("Edit", "btn-primary", () => {
                    openUserEditor(user);
                }),

                actionButton("Password", "btn-warning", () => {
                    changePassword(user);
                }),

                actionButton("Delete", "btn-danger", () => {
                    deleteUser(user);
                })
            ]));

            body.appendChild(row);
        });
    }

    /* ======================================================
       USERS — SAVE
       ====================================================== */

    userForm.addEventListener("submit", async event => {
        event.preventDefault();
        hideMessage();

        if (!userForm.checkValidity()) {
            userForm.reportValidity();
            return;
        }

        const userId = getValue("user_id");

        const data = {
            first_name: getValue("user_first_name").trim(),
            last_name: getValue("user_last_name").trim(),
            email: getValue("user_email").trim(),
            phone: getValue("user_phone").trim(),
            privilege: number(getValue("user_privilege")),
            account_status: number(getValue("user_status")),
            education_level: number(getValue("user_education")),
            sharecode: number(getValue("user_sharecode")),
            dob: getValue("user_dob")
        };

        if (!userId) {
            data.password = getValue("user_password");

            if (!data.password) {
                showMessage("Please enter a password.", false);
                return;
            }
        }

        const url = userId
            ? `${API}/users/${encodeURIComponent(userId)}`
            : `${API}/users`;

        const success = await performAction(
            url,
            userId ? "PATCH" : "POST",
            data,
            "User saved successfully."
        );

        if (success) userEditor.hidden = true;
    });

    /* ======================================================
       JOBS — EDITOR
       ====================================================== */

    function openJobEditor(job = null) {
        hideMessage();
        jobForm.reset();

        editingJob = job;

        setValue("admin_job_id", job?.j_id ?? "");
        setValue("admin_job_title", job?.j_title ?? "");
        setValue("admin_job_description", job?.j_descr ?? "");
        setValue("admin_job_price", job?.j_price ?? "");

        if (job) {
            setValue("admin_job_employer", job.u_id);
            setValue("admin_job_location", job.j_location);
            setValue("admin_job_category", job.j_category);
        }

        $("admin_job_available").checked = job
            ? bool(job.j_available)
            : true;

        $("admin_job_skills").checked = job
            ? bool(job.j_skills_required)
            : false;

        $("admin-job-editor-title").textContent = job
            ? `Edit Job #${job.j_id}`
            : "Create Job";

        jobEditor.hidden = false;

        jobEditor.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    }

    $("admin-new-job-button").addEventListener("click", () => {
        openJobEditor();
    });

    $("admin-job-cancel").addEventListener("click", () => {
        editingJob = null;
        jobEditor.hidden = true;
    });

    /* ======================================================
       JOBS — DELETE
       ====================================================== */

    async function deleteJob(job) {
        const confirmed = window.confirm(
            `Delete job "${job.j_title}"?\n\n` +
            "All applications for this job may also be deleted."
        );

        if (!confirmed) return;

        await performAction(
            `${API}/jobs/${encodeURIComponent(job.j_id)}`,
            "DELETE",
            null,
            "Job deleted successfully."
        );
    }

    /* ======================================================
       JOBS — RENDER
       ====================================================== */

    function renderJobs() {
        const body = $("admin-jobs-body");
        body.replaceChildren();

        const jobs = adminData.jobs || [];

        if (!jobs.length) {
            emptyRow(body, 9, "No job listings found.");
            return;
        }

        jobs.forEach(job => {
            const row = create("tr");

            const status = create("span");
            status.className = bool(job.j_available)
                ? "admin-status-badge is-open"
                : "admin-status-badge is-closed";
            status.textContent = bool(job.j_available)
                ? "Open"
                : "Closed";

            const statusCell = create("td");
            statusCell.appendChild(status);

            row.append(
                cell(job.j_id),
                cell(job.j_title),
                cell(job.employer_name),
                cell(job.location_name),
                cell(job.category_name),
                cell(money(job.j_price)),
                statusCell,
                cell(job.applications_count)
            );

            row.appendChild(actionCell([
                actionButton("Edit", "btn-primary", () => {
                    openJobEditor(job);
                }),

                actionButton("Delete", "btn-danger", () => {
                    deleteJob(job);
                })
            ]));

            body.appendChild(row);
        });
    }

    /* ======================================================
       JOBS — SAVE
       ====================================================== */

    jobForm.addEventListener("submit", async event => {
        event.preventDefault();
        hideMessage();

        if (!jobForm.checkValidity()) {
            jobForm.reportValidity();
            return;
        }

        const jobId = getValue("admin_job_id");

        const data = {
            employer_id: number(getValue("admin_job_employer")),
            title: getValue("admin_job_title").trim(),
            description: getValue("admin_job_description").trim(),
            location_id: number(getValue("admin_job_location")),
            category_id: number(getValue("admin_job_category")),
            price: number(getValue("admin_job_price")),
            available: checked("admin_job_available"),
            skills_required: checked("admin_job_skills"),

            // Preserve saved coordinates when editing.
            latitude: editingJob
                ? (editingJob.j_location_latitude ?? "")
                : "",

            longitude: editingJob
                ? (editingJob.j_location_longitude ?? "")
                : ""
        };

        const url = jobId
            ? `${API}/jobs/${encodeURIComponent(jobId)}`
            : `${API}/jobs`;

        const success = await performAction(
            url,
            jobId ? "PATCH" : "POST",
            data,
            "Job saved successfully."
        );

        if (success) {
            editingJob = null;
            jobEditor.hidden = true;
        }
    });

    /* ======================================================
       APPLICATIONS — EDITOR
       ====================================================== */

    function openApplicationEditor(application = null) {
        hideMessage();
        applicationForm.reset();

        setValue(
            "admin_application_id",
            application?.j_a_id ?? ""
        );

        if (application) {
            setValue("admin_application_user", application.u_id);
            setValue("admin_application_job", application.j_id);
            setValue(
                "admin_application_status",
                application.j_a_status
            );
        } else {
            const statusSelect = $("admin_application_status");

            if (statusSelect.querySelector('option[value="1"]')) {
                statusSelect.value = "1";
            }
        }

        $("admin-application-editor-title").textContent =
            application
                ? `Edit Application #${application.j_a_id}`
                : "Create Application";

        applicationEditor.hidden = false;

        applicationEditor.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    }

    $("admin-new-application-button").addEventListener(
        "click",
        () => openApplicationEditor()
    );

    $("admin-application-cancel").addEventListener("click", () => {
        applicationEditor.hidden = true;
    });

    /* ======================================================
       APPLICATIONS — DELETE
       ====================================================== */

    async function deleteApplication(application) {
        if (!window.confirm(
            `Delete application #${application.j_a_id}?`
        )) {
            return;
        }

        await performAction(
            `${API}/applications/${encodeURIComponent(application.j_a_id)}`,
            "DELETE",
            null,
            "Application deleted successfully."
        );
    }

    /* ======================================================
       APPLICATIONS — RENDER
       ====================================================== */

    function renderApplications() {
        const body = $("admin-applications-body");
        body.replaceChildren();

        const applications = adminData.applications || [];

        if (!applications.length) {
            emptyRow(body, 6, "No applications found.");
            return;
        }

        applications.forEach(application => {
            const row = create("tr");

            row.append(
                cell(application.j_a_id),
                cell(
                    `${application.applicant_name} — ` +
                    `${application.applicant_email}`
                ),
                cell(application.j_title),
                cell(application.status_name),
                cell(application.j_a_applied_at)
            );

            row.appendChild(actionCell([
                actionButton("Edit", "btn-primary", () => {
                    openApplicationEditor(application);
                }),

                actionButton("Delete", "btn-danger", () => {
                    deleteApplication(application);
                })
            ]));

            body.appendChild(row);
        });
    }

    /* ======================================================
       APPLICATIONS — SAVE
       ====================================================== */

    applicationForm.addEventListener("submit", async event => {
        event.preventDefault();
        hideMessage();

        if (!applicationForm.checkValidity()) {
            applicationForm.reportValidity();
            return;
        }

        const id = getValue("admin_application_id");

        const data = {
            user_id: number(getValue("admin_application_user")),
            job_id: number(getValue("admin_application_job")),
            status_id: number(getValue("admin_application_status"))
        };

        const url = id
            ? `${API}/applications/${encodeURIComponent(id)}`
            : `${API}/applications`;

        const success = await performAction(
            url,
            id ? "PATCH" : "POST",
            data,
            "Application saved successfully."
        );

        if (success) applicationEditor.hidden = true;
    });

    /* ======================================================
       REFERENCE DATA — RENDER
       ====================================================== */

    function renderReferenceTable(config) {
        const body = $(config.bodyId);
        body.replaceChildren();

        const items = adminData[config.collection] || [];

        if (!items.length) {
            emptyRow(body, 3, "No records found.");
            return;
        }

        items.forEach(item => {
            const id = item[config.idKey];
            const name = item[config.nameKey];

            const row = create("tr");

            row.append(
                cell(id),
                cell(name)
            );

            row.appendChild(actionCell([
                actionButton("Edit", "btn-primary", () => {
                    renameReference(config, item);
                }),

                actionButton("Delete", "btn-danger", () => {
                    deleteReference(config, item);
                })
            ]));

            body.appendChild(row);
        });
    }

    const categoryConfig = {
        collection: "categories",
        endpoint: "categories",
        bodyId: "admin-categories-body",
        inputId: "new-category-name",
        idKey: "cat_id",
        nameKey: "cat_name",
        label: "category"
    };

    const locationConfig = {
        collection: "locations",
        endpoint: "locations",
        bodyId: "admin-locations-body",
        inputId: "new-location-name",
        idKey: "l_id",
        nameKey: "l_name",
        label: "location"
    };

    function renderReferenceData() {
        renderReferenceTable(categoryConfig);
        renderReferenceTable(locationConfig);
    }

    /* ======================================================
       REFERENCE DATA — CREATE
       ====================================================== */

    async function addReference(config) {
        const input = $(config.inputId);
        const name = input.value.trim();

        if (!name) {
            showMessage(
                `Please enter a ${config.label} name.`,
                false
            );
            input.focus();
            return;
        }

        const success = await performAction(
            `${API}/${config.endpoint}`,
            "POST",
            { name },
            `${config.label} created successfully.`
        );

        if (success) input.value = "";
    }

    /* ======================================================
       REFERENCE DATA — EDIT
       ====================================================== */

    async function renameReference(config, item) {
        const oldName = item[config.nameKey];

        const newName = window.prompt(
            `Enter a new name for ${oldName}:`,
            oldName
        );

        if (newName === null) return;

        const name = newName.trim();

        if (!name) {
            showMessage("Name cannot be empty.", false);
            return;
        }

        if (name === oldName) return;

        await performAction(
            `${API}/${config.endpoint}/${encodeURIComponent(item[config.idKey])}`,
            "PATCH",
            { name },
            `${config.label} updated successfully.`
        );
    }

    /* ======================================================
       REFERENCE DATA — DELETE
       ====================================================== */

    async function deleteReference(config, item) {
        const confirmed = window.confirm(
            `Delete ${config.label} "${item[config.nameKey]}"?\n\n` +
            "Related records may be affected."
        );

        if (!confirmed) return;

        await performAction(
            `${API}/${config.endpoint}/${encodeURIComponent(item[config.idKey])}`,
            "DELETE",
            null,
            `${config.label} deleted successfully.`
        );
    }

    $("add-category-button").addEventListener("click", () => {
        addReference(categoryConfig);
    });

    $("add-location-button").addEventListener("click", () => {
        addReference(locationConfig);
    });

    /* ======================================================
       LOAD ALL ADMIN DATA
       ====================================================== */

    async function loadData() {
        if (loading) return;

        loading = true;

        try {
            const result = await adminRequest(`${API}/data`);

            // Expected API response: { success: true, data: {...} }
            if (!result.data || typeof result.data !== "object") {
                throw new Error("Invalid administration data.");
            }

            adminData = result.data;

            fillUserSelects();
            fillJobSelects();
            fillApplicationSelects();

            renderStatistics();
            renderUsers();
            renderJobs();
            renderApplications();
            renderReferenceData();

        } catch (error) {
            console.error("Admin data loading error:", error);
            showMessage(error.message, false);

            if (!adminData) {
                statisticsElement.textContent =
                    "Unable to load statistics.";
            }
        } finally {
            loading = false;
        }
    }

    /* ======================================================
       INITIALISE
       ====================================================== */

    activateSection("users-section");
    loadData();

});