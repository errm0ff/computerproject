document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const BASE_URL = "/computerproject";

    const page = document.querySelector(".job-details-page");
    if (!page) return;

    const jobId = Number(page.dataset.jobId);

    const $ = id => document.getElementById(id);

    const elements = {
        loading: $("job-loading"),
        error: $("job-error"),
        container: $("job-container"),
        title: $("job-title"),
        heroEmployer: $("job-hero-employer"),
        heroCategory: $("job-hero-category"),
        description: $("job-description"),
        category: $("job-category"),
        location: $("job-location"),
        employer: $("job-employer"),
        price: $("job-price"),
        skills: $("job-skills"),
        date: $("job-date"),
        applyButton: $("apply-button"),
        applyButtonText: $("apply-button-text"),
        applicationMessage: $("application-message")
    };

    let applying = false;
    let applied = false;

    /* ======================================================
       HELPERS
       ====================================================== */

    function asText(value, fallback = "Not specified") {
        return value === null ||
            value === undefined ||
            value === ""
                ? fallback
                : String(value);
    }

    function isEnabled(value) {
        return value === true ||
            value === 1 ||
            value === "1";
    }

    function formatPrice(value) {
        const amount = Number(value);

        if (
            value === null ||
            value === undefined ||
            value === "" ||
            !Number.isFinite(amount)
        ) {
            return "Not specified";
        }

        return new Intl.NumberFormat("en-GB", {
            style: "currency",
            currency: "GBP"
        }).format(amount);
    }

    function formatDate(value) {
        if (!value) return "Not specified";

        const raw = String(value);
        const date = new Date(raw.replace(" ", "T"));

        if (Number.isNaN(date.getTime())) {
            return raw;
        }

        return date.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "long",
            year: "numeric"
        });
    }

    function showApplicationMessage(message, success = false) {
        if (!elements.applicationMessage) return;

        elements.applicationMessage.textContent = message;
        elements.applicationMessage.className = success
            ? "job-details-alert is-success"
            : "job-details-alert is-error";

        elements.applicationMessage.hidden = false;
    }

    function clearApplicationMessage() {
        if (!elements.applicationMessage) return;

        elements.applicationMessage.hidden = true;
        elements.applicationMessage.textContent = "";
    }

    function setApplyButton(label, disabled) {
        if (!elements.applyButton) return;

        elements.applyButton.disabled = disabled;

        if (elements.applyButtonText) {
            elements.applyButtonText.textContent = label;
        }
    }

    /* ======================================================
       LOAD JOB DETAILS
       ====================================================== */

    async function loadJob() {
        elements.loading.hidden = false;
        elements.error.hidden = true;
        elements.container.hidden = true;

        if (!Number.isSafeInteger(jobId) || jobId <= 0) {
            elements.loading.hidden = true;
            elements.error.textContent = "Invalid job ID.";
            elements.error.hidden = false;
            return;
        }

        try {
            const response = await fetch(
                `${BASE_URL}/api/jobs/${jobId}`,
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
                    result.message || "Unable to load job."
                );
            }

            const job = result.data;

            if (!job || typeof job !== "object") {
                throw new Error("Invalid job details.");
            }

            const employerName = [
                job.employer_first_name,
                job.employer_last_name
            ].filter(Boolean).join(" ");

            elements.title.textContent =
                asText(job.j_title, "Job Details");

            elements.heroEmployer.textContent =
                employerName || "Job opportunity";

            elements.heroCategory.textContent =
                asText(job.category_name);

            elements.heroCategory.hidden =
                !job.category_name;

            elements.description.textContent =
                asText(job.j_descr, "No description available.");

            elements.category.textContent =
                asText(job.category_name);

            elements.location.textContent =
                asText(job.location_name);

            elements.employer.textContent =
                employerName || "Not specified";

            elements.price.textContent =
                formatPrice(job.j_price);

            elements.skills.textContent =
                isEnabled(job.j_skills_required)
                    ? "Specific skills or previous experience are required for this role."
                    : "No specific skills are required.";

            elements.date.textContent =
                formatDate(job.j_post_date);

            elements.container.hidden = false;

        } catch (error) {
            console.error("Job details API error:", error);

            elements.error.textContent =
                error.message || "Unable to load job.";

            elements.error.hidden = false;

        } finally {
            elements.loading.hidden = true;
        }
    }

    /* ======================================================
       APPLY FOR JOB
       ====================================================== */

    if (elements.applyButton) {
        elements.applyButton.addEventListener("click", async () => {
            if (applying || applied) return;

            clearApplicationMessage();

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;

            if (!csrfToken) {
                showApplicationMessage(
                    "Security token is unavailable. Please refresh the page."
                );
                return;
            }

            applying = true;
            setApplyButton("Submitting...", true);

            try {
                const response = await fetch(
                    `${BASE_URL}/api/jobs/${jobId}/apply`,
                    {
                        method: "POST",
                        credentials: "same-origin",
                        headers: {
                            "Accept": "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-Token": csrfToken
                        },
                        body: JSON.stringify({})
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

                if (!response.ok || result.success === false) {
                    // Existing API uses HTTP 409 for duplicate applications.
                    if (
                        response.status === 409 &&
                        result.message ===
                            "You have already applied for this job."
                    ) {
                        applied = true;

                        setApplyButton("Already Applied", true);

                        showApplicationMessage(
                            result.message,
                            true
                        );

                        return;
                    }

                    throw new Error(
                        result.message ||
                        "Unable to submit application."
                    );
                }

                applied = true;

                setApplyButton("Application Submitted", true);

                showApplicationMessage(
                    result.message ||
                    "Your application has been submitted successfully.",
                    true
                );

            } catch (error) {
                console.error("Job application error:", error);

                showApplicationMessage(
                    error.message ||
                    "Unable to contact the server. Please try again."
                );

            } finally {
                applying = false;

                if (!applied) {
                    setApplyButton("Apply for This Job", false);
                }
            }
        });
    }

    loadJob();
});