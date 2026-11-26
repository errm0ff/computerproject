document.addEventListener("DOMContentLoaded", () => {

    const API_URL = "/computerproject/api/jobs";
    const DETAILS_URL = "/computerproject/jobs/details/";
    const JOBS_PER_PAGE = 8;

    const elements = {
        container: document.getElementById("jobs-container"),
        loading: document.getElementById("jobs-loading"),
        error: document.getElementById("jobs-error"),
        empty: document.getElementById("jobs-empty"),
        pagination: document.getElementById("jobs-pagination"),

        searchForm: document.getElementById("jobs-search-form"),
        keywords: document.getElementById("job-keywords"),
        location: document.getElementById("job-location"),

        category: document.getElementById("filter-category"),
        filterLocation: document.getElementById("filter-location"),
        minSalary: document.getElementById("filter-min-salary"),
        skills: document.getElementById("filter-skills"),

        sort: document.getElementById("sort-jobs"),

        count: document.getElementById("jobs-count"),
        resultsCount: document.getElementById("results-count"),

        clearFilters: document.getElementById("clear-filters"),
        resetSearch: document.getElementById("reset-search")
    };

    let allJobs = [];
    let filteredJobs = [];
    let currentPage = 1;

    const formatter = new Intl.NumberFormat("en-GB", {
        style: "currency",
        currency: "GBP",
        maximumFractionDigits: 2
    });

    function asText(value, fallback = "") {
        if (value === null || value === undefined) {
            return fallback;
        }

        return String(value);
    }

    function normalise(value) {
        return asText(value).trim().toLowerCase();
    }

    function getPrice(job) {
        const value = Number(job.j_price);
        return Number.isFinite(value) ? value : null;
    }

    function hasRequiredSkills(job) {
        return (
            job.j_skills_required === true ||
            job.j_skills_required === 1 ||
            job.j_skills_required === "1"
        );
    }

    function createElement(tag, className, text) {
        const element = document.createElement(tag);

        if (className) {
            element.className = className;
        }

        if (text !== undefined) {
            element.textContent = asText(text);
        }

        return element;
    }

    function makeMeta(text, extraClass = "") {
        return createElement(
            "span",
            `job-meta-item ${extraClass}`.trim(),
            text
        );
    }

    /* --------------------------------------------------------
       BUILD A JOB CARD
       -------------------------------------------------------- */

    function createJobCard(job) {

        const card = createElement("article", "job-card");

        const top = createElement("div", "job-card-top");
        const header = createElement("div", "job-card-header");

        const jobTitle = asText(job.j_title, "Untitled job");
        const category = asText(job.category_name, "General");
        const location = asText(job.location_name, "Not specified");

        const initials = jobTitle.trim().charAt(0).toUpperCase() || "J";

        const icon = createElement(
            "div",
            "job-company-icon",
            initials
        );

        const heading = createElement("div", "job-card-heading");

        const title = createElement("h3", "job-card-title");
        const titleLink = createElement("a", "", jobTitle);

        const detailsUrl =
            DETAILS_URL + encodeURIComponent(asText(job.j_id));

        titleLink.href = detailsUrl;
        title.appendChild(titleLink);

        const categoryLabel = createElement(
            "div",
            "job-category-name",
            category
        );

        heading.append(title, categoryLabel);
        header.append(icon, heading);
        top.appendChild(header);

        /* Description */

        const description = createElement(
            "p",
            "job-card-description",
            asText(job.j_descr, "No description available.")
        );

        /* Metadata */

        const meta = createElement("div", "job-meta");

        meta.appendChild(makeMeta("⌖ " + location));
        meta.appendChild(makeMeta("▦ " + category));

        const price = getPrice(job);

        if (price !== null) {
            meta.appendChild(
                makeMeta(formatter.format(price), "salary")
            );
        }

        /* Card footer */

        const bottom = createElement("div", "job-card-bottom");

        const skills = createElement("div", "job-skills");

        const skillsLabel = createElement(
            "strong",
            "",
            "Skills required: "
        );

        skills.appendChild(skillsLabel);
        skills.appendChild(
            document.createTextNode(
                hasRequiredSkills(job) ? "Yes" : "No"
            )
        );

        const detailsLink = createElement(
            "a",
            "job-details-button",
            "View job →"
        );

        detailsLink.href = detailsUrl;

        bottom.append(skills, detailsLink);

        card.append(top, description, meta, bottom);

        return card;
    }

    /* --------------------------------------------------------
       GENERATE FILTER OPTIONS
       -------------------------------------------------------- */

    function populateSelect(select, values) {

        const uniqueValues = [
            ...new Set(
                values
                    .map(value => asText(value).trim())
                    .filter(Boolean)
            )
        ].sort((a, b) => a.localeCompare(b));

        uniqueValues.forEach(value => {
            const option = document.createElement("option");

            option.value = value;
            option.textContent = value;

            select.appendChild(option);
        });
    }

    function populateFilters() {

        populateSelect(
            elements.category,
            allJobs.map(job => job.category_name)
        );

        populateSelect(
            elements.filterLocation,
            allJobs.map(job => job.location_name)
        );
    }

    /* --------------------------------------------------------
       APPLY FILTERS
       -------------------------------------------------------- */

    function applyFilters() {

        const keyword = normalise(elements.keywords.value);
        const searchedLocation = normalise(elements.location.value);

        const selectedCategory = normalise(elements.category.value);
        const selectedLocation = normalise(elements.filterLocation.value);

        const minSalaryInput = elements.minSalary.value.trim();
        const minSalary = minSalaryInput === ""
            ? null
            : Number(minSalaryInput);

        const skillsOnly = elements.skills.checked;

        filteredJobs = allJobs.filter(job => {

            const title = normalise(job.j_title);
            const description = normalise(job.j_descr);
            const category = normalise(job.category_name);
            const location = normalise(job.location_name);

            if (
                keyword &&
                !title.includes(keyword) &&
                !description.includes(keyword) &&
                !category.includes(keyword)
            ) {
                return false;
            }

            if (
                searchedLocation &&
                !location.includes(searchedLocation)
            ) {
                return false;
            }

            if (selectedCategory && category !== selectedCategory) {
                return false;
            }

            if (selectedLocation && location !== selectedLocation) {
                return false;
            }

            if (minSalary !== null && Number.isFinite(minSalary)) {
                const price = getPrice(job);

                if (price === null || price < minSalary) {
                    return false;
                }
            }

            if (skillsOnly && !hasRequiredSkills(job)) {
                return false;
            }

            return true;
        });

        sortJobs();

        currentPage = 1;
        renderJobs();
    }

    /* --------------------------------------------------------
       SORTING
       -------------------------------------------------------- */

    function sortJobs() {

        const sortBy = elements.sort.value;

        switch (sortBy) {

            case "salary-desc":
                filteredJobs.sort(
                    (a, b) =>
                        (getPrice(b) ?? -Infinity) -
                        (getPrice(a) ?? -Infinity)
                );
                break;

            case "salary-asc":
                filteredJobs.sort((a, b) => {
                    const priceA = getPrice(a);
                    const priceB = getPrice(b);

                    if (priceA === null) return 1;
                    if (priceB === null) return -1;

                    return priceA - priceB;
                });
                break;

            case "title-asc":
                filteredJobs.sort((a, b) =>
                    asText(a.j_title).localeCompare(
                        asText(b.j_title)
                    )
                );
                break;

            default:
                break;
        }
    }

    /* --------------------------------------------------------
       RENDER JOBS
       -------------------------------------------------------- */

    function renderJobs() {

        elements.container.replaceChildren();

        const count = filteredJobs.length;

        elements.count.textContent =
            `${count} ${count === 1 ? "job" : "jobs"} found`;

        elements.resultsCount.textContent =
            `${count} available ${count === 1 ? "job" : "jobs"}`;

        elements.empty.classList.toggle("d-none", count !== 0);

        if (count === 0) {
            elements.pagination.classList.add("d-none");
            return;
        }

        const start = (currentPage - 1) * JOBS_PER_PAGE;
        const end = start + JOBS_PER_PAGE;

        const pageJobs = filteredJobs.slice(start, end);

        const fragment = document.createDocumentFragment();

        pageJobs.forEach(job => {
            fragment.appendChild(createJobCard(job));
        });

        elements.container.appendChild(fragment);

        renderPagination();
    }

    /* --------------------------------------------------------
       PAGINATION
       -------------------------------------------------------- */

    function createPageButton(label, page, disabled = false, active = false) {

        const button = createElement(
            "button",
            "pagination-button",
            label
        );

        button.type = "button";
        button.disabled = disabled;

        if (active) {
            button.classList.add("active");
            button.setAttribute("aria-current", "page");
        }

        button.addEventListener("click", () => {
            currentPage = page;
            renderJobs();

            document.querySelector(".jobs-section")
                ?.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
        });

        return button;
    }

    function renderPagination() {

        const totalPages = Math.ceil(
            filteredJobs.length / JOBS_PER_PAGE
        );

        elements.pagination.replaceChildren();

        if (totalPages <= 1) {
            elements.pagination.classList.add("d-none");
            return;
        }

        elements.pagination.classList.remove("d-none");

        elements.pagination.appendChild(
            createPageButton(
                "Previous",
                currentPage - 1,
                currentPage === 1
            )
        );

        for (let page = 1; page <= totalPages; page++) {

            if (
                totalPages > 9 &&
                page !== 1 &&
                page !== totalPages &&
                Math.abs(page - currentPage) > 2
            ) {
                continue;
            }

            elements.pagination.appendChild(
                createPageButton(
                    String(page),
                    page,
                    false,
                    page === currentPage
                )
            );
        }

        elements.pagination.appendChild(
            createPageButton(
                "Next",
                currentPage + 1,
                currentPage === totalPages
            )
        );
    }

    /* --------------------------------------------------------
       CLEAR SEARCH
       -------------------------------------------------------- */

    function clearAllFilters() {

        elements.keywords.value = "";
        elements.location.value = "";

        elements.category.value = "";
        elements.filterLocation.value = "";

        elements.minSalary.value = "";
        elements.skills.checked = false;

        elements.sort.value = "default";

        applyFilters();
    }

    /* --------------------------------------------------------
       EVENTS
       -------------------------------------------------------- */

    elements.searchForm.addEventListener("submit", event => {
        event.preventDefault();
        applyFilters();
    });

    [
        elements.category,
        elements.filterLocation,
        elements.skills,
        elements.sort
    ].forEach(element => {
        element.addEventListener("change", applyFilters);
    });

    elements.minSalary.addEventListener("input", applyFilters);

    elements.clearFilters.addEventListener(
        "click",
        clearAllFilters
    );

    elements.resetSearch.addEventListener(
        "click",
        clearAllFilters
    );

    document.querySelectorAll(".popular-search").forEach(button => {

        button.addEventListener("click", () => {
            elements.keywords.value = button.dataset.keyword || "";
            applyFilters();
        });
    });

    /* --------------------------------------------------------
       API
       -------------------------------------------------------- */

    async function loadJobs() {

        try {

            elements.error.classList.add("d-none");
            elements.empty.classList.add("d-none");

            const response = await fetch(API_URL, {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || "Unable to load jobs."
                );
            }

            if (!Array.isArray(result.data)) {
                throw new Error("Invalid jobs API response.");
            }

            allJobs = result.data;

            populateFilters();
            applyFilters();

        } catch (error) {

            console.error("Jobs API error:", error);

            elements.error.textContent =
                error.message || "Something went wrong.";

            elements.error.classList.remove("d-none");

            elements.count.textContent = "Jobs unavailable";
            elements.resultsCount.textContent = "Unable to load jobs";

        } finally {

            elements.loading.classList.add("d-none");

        }
    }

    loadJobs();

});
document.addEventListener("DOMContentLoaded", () => {

    /* ======================================================
       MOBILE NAVIGATION
       ====================================================== */

    const menuToggle = document.getElementById(
        "site-menu-toggle"
    );

    const navigation = document.getElementById(
        "site-navigation"
    );

    if (menuToggle && navigation) {

        function closeMenu() {
            navigation.classList.remove("is-open");
            menuToggle.classList.remove("is-active");

            menuToggle.setAttribute(
                "aria-expanded",
                "false"
            );

            menuToggle.setAttribute(
                "aria-label",
                "Open navigation menu"
            );
        }

        menuToggle.addEventListener("click", () => {

            const isOpen = navigation.classList.toggle(
                "is-open"
            );

            menuToggle.classList.toggle(
                "is-active",
                isOpen
            );

            menuToggle.setAttribute(
                "aria-expanded",
                String(isOpen)
            );

            menuToggle.setAttribute(
                "aria-label",
                isOpen
                    ? "Close navigation menu"
                    : "Open navigation menu"
            );
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                closeMenu();
            }
        });

        document.addEventListener("click", (event) => {
            if (
                !navigation.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {
                closeMenu();
            }
        });

        navigation.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", closeMenu);
        });

        window.addEventListener("resize", () => {
            if (window.innerWidth > 950) {
                closeMenu();
            }
        });
    }

    /* ======================================================
       LOGOUT
       ====================================================== */

    const logoutButton = document.getElementById(
        "logout-button"
    );

    // Guest users do not have a logout button.
    if (!logoutButton) {
        return;
    }

    logoutButton.addEventListener("click", async () => {

        const csrfElement = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (!csrfElement) {
            console.error("CSRF token not found.");
            alert("Unable to log out. Please try again.");
            return;
        }

        const csrfToken = csrfElement.content;

        const originalText = logoutButton.textContent;

        logoutButton.disabled = true;
        logoutButton.textContent = "Logging out...";

        try {

            const response = await fetch(
                "/computerproject/api/auth/logout",
                {
                    method: "POST",

                    headers: {
                        "Accept": "application/json",
                        "Content-Type": "application/json",
                        "X-CSRF-Token": csrfToken
                    },

                    body: JSON.stringify({})
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || "Unable to log out."
                );
            }

            window.location.href =
                result.redirect || "/computerproject/jobs";

        } catch (error) {

            console.error("Logout error:", error);

            logoutButton.disabled = false;
            logoutButton.textContent = originalText;

            alert("Unable to log out. Please try again.");
        }
    });
});