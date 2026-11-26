document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const API_URL = "/computerproject/api/applications/me";
    const JOB_URL = "/computerproject/jobs/details/";

    const $ = id => document.getElementById(id);

    const elements = {
        loading: $("applications-loading"),
        error: $("applications-error"),
        empty: $("applications-empty"),
        emptyText: $("applications-empty-text"),
        container: $("applications-container"),
        search: $("applications-search"),
        filter: $("applications-status-filter"),
        sort: $("applications-sort"),
        count: $("applications-results-count"),
        total: $("applications-stat-total"),
        accepted: $("applications-stat-accepted"),
        rejected: $("applications-stat-rejected")
    };

    let allApplications = [];
    let loaded = false;

    /* ======================================================
       HELPERS
       ====================================================== */

    function asText(value, fallback = "") {
        return value === null || value === undefined || value === ""
            ? fallback
            : String(value);
    }

    function create(tag, className = "", value = null) {
        const element = document.createElement(tag);

        if (className) element.className = className;

        if (value !== null) {
            element.textContent = asText(value);
        }

        return element;
    }

    function statusId(application) {
        return Number(application.j_a_status);
    }

    function statusClass(application) {
        switch (statusId(application)) {
            case 2: return "is-accepted";
            case 3: return "is-rejected";
            case 4: return "is-completed";
            default: return "";
        }
    }

    function formatMoney(value) {
        if (value === null || value === undefined || value === "") {
            return "Not specified";
        }

        const amount = Number(value);

        if (!Number.isFinite(amount)) {
            return "Not specified";
        }

        return new Intl.NumberFormat("en-GB", {
            style: "currency",
            currency: "GBP"
        }).format(amount);
    }

    function dateValue(value) {
        const timestamp = Date.parse(
            asText(value).replace(" ", "T")
        );

        return Number.isFinite(timestamp) ? timestamp : 0;
    }

    function formatDate(value) {
        if (!value) return "Not specified";

        const raw = String(value);
        const date = new Date(raw.replace(" ", "T"));

        if (Number.isNaN(date.getTime())) return raw;

        return date.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "short",
            year: "numeric"
        });
    }

    function employerName(application) {
        return [
            application.employer_first_name,
            application.employer_last_name
        ]
            .map(value => asText(value))
            .filter(Boolean)
            .join(" ") || "Not specified";
    }

    /* ======================================================
       STATISTICS
       ====================================================== */

    function renderStatistics() {
        elements.total.textContent = allApplications.length;

        elements.accepted.textContent = allApplications.filter(
            item => statusId(item) === 2
        ).length;

        elements.rejected.textContent = allApplications.filter(
            item => statusId(item) === 3
        ).length;
    }

    /* ======================================================
       APPLICATION CARD
       ====================================================== */

    function createApplicationCard(application) {
        const card = create("article", "application-card");

        const id = encodeURIComponent(
            asText(application.j_id)
        );

        const url = JOB_URL + id;

        const top = create("div", "application-card-top");
        const heading = create("div", "application-card-heading");

        const category = create(
            "span",
            "application-card-category",
            asText(application.category_name, "General")
        );

        const title = create("h3", "application-card-title");
        const titleLink = create(
            "a",
            "",
            asText(application.j_title, "Untitled job")
        );

        titleLink.href = url;
        title.appendChild(titleLink);
        heading.append(category, title);

        const status = create(
            "span",
            `application-card-status ${statusClass(application)}`,
            asText(application.status_name, "Unknown")
        );

        top.append(heading, status);

        const description = create(
            "p",
            "application-card-description",
            asText(application.j_descr, "No description available.")
        );

        const meta = create("div", "application-card-meta");

        meta.append(
            create(
                "span",
                "",
                "⌖ " + asText(application.location_name, "Not specified")
            ),
            create(
                "span",
                "is-payment",
                formatMoney(application.j_price)
            )
        );

        const details = create(
            "div",
            "application-card-details"
        );

        const employerDetail = create(
            "div",
            "application-card-detail"
        );

        employerDetail.append(
            create("small", "", "Employer"),
            create("strong", "", employerName(application))
        );

        const dateDetail = create(
            "div",
            "application-card-detail"
        );

        dateDetail.append(
            create("small", "", "Application date"),
            create(
                "strong",
                "",
                formatDate(application.j_a_applied_at)
            )
        );

        details.append(employerDetail, dateDetail);

        const actions = create(
            "div",
            "application-card-actions"
        );

        const viewLink = create(
            "a",
            "application-card-view",
            "View Job →"
        );

        viewLink.href = url;
        actions.appendChild(viewLink);

        card.append(top, description, meta, details, actions);

        return card;
    }

    /* ======================================================
       SEARCH, FILTER AND SORT
       ====================================================== */

    function filteredApplications() {
        const query = elements.search.value
            .trim()
            .toLowerCase();

        const filter = elements.filter.value;
        const sort = elements.sort.value;

        const result = allApplications.filter(application => {
            const searchable = [
                application.j_title,
                application.j_descr,
                application.category_name,
                application.location_name,
                application.employer_first_name,
                application.employer_last_name
            ]
                .map(value => asText(value).toLowerCase())
                .join(" ");

            if (query && !searchable.includes(query)) {
                return false;
            }

            if (
                filter !== "all" &&
                statusId(application) !== Number(filter)
            ) {
                return false;
            }

            return true;
        });

        if (sort === "oldest") {
            result.sort(
                (a, b) =>
                    dateValue(a.j_a_applied_at) -
                    dateValue(b.j_a_applied_at)
            );
        } else if (sort === "title") {
            result.sort(
                (a, b) =>
                    asText(a.j_title).localeCompare(asText(b.j_title))
            );
        } else {
            result.sort(
                (a, b) =>
                    dateValue(b.j_a_applied_at) -
                    dateValue(a.j_a_applied_at)
            );
        }

        return result;
    }

    function renderApplications() {
        const applications = filteredApplications();

        elements.container.replaceChildren();

        elements.count.textContent =
            `${applications.length} ` +
            `${applications.length === 1 ? "application" : "applications"}`;

        if (applications.length === 0) {
            elements.empty.hidden = false;

            elements.emptyText.textContent =
                allApplications.length === 0
                    ? "You haven't applied for any jobs yet."
                    : "No applications match your current filters.";

            return;
        }

        elements.empty.hidden = true;

        const fragment = document.createDocumentFragment();

        applications.forEach(application => {
            fragment.appendChild(createApplicationCard(application));
        });

        elements.container.appendChild(fragment);
    }

    /* ======================================================
       EVENTS
       ====================================================== */

    elements.search.addEventListener("input", () => {
        if (loaded) renderApplications();
    });

    elements.filter.addEventListener("change", () => {
        if (loaded) renderApplications();
    });

    elements.sort.addEventListener("change", () => {
        if (loaded) renderApplications();
    });

    /* ======================================================
       LOAD APPLICATIONS
       ====================================================== */

    async function loadApplications() {
        elements.loading.hidden = false;
        elements.error.hidden = true;
        elements.empty.hidden = true;

        try {
            const response = await fetch(API_URL, {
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
                    "Unable to load applications."
                );
            }

            if (!Array.isArray(result.data)) {
                throw new Error(
                    "The server returned invalid application data."
                );
            }

            allApplications = result.data;
            loaded = true;

            renderStatistics();
            renderApplications();

        } catch (error) {
            console.error("Applications API error:", error);

            elements.error.textContent =
                error.message ||
                "Unable to load applications.";

            elements.error.hidden = false;
            elements.count.textContent = "Applications unavailable";

        } finally {
            elements.loading.hidden = true;
        }
    }

    loadApplications();
});