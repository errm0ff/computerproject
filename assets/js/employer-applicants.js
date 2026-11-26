
document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const BASE_URL = "/computerproject";

    const page = document.querySelector(".applicants-page");
    if (!page) return;

    const jobId = Number(page.dataset.jobId);

    const $ = id => document.getElementById(id);

    const elements = {
        pageTitle: $("page-title"),
        jobStatus: $("job-status"),
        loading: $("applications-loading"),
        error: $("applications-error"),
        success: $("success-message"),
        empty: $("applications-empty"),
        emptyText: $("applicants-empty-text"),
        container: $("applications-container"),
        search: $("applicants-search-input"),
        filter: $("applicants-status-filter"),
        results: $("applicants-results-count"),
        total: $("stat-total"),
        accepted: $("stat-accepted"),
        rejected: $("stat-rejected")
    };

    let applications = [];
    let isLoaded = false;

    const statusIDs = {
        accepted: 2,
        rejected: 3,
        completed: 4
    };

    /* ======================================================
       HELPERS
       ====================================================== */

    function valueOrEmpty(value) {
        return value === null || value === undefined
            ? ""
            : String(value);
    }

    function isEnabled(value) {
        return value === true || value === 1 || value === "1";
    }

    function getStatusId(application) {
        return Number(application.j_a_status);
    }

    function create(tag, className = "", text = null) {
        const element = document.createElement(tag);

        if (className) element.className = className;

        if (text !== null) {
            element.textContent = String(text);
        }

        return element;
    }

    function formatDate(value) {
        if (!value) return "Not available";

        const original = String(value);
        const date = new Date(original.replace(" ", "T"));

        if (Number.isNaN(date.getTime())) {
            return original;
        }

        return date.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "short",
            year: "numeric"
        });
    }

    function initials(application) {
        const first = valueOrEmpty(application.u_fname)
            .trim()
            .charAt(0);

        const last = valueOrEmpty(application.u_lname)
            .trim()
            .charAt(0);

        return (first + last).toUpperCase() || "U";
    }

    function clearMessages() {
        elements.error.hidden = true;
        elements.error.textContent = "";

        elements.success.hidden = true;
        elements.success.textContent = "";
    }

    function showMessage(message, successful = false) {
        const target = successful
            ? elements.success
            : elements.error;

        const other = successful
            ? elements.error
            : elements.success;

        other.hidden = true;
        other.textContent = "";

        target.textContent = message;
        target.hidden = false;
    }

    function csrfToken() {
        return document.querySelector(
            'meta[name="csrf-token"]'
        )?.content ?? "";
    }

    /* ======================================================
       API — UPDATE APPLICATION STATUS
       ====================================================== */

    async function updateApplicationStatus(applicationId, status) {
        const token = csrfToken();

        if (!token) {
            throw new Error(
                "Security token is unavailable. Please refresh the page."
            );
        }

        const response = await fetch(
            `${BASE_URL}/api/employer/applications/` +
            `${encodeURIComponent(applicationId)}/status`,
            {
                method: "PATCH",
                credentials: "same-origin",

                headers: {
                    "Accept": "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-Token": token
                },

                body: JSON.stringify({ status })
            }
        );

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
                result.message || "Unable to update application."
            );
        }

        return result;
    }

    /* ======================================================
       STATISTICS
       ====================================================== */

    function renderStatistics() {
        elements.total.textContent = applications.length;

        elements.accepted.textContent = applications.filter(
            application =>
                getStatusId(application) === statusIDs.accepted
        ).length;

        elements.rejected.textContent = applications.filter(
            application =>
                getStatusId(application) === statusIDs.rejected
        ).length;
    }

    /* ======================================================
       STATUS BADGE
       ====================================================== */

    function statusClass(application) {
        switch (getStatusId(application)) {
            case statusIDs.accepted:
                return "is-accepted";

            case statusIDs.rejected:
                return "is-rejected";

            case statusIDs.completed:
                return "is-completed";

            default:
                return "";
        }
    }

    /* ======================================================
       APPLICANT DETAIL
       ====================================================== */

    function createDetail(label, content) {
        const detail = create("div", "applicant-detail");

        const labelElement = create(
            "span",
            "applicant-detail-label",
            label
        );

        const valueElement = create(
            "div",
            "applicant-detail-value"
        );

        if (content instanceof Node) {
            valueElement.appendChild(content);
        } else {
            valueElement.textContent =
                valueOrEmpty(content) || "Not available";
        }

        detail.append(labelElement, valueElement);

        return detail;
    }

    /* ======================================================
       APPLICANT CARD
       ====================================================== */

    function createApplicantCard(application) {
        const card = create("article", "applicant-card");

        const header = create("div", "applicant-card-header");

        const avatar = create(
            "div",
            "applicant-avatar",
            initials(application)
        );

        avatar.setAttribute("aria-hidden", "true");

        const identity = create("div", "applicant-identity");

        const fullName = [
            valueOrEmpty(application.u_fname),
            valueOrEmpty(application.u_lname)
        ].filter(Boolean).join(" ");

        identity.append(
            create("h3", "", fullName || "Applicant"),
            create(
                "span",
                "applicant-subtitle",
                `Application #${application.j_a_id}`
            )
        );

        const status = create(
            "span",
            `applicant-status ${statusClass(application)}`,
            valueOrEmpty(application.status_name) ||
                "Unknown status"
        );

        header.append(avatar, identity, status);

        /* Contact and application details */

        const details = create("div", "applicant-details");

        const emailValue = valueOrEmpty(application.u_email);

        let emailContent = "Not available";

        if (emailValue && !/[\r\n]/.test(emailValue)) {
            const emailLink = create("a", "", emailValue);
            emailLink.href = `mailto:${encodeURIComponent(emailValue)}`;
            emailContent = emailLink;
        }

        const phoneValue = valueOrEmpty(application.u_phone);
        let phoneContent = "Not available";

        if (phoneValue) {
            const phoneLink = create("a", "", phoneValue);
            phoneLink.href = `tel:${phoneValue.replace(/[^\d+]/g, "")}`;
            phoneContent = phoneLink;
        }

        const rating = application.u_rating === null ||
            application.u_rating === undefined ||
            application.u_rating === ""
                ? "Not rated"
                : valueOrEmpty(application.u_rating);

        details.append(
            createDetail("Email address", emailContent),
            createDetail("Telephone", phoneContent),
            createDetail("Rating", rating),
            createDetail(
                "Application date",
                formatDate(application.j_a_applied_at)
            )
        );

        /* Actions */

        const actions = create("div", "applicant-actions");

        const acceptButton = create(
            "button",
            "applicant-action-button is-accept",
            "✓ Accept"
        );

        acceptButton.type = "button";

        const rejectButton = create(
            "button",
            "applicant-action-button is-reject",
            "✕ Reject"
        );

        rejectButton.type = "button";

        let updating = false;

        function syncButtons() {
            const currentStatus = getStatusId(application);

            const completed =
                currentStatus === statusIDs.completed;

            acceptButton.disabled =
                updating ||
                completed ||
                currentStatus === statusIDs.accepted;

            rejectButton.disabled =
                updating ||
                completed ||
                currentStatus === statusIDs.rejected;

            acceptButton.classList.toggle(
                "is-working",
                updating
            );

            rejectButton.classList.toggle(
                "is-working",
                updating
            );
        }

        async function changeStatus(newStatus) {
            if (updating) return;

            if (getStatusId(application) === statusIDs.completed) {
                return;
            }

            clearMessages();

            updating = true;
            syncButtons();

            try {
                const result = await updateApplicationStatus(
                    application.j_a_id,
                    newStatus
                );

                const newStatusId = Number(
                    result.data?.status_id
                );

                if (!Number.isInteger(newStatusId)) {
                    throw new Error(
                        "The server did not confirm the updated status."
                    );
                }

                application.j_a_status = newStatusId;
                application.status_name =
                    result.data.status_name ??
                    application.status_name;

                status.textContent = application.status_name;

                status.className =
                    `applicant-status ${statusClass(application)}`;

                renderStatistics();

                showMessage(
                    newStatus === statusIDs.accepted
                        ? "Applicant accepted successfully."
                        : "Applicant rejected successfully.",
                    true
                );

                /* Reapply filter if the applicant's status changed. */
                if (elements.filter.value !== "all") {
                    renderApplications();
                }

            } catch (error) {
                console.error(
                    "Update application status error:",
                    error
                );

                showMessage(
                    error.message ||
                    "Unable to update application.",
                    false
                );

            } finally {
                updating = false;
                syncButtons();
            }
        }

        acceptButton.addEventListener("click", () => {
            changeStatus(statusIDs.accepted);
        });

        rejectButton.addEventListener("click", () => {
            changeStatus(statusIDs.rejected);
        });

        actions.append(acceptButton, rejectButton);

        syncButtons();

        card.append(header, details, actions);

        return card;
    }

    /* ======================================================
       SEARCH AND FILTER
       ====================================================== */

    function getFilteredApplications() {
        const search = elements.search.value
            .trim()
            .toLowerCase();

        const filter = elements.filter.value;

        return applications.filter(application => {
            const searchable = [
                application.u_fname,
                application.u_lname,
                application.u_email
            ]
                .map(value => valueOrEmpty(value).toLowerCase())
                .join(" ");

            if (search && !searchable.includes(search)) {
                return false;
            }

            if (
                filter !== "all" &&
                getStatusId(application) !== Number(filter)
            ) {
                return false;
            }

            return true;
        });
    }

    function renderApplications() {
        const filtered = getFilteredApplications();

        elements.container.replaceChildren();

        elements.results.textContent =
            `${filtered.length} ` +
            `${filtered.length === 1 ? "application" : "applications"}`;

        if (filtered.length === 0) {
            elements.empty.hidden = false;

            elements.emptyText.textContent =
                applications.length === 0
                    ? "No applications have been submitted for this job yet."
                    : "No applicants match the current search or filter.";

            return;
        }

        elements.empty.hidden = true;

        const fragment = document.createDocumentFragment();

        filtered.forEach(application => {
            fragment.appendChild(
                createApplicantCard(application)
            );
        });

        elements.container.appendChild(fragment);
    }

    elements.search.addEventListener("input", () => {
        if (isLoaded) renderApplications();
    });

    elements.filter.addEventListener("change", () => {
        if (isLoaded) renderApplications();
    });

    /* ======================================================
       LOAD APPLICATIONS
       ====================================================== */

    async function loadApplications() {
        elements.loading.hidden = false;
        elements.empty.hidden = true;
        clearMessages();

        if (!Number.isSafeInteger(jobId) || jobId <= 0) {
            showMessage("Invalid job ID.");
            elements.loading.hidden = true;
            return;
        }

        try {
            const response = await fetch(
                `${BASE_URL}/api/employer/jobs/${jobId}/applications`,
                {
                    method: "GET",
                    credentials: "same-origin",
                    headers: {
                        "Accept": "application/json"
                    }
                }
            );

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
                    "Unable to load applicants."
                );
            }

            const job = result.data?.job;
            const list = result.data?.applications;

            if (!job || !Array.isArray(list)) {
                throw new Error(
                    "The server returned invalid applicant data."
                );
            }

            applications = list;

            elements.pageTitle.textContent =
                `Applicants — ${job.j_title || "Job"}`;

            const open = isEnabled(job.j_available);

            elements.jobStatus.textContent = open
                ? "Open"
                : "Closed";

            elements.jobStatus.classList.toggle("is-open", open);
            elements.jobStatus.classList.toggle("is-closed", !open);

            isLoaded = true;

            renderStatistics();
            renderApplications();

        } catch (error) {
            console.error("Applicants API error:", error);

            showMessage(
                error.message ||
                "Unable to load applicants."
            );

            elements.results.textContent =
                "Applications unavailable";

        } finally {
            elements.loading.hidden = true;
        }
    }

    loadApplications();
});