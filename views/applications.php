<?php

$title = 'My Applications - Job Portal';

require 'partials/header.php';

?>

<link
    rel="stylesheet"
    href="/computerproject/assets/css/applications.css"
>

<main class="applications-page">

    <!-- HERO -->
    <section class="applications-hero">

        <div class="applications-wrapper">

            <div class="applications-hero-content">

                <span class="applications-eyebrow">
                    JOB SEEKER WORKSPACE
                </span>

                <h1>
                    My <span>Applications.</span>
                </h1>

                <p>
                    Track the jobs you've applied for,
                    review your application statuses
                    and explore new opportunities.
                </p>

                <a
                    href="/computerproject/jobs"
                    class="applications-hero-button"
                >
                    Browse Jobs
                    <span aria-hidden="true">→</span>
                </a>

            </div>

        </div>

    </section>


    <!-- DASHBOARD -->
    <section class="applications-main">

        <div class="applications-wrapper">

            <!-- OVERVIEW -->
            <div class="applications-section-heading">

                <span class="applications-section-label">
                    APPLICATION OVERVIEW
                </span>

                <h2>Your application activity</h2>

                <p>
                    An overview of your submitted applications
                    and their current statuses.
                </p>

            </div>


            <!-- STATISTICS -->
            <div class="applications-statistics">

                <article class="applications-stat-card">

                    <span class="applications-stat-label">
                        Total Applications
                    </span>

                    <strong id="applications-stat-total">
                        —
                    </strong>

                    <span class="applications-stat-description">
                        All submitted applications
                    </span>

                </article>


                <article class="applications-stat-card">

                    <span class="applications-stat-label">
                        Accepted
                    </span>

                    <strong id="applications-stat-accepted">
                        —
                    </strong>

                    <span class="applications-stat-description">
                        Applications marked accepted
                    </span>

                </article>


                <article class="applications-stat-card">

                    <span class="applications-stat-label">
                        Rejected
                    </span>

                    <strong id="applications-stat-rejected">
                        —
                    </strong>

                    <span class="applications-stat-description">
                        Applications marked rejected
                    </span>

                </article>

            </div>


            <!-- LIST HEADER -->
            <div class="applications-list-heading">

                <div>

                    <span class="applications-section-label">
                        YOUR HISTORY
                    </span>

                    <h2>Submitted Applications</h2>

                    <p>
                        View vacancies and check
                        the status of each application.
                    </p>

                </div>

            </div>


            <!-- FILTERS -->
            <div class="applications-toolbar">

                <div class="applications-search">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        aria-hidden="true"
                    >
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-4-4"></path>
                    </svg>

                    <label
                        for="applications-search"
                        class="applications-visually-hidden"
                    >
                        Search applications
                    </label>

                    <input
                        type="search"
                        id="applications-search"
                        placeholder="Search by job title, employer or location..."
                    >

                </div>


                <div class="applications-toolbar-controls">

                    <label
                        for="applications-status-filter"
                        class="applications-visually-hidden"
                    >
                        Filter by status
                    </label>

                    <select id="applications-status-filter">
                        <option value="all">All statuses</option>
                        <option value="1">New applications</option>
                        <option value="2">Accepted</option>
                        <option value="3">Rejected</option>
                        <option value="4">Completed</option>
                    </select>


                    <label
                        for="applications-sort"
                        class="applications-visually-hidden"
                    >
                        Sort applications
                    </label>

                    <select id="applications-sort">
                        <option value="newest">Newest first</option>
                        <option value="oldest">Oldest first</option>
                        <option value="title">Job title A–Z</option>
                    </select>

                </div>

            </div>


            <!-- RESULTS -->
            <div class="applications-results">

                <h3>Your applications</h3>

                <span id="applications-results-count">
                    Loading...
                </span>

            </div>


            <!-- LOADING -->
            <div
                id="applications-loading"
                class="applications-state-card"
                role="status"
            >

                <div
                    class="applications-spinner"
                    aria-hidden="true"
                ></div>

                <h3>
                    Loading your applications...
                </h3>

                <p>
                    Retrieving your application history.
                </p>

            </div>


            <!-- ERROR -->
            <div
                id="applications-error"
                class="applications-message is-error"
                role="alert"
                hidden
            ></div>


            <!-- EMPTY -->
            <div
                id="applications-empty"
                class="applications-state-card"
                hidden
            >

                <div class="applications-empty-icon">
                    ▤
                </div>

                <h3>No applications found</h3>

                <p id="applications-empty-text">
                    You haven't applied for any jobs yet.
                </p>

                <a
                    href="/computerproject/jobs"
                    class="applications-primary-button"
                >
                    Explore Available Jobs
                    <span aria-hidden="true">→</span>
                </a>

            </div>


            <!-- APPLICATION CARDS -->
            <div
                id="applications-container"
                class="applications-grid"
                aria-live="polite"
            ></div>

        </div>

    </section>

</main>

<script
    src="/computerproject/assets/js/applications.js"
    defer
></script>

<?php require 'partials/footer.php'; ?>