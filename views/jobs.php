<?php
$title = "Find Jobs | Job Portal";
require 'partials/header.php';
?>



<main class="job-board">

    <!-- HERO AND SEARCH -->
    <section class="jobs-hero">
        <div class="jobs-wrapper">

            <div class="hero-content">
                <span class="hero-eyebrow">YOUR NEXT OPPORTUNITY STARTS HERE</span>

                <h1>Find a job you'll love.</h1>

                <p>
                    Discover opportunities across the UK.
                    Search, explore and take the next step in your career.
                </p>
            </div>

            <form id="jobs-search-form" class="jobs-search" role="search">

                <div class="search-field">
                    <span class="search-icon" aria-hidden="true">⌕</span>

                    <div class="search-field-content">
                        <label for="job-keywords">What</label>
                        <input
                            type="search"
                            id="job-keywords"
                            placeholder="Job title, keywords or skills"
                            autocomplete="off"
                        >
                    </div>
                </div>

                <div class="search-divider"></div>

                <div class="search-field">
                    <span class="search-icon" aria-hidden="true">⌖</span>

                    <div class="search-field-content">
                        <label for="job-location">Where</label>
                        <input
                            type="search"
                            id="job-location"
                            placeholder="Town, city or region"
                            autocomplete="off"
                        >
                    </div>
                </div>

                <button type="submit" class="search-submit">
                    Search jobs
                    <span aria-hidden="true">→</span>
                </button>

            </form>

            <div class="hero-bottom">
                <span>Popular searches:</span>
                <button type="button" class="popular-search" data-keyword="Developer">Developer</button>
                <button type="button" class="popular-search" data-keyword="Designer">Designer</button>
                <button type="button" class="popular-search" data-keyword="Manager">Manager</button>
                <button type="button" class="popular-search" data-keyword="Remote">Remote</button>
            </div>

        </div>
    </section>

    <!-- JOB LISTINGS -->
    <section class="jobs-section">
        <div class="jobs-wrapper">

            <div class="jobs-section-heading">
                <div>
                    <span class="section-eyebrow">EXPLORE OPPORTUNITIES</span>
                    <h2>Latest job opportunities</h2>
                    <p>Browse available positions and find your next role.</p>
                </div>

                <div class="jobs-counter" id="jobs-count" aria-live="polite">
                    Loading vacancies...
                </div>
            </div>

            <div class="jobs-layout">

                <!-- FILTER SIDEBAR -->
                <aside class="jobs-sidebar" id="jobs-sidebar">

                    <div class="filters-header">
                        <h3>Filters</h3>
                        <button type="button" id="clear-filters" class="clear-filters">
                            Clear all
                        </button>
                    </div>

                    <div class="filter-group">
                        <label for="filter-category">Job category</label>
                        <select id="filter-category">
                            <option value="">All categories</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="filter-location">Location</label>
                        <select id="filter-location">
                            <option value="">All locations</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="filter-min-salary">Minimum pay (£)</label>
                        <input
                            type="number"
                            id="filter-min-salary"
                            min="0"
                            step="1"
                            placeholder="e.g. 25000"
                        >
                        <small>Filter using the payment values supplied by employers.</small>
                    </div>

                    <div class="filter-group skills-filter">
                        <label class="checkbox-label">
                            <input type="checkbox" id="filter-skills">
                            <span>Skills required only</span>
                        </label>
                    </div>

                    <div class="sidebar-bottom">
                        <div class="sidebar-help-icon">✦</div>
                        <h4>Find your perfect fit</h4>
                        <p>
                            Refine your search using the filters above
                            to discover jobs that match your needs.
                        </p>
                    </div>

                </aside>

                <!-- RESULTS -->
                <div class="jobs-results">

                    <div class="results-toolbar">
                        <div class="results-label">
                            <strong id="results-count">Available jobs</strong>
                            <span>Matching your search</span>
                        </div>

                        <div class="toolbar-actions">
                            <label for="sort-jobs">Sort by</label>
                            <select id="sort-jobs">
                                <option value="default">Recommended</option>
                                <option value="salary-desc">Pay: High to low</option>
                                <option value="salary-asc">Pay: Low to high</option>
                                <option value="title-asc">Job title: A to Z</option>
                            </select>
                        </div>
                    </div>

                    <div id="jobs-loading" class="jobs-status">
                        <div class="jobs-spinner" aria-hidden="true"></div>
                        <h3>Finding opportunities...</h3>
                        <p>Loading available job listings.</p>
                    </div>

                    <div id="jobs-error" class="jobs-status jobs-error d-none" role="alert">
                    </div>

                    <div id="jobs-empty" class="jobs-status d-none">
                        <div class="empty-icon">⌕</div>
                        <h3>No matching jobs found</h3>
                        <p>Try changing your search terms or filters.</p>
                        <button type="button" id="reset-search" class="reset-button">
                            Clear search
                        </button>
                    </div>

                    <div id="jobs-container" class="jobs-list"></div>

                    <nav
                        id="jobs-pagination"
                        class="jobs-pagination d-none"
                        aria-label="Job results pages"
                    ></nav>

                </div>

            </div>
        </div>
    </section>

</main>

<script src="/computerproject/assets/js/jobs.js" defer></script>

<?php require 'partials/footer.php'; ?>