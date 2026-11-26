
<?php
$title = 'Job Applicants - Job Portal';
require 'partials/header.php';
?>

<link rel="stylesheet"
      href="/computerproject/assets/css/employer-applicants.css">

<main class="applicants-page"
      data-job-id="<?= (int) ($jobId ?? 0) ?>">

    <!-- HERO -->
    <section class="applicants-hero">
        <div class="applicants-wrapper">

            <a href="/computerproject/employer"
               class="applicants-back-link">
                <span aria-hidden="true">←</span>
                Back to Employer Dashboard
            </a>

            <div class="applicants-hero-content">
                <span class="applicants-eyebrow">
                    EMPLOYER WORKSPACE
                </span>

                <h1 id="page-title">
                    Job <span>Applicants.</span>
                </h1>

                <p>
                    Review applications, manage candidate
                    decisions and stay on top of your hiring.
                </p>

                <div class="applicants-hero-meta">
                    <span class="applicants-job-label">
                        VACANCY STATUS
                    </span>

                    <span id="job-status"
                          class="applicants-job-status"
                          aria-live="polite">
                        Loading...
                    </span>
                </div>
            </div>

        </div>
    </section>

    <!-- MAIN -->
    <section class="applicants-main">
        <div class="applicants-wrapper">

            <div class="applicants-section-heading">
                <div>
                    <span class="applicants-section-label">
                        APPLICATION OVERVIEW
                    </span>
                    <h2>Manage your candidates</h2>
                    <p>
                        Review applicants and make decisions
                        about their applications.
                    </p>
                </div>
            </div>

            <!-- STATISTICS -->
            <div class="applicants-stats">
                <article class="applicants-stat-card">
                    <span>Total Applications</span>
                    <strong id="stat-total">—</strong>
                    <small>Applicants for this vacancy</small>
                </article>

                <article class="applicants-stat-card">
                    <span>Accepted</span>
                    <strong id="stat-accepted">—</strong>
                    <small>Accepted applications</small>
                </article>

                <article class="applicants-stat-card">
                    <span>Rejected</span>
                    <strong id="stat-rejected">—</strong>
                    <small>Rejected applications</small>
                </article>
            </div>

            <!-- MESSAGES -->
            <div id="success-message"
                 class="applicants-message is-success"
                 role="status"
                 aria-live="polite"
                 hidden></div>

            <div id="applications-error"
                 class="applicants-message is-error"
                 role="alert"
                 hidden></div>

            <!-- TOOLBAR -->
            <div class="applicants-toolbar">

                <div class="applicants-search">
                    <label for="applicants-search-input"
                           class="applicants-sr-only">
                        Search applicants
                    </label>

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-4-4"></path>
                    </svg>

                    <input type="search"
                           id="applicants-search-input"
                           placeholder="Search by name or email...">
                </div>

                <label for="applicants-status-filter"
                       class="applicants-sr-only">
                    Filter applications by status
                </label>

                <select id="applicants-status-filter">
                    <option value="all">All statuses</option>
                    <option value="1">New applications</option>
                    <option value="2">Accepted</option>
                    <option value="3">Rejected</option>
                    <option value="4">Completed</option>
                </select>

            </div>

            <div class="applicants-results-bar">
                <h2>Applications</h2>
                <span id="applicants-results-count">
                    Loading...
                </span>
            </div>

            <!-- LOADING -->
            <div id="applications-loading"
                 class="applicants-state-card"
                 role="status">

                <div class="applicants-spinner"
                     aria-hidden="true"></div>

                <h3>Loading applicants...</h3>
                <p>Retrieving applications for this vacancy.</p>
            </div>

            <!-- EMPTY -->
            <div id="applications-empty"
                 class="applicants-state-card"
                 hidden>

                <span class="applicants-empty-symbol"
                      aria-hidden="true">▤</span>

                <h3>No applications found</h3>

                <p id="applicants-empty-text">
                    No applications have been submitted
                    for this job yet.
                </p>
            </div>

            <!-- APPLICANT CARDS -->
            <div id="applications-container"
                 class="applicants-grid"
                 aria-live="polite"></div>

        </div>
    </section>
</main>

<script src="/computerproject/assets/js/employer-applicants.js"
        defer></script>

<?php require 'partials/footer.php'; ?>