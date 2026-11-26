document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const API_URL = "/computerproject/api/employer/jobs";
    const BASE_URL = "/computerproject";

    const $ = id => document.getElementById(id);

    const elements = {
        loading: $("jobs-loading"),
        error: $("jobs-error"),
        empty: $("jobs-empty"),
        emptyDescription: $("employer-empty-description"),
        container: $("jobs-container"),
        search: $("employer-search"),
        status: $("employer-status-filter"),
        sort: $("employer-sort"),
        resultsCount: $("employer-results-count"),
        totalJobs: $("employer-total-jobs"),
        openJobs: $("employer-open-jobs"),
        totalApplications: $("employer-total-applications")
    };

    let allJobs = [];

    const asText = (value, fallback = "") =>
        value === null || value === undefined
            ? fallback
            : String(value);

    const isOpen = value =>
        value === true || value === 1 || value === "1";

    const applicationCount = job => {
        const count = Number(job.applications_count);
        return Number.isFinite(count) ? count : 0;
    };

    const formatMoney = value => {
        if (value === null || value === undefined || value === "") {
            return "Payment not specified";
        }

        const amount = Number(value);

        if (!Number.isFinite(amount)) {
            return "Payment not specified";
        }

        return new Intl.NumberFormat("en-GB", {
            style: "currency",
            currency: "GBP"
        }).format(amount);
    };

    function formatDate(value) {
        if (!value) return "Not specified";

        const original = String(value);
        const date = new Date(original.replace(" ", "T"));

        if (Number.isNaN(date.getTime())) return original;

        return date.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "short",
            year: "numeric"
        });
    }

    function dateValue(job) {
        const time = Date.parse(
            asText(job.j_post_date).replace(" ", "T")
        );

        return Number.isFinite(time) ? time : 0;
    }

    function create(tag, className = "", value = null) {
        const element = document.createElement(tag);

        if (className) element.className = className;

        if (value !== null) element.textContent = asText(value);

        return element;
    }

    function createAction(label, href, primary = false) {
        const link = create(
            "a",
            primary
                ? "employer-job-action is-primary"
                : "employer-job-action",
            label
        );

        link.href = href;
        return link;
    }

    /* ======================================================
       STATISTICS
       ====================================================== */

    function renderStatistics() {
        elements.totalJobs.textContent = allJobs.length;

        elements.openJobs.textContent = allJobs.filter(
            job => isOpen(job.j_available)
        ).length;

        elements.totalApplications.textContent = allJobs.reduce(
            (sum, job) => sum + applicationCount(job),
            0
        );
    }

    /* ======================================================
       CREATE JOB CARD
       ====================================================== */

    function createJobCard(job) {
        const card = create("article", "employer-job-card");
        const top = create("div", "employer-job-top");
        const heading = create("div", "employer-job-heading");

        const id = encodeURIComponent(asText(job.j_id));
        const detailsUrl = `${BASE_URL}/jobs/details/${id}`;

        const category = create(
            "span",
            "employer-job-category",
            asText(job.category_name, "General")
        );

        const title = create("h3", "employer-job-title");
        const titleLink = create(
            "a",
            "",
            asText(job.j_title, "Untitled job")
        );

        titleLink.href = detailsUrl;
        title.appendChild(titleLink);
        heading.append(category, title);

        const open = isOpen(job.j_available);
        const status = create(
            "span",
            open
                ? "employer-job-status is-open"
                : "employer-job-status is-closed",
            open ? "Open" : "Closed"
        );

        top.append(heading, status);

        const description = create(
            "p",
            "employer-job-description",
            asText(job.j_descr, "No description available.")
        );

        const meta = create("div", "employer-job-meta");

        meta.append(
            create(
                "span",
                "employer-job-meta-item",
                "⌖ " + asText(job.location_name, "Not specified")
            ),
            create(
                "span",
                "employer-job-meta-item is-payment",
                formatMoney(job.j_price)
            )
        );

        const details = create("div", "employer-job-details");
        const count = applicationCount(job);

        const applications = create(
            "div",
            "employer-job-applications"
        );

        applications.append(
            create("strong", "", count),
            document.createTextNode(
                count === 1 ? "application" : "applications"
            )
        );

        const date = create(
            "span",
            "employer-job-date",
            "Posted " + formatDate(job.j_post_date)
        );

        details.append(applications, date);

        const actions = create("div", "employer-job-actions");

        actions.append(
            createAction("View Job", detailsUrl),
            createAction(
                "Edit",
                `${BASE_URL}/employer/edit/${id}`
            ),
            createAction(
                `Applicants (${count}) →`,
                `${BASE_URL}/employer/applicants/${id}`,
                true
            )
        );

        card.append(top, description, meta, details, actions);

        return card;
    }

    /* ======================================================
       SEARCH, FILTER AND SORT
       ====================================================== */

    function getFilteredJobs() {
        const keyword = elements.search.value.trim().toLowerCase();
        const status = elements.status.value;
        const sort = elements.sort.value;

        const jobs = allJobs.filter(job => {
            const searchable = [
                job.j_title,
                job.j_descr,
                job.category_name,
                job.location_name
            ].map(value => asText(value).toLowerCase()).join(" ");

            if (keyword && !searchable.includes(keyword)) {
                return false;
            }

            const open = isOpen(job.j_available);

            if (status === "open" && !open) return false;
            if (status === "closed" && open) return false;

            return true;
        });

        switch (sort) {
            case "oldest":
                jobs.sort(
                    (a, b) => dateValue(a) - dateValue(b)
                );
                break;

            case "title":
                jobs.sort((a, b) =>
                    asText(a.j_title).localeCompare(
                        asText(b.j_title)
                    )
                );
                break;

            case "applications":
                jobs.sort(
                    (a, b) =>
                        applicationCount(b) - applicationCount(a)
                );
                break;

            default:
                jobs.sort(
                    (a, b) => dateValue(b) - dateValue(a)
                );
        }

        return jobs;
    }

    function renderJobs() {
        const jobs = getFilteredJobs();

        elements.container.replaceChildren();

        elements.resultsCount.textContent =
            `${jobs.length} ${jobs.length === 1 ? "job" : "jobs"} found`;

        if (jobs.length === 0) {
            elements.empty.hidden = false;

            elements.emptyDescription.textContent = allJobs.length === 0
                ? "You haven't created any vacancies yet."
                : "No jobs match your current search or filters.";

            return;
        }

        elements.empty.hidden = true;

        const fragment = document.createDocumentFragment();

        jobs.forEach(job => {
            fragment.appendChild(createJobCard(job));
        });

        elements.container.appendChild(fragment);
    }

    /* ======================================================
       EVENTS
       ====================================================== */

    elements.search.addEventListener("input", renderJobs);
    elements.status.addEventListener("change", renderJobs);
    elements.sort.addEventListener("change", renderJobs);

    /* ======================================================
       API LOADING
       ====================================================== */

    async function loadJobs() {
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

            const result = await response.json();

            if (!response.ok || result.success !== true) {
                throw new Error(
                    result.message || "Unable to load jobs."
                );
            }

            if (!Array.isArray(result.data)) {
                throw new Error("Invalid jobs API response.");
            }

            allJobs = result.data;

            renderStatistics();
            renderJobs();

        } catch (error) {
            console.error("Employer jobs API error:", error);

            elements.error.textContent =
                error.message || "Unable to load your jobs.";

            elements.error.hidden = false;
            elements.resultsCount.textContent = "Jobs unavailable";

        } finally {
            elements.loading.hidden = true;
        }
    }

    loadJobs();
});