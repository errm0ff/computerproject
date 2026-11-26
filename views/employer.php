<?php

$title = 'Employer Dashboard - Job Portal';

require 'partials/header.php';

?>

<link
    rel="stylesheet"
    href="/computerproject/assets/css/employer.css"
>

<main class="employer-page">

    <!-- HERO -->
    <section class="employer-hero">
        <div class="employer-wrapper">

            <div class="employer-hero-inner">

                <div class="employer-hero-content">
                    <span class="employer-eyebrow">
                        EMPLOYER WORKSPACE
                    </span>

                    <h1>
                        Employer <span>Dashboard.</span>
                    </h1>

                    <p>
                        Manage your vacancies, review applications
                        and stay on top of your recruitment activity.
                    </p>
                </div>

                <a
                    href="/computerproject/employer/create"
                    class="employer-hero-button"
                >
                    <span aria-hidden="true">+</span>
                    Post a New Job
                </a>

            </div>

        </div>
    </section>

    <!-- DASHBOARD -->
    <section class="employer-dashboard">

        <div class="employer-wrapper">

            <!-- OVERVIEW -->
            <div class="employer-section-heading">
                <div>
                    <span class="employer-section-label">
                        OVERVIEW
                    </span>

                    <h2>Your recruitment at a glance</h2>

                    <p>
                        A summary of your current job listings
                        and applications.
                    </p>
                </div>
            </div>

            <div
                class="employer-statistics"
                id="employer-statistics"
                aria-live="polite"
            >
                <article class="employer-stat-card">
                    <span class="employer-stat-label">Total Jobs</span>
                    <strong id="employer-total-jobs">—</strong>
                    <span class="employer-stat-description">
                        All published listings
                    </span>
                </article>

                <article class="employer-stat-card">
                    <span class="employer-stat-label">Open Jobs</span>
                    <strong id="employer-open-jobs">—</strong>
                    <span class="employer-stat-description">
                        Currently accepting applications
                    </span>
                </article>

                <article class="employer-stat-card">
                    <span class="employer-stat-label">
                        Total Applications
                    </span>
                    <strong id="employer-total-applications">—</strong>
                    <span class="employer-stat-description">
                        Applications across your jobs
                    </span>
                </article>
            </div>

            <!-- MY JOBS HEADING -->
            <div class="employer-section-heading employer-jobs-heading">
                <div>
                    <span class="employer-section-label">
                        JOB MANAGEMENT
                    </span>

                    <h2>My Job Listings</h2>

                    <p>
                        View and manage the opportunities
                        you've created.
                    </p>
                </div>

                <a
                    href="/computerproject/employer/create"
                    class="employer-primary-button"
                >
                    <span aria-hidden="true">+</span>
                    Create Job
                </a>
            </div>

            <!-- FILTER TOOLBAR -->
            <div class="employer-toolbar">

                <div class="employer-search-field">
                    <label class="employer-visually-hidden"
                           for="employer-search">
                        Search your vacancies
                    </label>

                    <span aria-hidden="true">⌕</span>

                    <input
                        id="employer-search"
                        type="search"
                        placeholder="Search your jobs..."
                        autocomplete="off"
                    >
                </div>

                <div class="employer-toolbar-selects">

                    <div>
                        <label class="employer-visually-hidden"
                               for="employer-status-filter">
                            Filter by status
                        </label>

                        <select id="employer-status-filter">
                            <option value="all">All statuses</option>
                            <option value="open">Open jobs</option>
                            <option value="closed">Closed jobs</option>
                        </select>
                    </div>

                    <div>
                        <label class="employer-visually-hidden"
                               for="employer-sort">
                            Sort job listings
                        </label>

                        <select id="employer-sort">
                            <option value="newest">Newest first</option>
                            <option value="oldest">Oldest first</option>
                            <option value="title">Title A–Z</option>
                            <option value="applications">
                                Most applications
                            </option>
                        </select>
                    </div>

                </div>

            </div>

            <!-- RESULTS SUMMARY -->
            <div class="employer-results-heading">
                <strong id="employer-results-count">
                    Loading your vacancies...
                </strong>
                <span>Manage your listings below</span>
            </div>

            <!-- LOADING -->
            <div id="jobs-loading" class="employer-status-card">
                <div class="employer-spinner" aria-hidden="true"></div>
                <h3>Loading your jobs...</h3>
                <p>Retrieving your job listings.</p>
            </div>

            <!-- ERROR -->
            <div
                id="jobs-error"
                class="employer-status-card employer-error"
                role="alert"
                hidden
            ></div>

            <!-- NO JOBS -->
            <div
                id="jobs-empty"
                class="employer-status-card"
                hidden
            >
                <div class="employer-empty-icon" aria-hidden="true">
                    ▣
                </div>

                <h3>No job listings found</h3>

                <p id="employer-empty-description">
                    You haven't created any vacancies yet.
                </p>

                <a
                    href="/computerproject/employer/create"
                    class="employer-primary-button"
                >
                    Create Your First Job
                </a>
            </div>

            <!-- JOB CARDS -->
            <div
                id="jobs-container"
                class="employer-jobs-grid"
                aria-live="polite"
            ></div>

        </div>

    </section>

</main>

<script
    src="/computerproject/assets/js/employer.js"
    defer
></script>

<?php

require 'partials/footer.php';

?>