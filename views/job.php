<?php

$title = 'Job Details - Job Portal';

$isLoggedIn = !empty($_SESSION['user_id']);
$userPrivilege = (int) ($_SESSION['user_privilege'] ?? 0);

require 'partials/header.php';

?>

<link
    rel="stylesheet"
    href="/computerproject/assets/css/job.css"
>

<main
    class="job-details-page"
    data-job-id="<?= (int) ($jobId ?? 0) ?>"
>

    <!-- HERO -->
    <section class="job-details-hero">

        <div class="job-details-wrapper">

            <a
                href="/computerproject/jobs"
                class="job-details-back"
            >
                <span aria-hidden="true">←</span>
                Back to Job Listings
            </a>

            <div class="job-details-hero-content">

                <span class="job-details-eyebrow">
                    JOB OPPORTUNITY
                </span>

                <div class="job-details-hero-heading">

                    <div>
                        <h1 id="job-title">
                            Job Details
                        </h1>

                        <p id="job-hero-employer">
                            Loading vacancy information...
                        </p>
                    </div>

                    <span
                        class="job-details-hero-badge"
                        id="job-hero-category"
                        hidden
                    ></span>

                </div>

            </div>

        </div>

    </section>


    <!-- MAIN CONTENT -->
    <section class="job-details-main">

        <div class="job-details-wrapper">

            <!-- LOADING -->
            <div
                id="job-loading"
                class="job-details-state"
                role="status"
            >
                <div
                    class="job-details-spinner"
                    aria-hidden="true"
                ></div>

                <h2>Loading job information...</h2>

                <p>
                    Retrieving the vacancy details.
                </p>
            </div>


            <!-- ERROR -->
            <div
                id="job-error"
                class="job-details-alert is-error"
                role="alert"
                hidden
            ></div>


            <!-- JOB CONTENT -->
            <div
                id="job-container"
                class="job-details-layout"
                hidden
            >

                <!-- LEFT COLUMN -->
                <div class="job-details-content">

                    <!-- DESCRIPTION -->
                    <article class="job-details-card">

                        <div class="job-details-card-heading">

                            <div class="job-details-heading-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <rect
                                        x="5"
                                        y="3"
                                        width="14"
                                        height="18"
                                        rx="2"
                                    ></rect>
                                    <path d="M9 8h6"></path>
                                    <path d="M9 12h6"></path>
                                    <path d="M9 16h4"></path>
                                </svg>

                            </div>

                            <div>
                                <span class="job-details-section-label">
                                    ABOUT THE ROLE
                                </span>

                                <h2>Job Description</h2>
                            </div>

                        </div>

                        <div
                            id="job-description"
                            class="job-details-description"
                        ></div>

                    </article>


                    <!-- REQUIREMENTS -->
                    <article class="job-details-card">

                        <div class="job-details-card-heading">

                            <div class="job-details-heading-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="m5 12 4 4L19 6"></path>
                                    <circle cx="12" cy="12" r="10"></circle>
                                </svg>

                            </div>

                            <div>
                                <span class="job-details-section-label">
                                    REQUIREMENTS
                                </span>

                                <h2>Skills & Experience</h2>
                            </div>

                        </div>

                        <div class="job-details-requirement">

                            <span
                                class="job-details-requirement-icon"
                                aria-hidden="true"
                            >
                                ✓
                            </span>

                            <div>

                                <strong>
                                    Specific skills required
                                </strong>

                                <p id="job-skills">
                                    Loading...
                                </p>

                            </div>

                        </div>

                    </article>


                    <!-- BOTTOM ACTIONS -->
                    <div class="job-details-bottom-actions">

                        <a
                            href="/computerproject/jobs"
                            class="job-details-outline-button"
                        >
                            <span aria-hidden="true">←</span>
                            Browse More Jobs
                        </a>

                    </div>

                </div>


                <!-- RIGHT COLUMN -->
                <aside class="job-details-sidebar">

                    <!-- JOB OVERVIEW -->
                    <div class="job-details-overview">

                        <div class="job-details-overview-top">

                            <span class="job-details-section-label">
                                AT A GLANCE
                            </span>

                            <h2>Job Overview</h2>

                            <p>
                                Important details about this opportunity.
                            </p>

                        </div>


                        <!-- PAYMENT -->
                        <div class="job-details-payment">

                            <span>
                                PAYMENT
                            </span>

                            <strong id="job-price">
                                —
                            </strong>

                        </div>


                        <!-- INFORMATION -->
                        <div class="job-details-info-list">

                            <div class="job-details-info-item">

                                <span class="job-details-info-label">
                                    Category
                                </span>

                                <strong id="job-category">—</strong>

                            </div>


                            <div class="job-details-info-item">

                                <span class="job-details-info-label">
                                    Location
                                </span>

                                <strong id="job-location">—</strong>

                            </div>


                            <div class="job-details-info-item">

                                <span class="job-details-info-label">
                                    Employer
                                </span>

                                <strong id="job-employer">—</strong>

                            </div>


                            <div class="job-details-info-item">

                                <span class="job-details-info-label">
                                    Posted
                                </span>

                                <strong id="job-date">—</strong>

                            </div>

                        </div>


                        <!-- APPLICATION ACTION -->
                        <div class="job-details-application">

                            <?php if (!$isLoggedIn): ?>

                                <a
                                    href="/computerproject/auth/login"
                                    class="job-details-apply-button"
                                >
                                    Log in to Apply
                                    <span aria-hidden="true">→</span>
                                </a>

                                <p class="job-details-apply-hint">
                                    Sign in to your account
                                    to apply for this vacancy.
                                </p>

                            <?php elseif ($userPrivilege === 1): ?>

                                <button
                                    type="button"
                                    id="apply-button"
                                    class="job-details-apply-button"
                                >
                                    <span id="apply-button-text">
                                        Apply for This Job
                                    </span>

                                    <span aria-hidden="true">→</span>
                                </button>

                                <div
                                    id="application-message"
                                    class="job-details-alert"
                                    role="status"
                                    aria-live="polite"
                                    hidden
                                ></div>

                                <p class="job-details-apply-hint">
                                    Submit an application
                                    directly through Job Portal.
                                </p>

                            <?php else: ?>

                                <div class="job-details-role-notice">

                                    <strong>
                                        Job seeker account required
                                    </strong>

                                    <p>
                                        Only job seeker accounts
                                        can apply for vacancies.
                                    </p>

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- HELP -->
                    <div class="job-details-help">

                        <h3>Have a question?</h3>

                        <p>
                            Need help using Job Portal
                            or applying for a vacancy?
                        </p>

                        <a href="/computerproject/contact">
                            Contact Support
                            <span aria-hidden="true">→</span>
                        </a>

                    </div>

                </aside>

            </div>

        </div>

    </section>

</main>

<script
    src="/computerproject/assets/js/job.js"
    defer
></script>

<?php require 'partials/footer.php'; ?>