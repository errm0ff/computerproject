<?php
$title = 'Administration - Job Portal';
require 'partials/header.php';
?>

<link rel="stylesheet"
      href="/computerproject/assets/css/admin.css">

<main class="admin-page">

    <!-- DASHBOARD HERO -->
    <section class="admin-hero">
        <div class="admin-wrapper">
            <div class="admin-hero-content">
                <span class="admin-eyebrow">MANAGEMENT DASHBOARD</span>
                <h1>Administration <span>Panel.</span></h1>
                <p>
                    Manage users, job opportunities, applications
                    and system reference data in one place.
                </p>
            </div>
        </div>
    </section>

    <div class="admin-wrapper admin-dashboard">

        <!-- STATISTICS -->
        <div class="admin-overview-heading">
            <div>
                <span class="admin-section-label">OVERVIEW</span>
                <h2>Dashboard overview</h2>
                <p>A summary of your platform's activity.</p>
            </div>
        </div>

        <div id="admin-statistics" class="admin-statistics"
             aria-live="polite">
            <div class="admin-stat-loading">Loading statistics...</div>
        </div>

        <!-- GLOBAL MESSAGE -->
        <div id="admin-message"
             class="admin-message"
             role="alert"
             hidden></div>

        <!-- SECTION NAVIGATION -->
        <div class="admin-navigation" role="group"
             aria-label="Administration sections">

            <button type="button"
                    class="admin-section-button active"
                    data-section="users-section">
                <span class="admin-tab-icon">♙</span>
                Users
            </button>

            <button type="button"
                    class="admin-section-button"
                    data-section="jobs-section">
                <span class="admin-tab-icon">▣</span>
                Jobs
            </button>

            <button type="button"
                    class="admin-section-button"
                    data-section="applications-section">
                <span class="admin-tab-icon">☷</span>
                Applications
            </button>

            <button type="button"
                    class="admin-section-button"
                    data-section="reference-section">
                <span class="admin-tab-icon">▦</span>
                Reference Data
            </button>

        </div>

        <!-- ========================================
             USERS
             ======================================== -->
        <section id="users-section" class="admin-panel">

            <div class="admin-panel-heading">
                <div>
                    <span class="admin-section-label">USER MANAGEMENT</span>
                    <h2>Users</h2>
                    <p>Manage registered accounts, roles and permissions.</p>
                </div>

                <button type="button"
                        id="new-user-button"
                        class="admin-primary-button">
                    <span>+</span> Create User
                </button>
            </div>

            <!-- USER EDITOR -->
            <div id="user-editor" class="admin-editor" hidden>

                <div class="admin-editor-heading">
                    <h3 id="user-editor-title">Create User</h3>
                    <p>Enter account information below.</p>
                </div>

                <form id="user-form" class="admin-form" novalidate>
                    <input type="hidden" id="user_id">

                    <div class="admin-form-grid">

                        <div class="admin-field">
                            <label for="user_first_name">First name</label>
                            <input type="text" id="user_first_name"
                                   maxlength="50" required>
                        </div>

                        <div class="admin-field">
                            <label for="user_last_name">Last name</label>
                            <input type="text" id="user_last_name"
                                   maxlength="50" required>
                        </div>

                        <div class="admin-field">
                            <label for="user_email">Email address</label>
                            <input type="email" id="user_email" required>
                        </div>

                        <div class="admin-field">
                            <label for="user_phone">Telephone number</label>
                            <input type="tel" id="user_phone" required>
                        </div>

                        <div class="admin-field">
                            <label for="user_privilege">Privilege</label>
                            <select id="user_privilege" required></select>
                        </div>

                        <div class="admin-field">
                            <label for="user_status">Account status</label>
                            <select id="user_status" required></select>
                        </div>

                        <div class="admin-field">
                            <label for="user_education">Education level</label>
                            <select id="user_education" required>
                                <option value="1">Secondary school</option>
                                <option value="2">College / Diploma</option>
                                <option value="3">Bachelor's degree</option>
                                <option value="4">Master's degree</option>
                                <option value="5">Doctoral degree / PhD</option>
                            </select>
                        </div>

                        <div class="admin-field">
                            <label for="user_dob">Date of birth</label>
                            <input type="date" id="user_dob" required>
                        </div>

                        <div class="admin-field">
                            <label for="user_sharecode">Share code</label>
                            <input type="number" id="user_sharecode"
                                   value="0">
                        </div>

                        <div class="admin-field" id="password-field">
                            <label for="user_password">Password</label>
                            <input type="password" id="user_password"
                                   autocomplete="new-password">
                        </div>

                    </div>

                    <div class="admin-form-actions">
                        <button type="submit" class="admin-primary-button">
                            Save User
                        </button>
                        <button type="button" id="cancel-user-button"
                                class="admin-secondary-button">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>

            <!-- USERS TABLE -->
            <div class="admin-table-card">
                <div class="admin-table-heading">
                    <h3>Registered users</h3>
                    <span>Account directory</span>
                </div>

                <div class="admin-table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Privilege</th>
                                <th scope="col">Status</th>
                                <th scope="col">Registered</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="users-table-body"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ========================================
             JOBS
             ======================================== -->
        <section id="jobs-section" class="admin-panel" hidden>

            <div class="admin-panel-heading">
                <div>
                    <span class="admin-section-label">JOB MANAGEMENT</span>
                    <h2>Job Listings</h2>
                    <p>Create, edit and manage vacancies.</p>
                </div>

                <button type="button"
                        id="admin-new-job-button"
                        class="admin-primary-button">
                    <span>+</span> Create Job
                </button>
            </div>

            <div id="admin-job-editor" class="admin-editor" hidden>

                <div class="admin-editor-heading">
                    <h3 id="admin-job-editor-title">Create Job</h3>
                    <p>Provide the vacancy details below.</p>
                </div>

                <form id="admin-job-form" class="admin-form">

                    <input type="hidden" id="admin_job_id">

                    <div class="admin-field">
                        <label for="admin_job_employer">Employer</label>
                        <select id="admin_job_employer" required></select>
                    </div>

                    <div class="admin-field">
                        <label for="admin_job_title">Job title</label>
                        <input type="text" id="admin_job_title"
                               maxlength="70" required>
                    </div>

                    <div class="admin-field">
                        <label for="admin_job_description">Description</label>
                        <textarea id="admin_job_description"
                                  maxlength="400" rows="5"
                                  required></textarea>
                    </div>

                    <div class="admin-form-grid admin-grid-three">

                        <div class="admin-field">
                            <label for="admin_job_location">Location</label>
                            <select id="admin_job_location" required></select>
                        </div>

                        <div class="admin-field">
                            <label for="admin_job_category">Category</label>
                            <select id="admin_job_category" required></select>
                        </div>

                        <div class="admin-field">
                            <label for="admin_job_price">Payment (£)</label>
                            <input type="number" id="admin_job_price"
                                   min="1" step="0.01" required>
                        </div>

                    </div>

                    <div class="admin-checkbox-row">
                        <label class="admin-checkbox">
                            <input type="checkbox" id="admin_job_available">
                            <span>Job open</span>
                        </label>

                        <label class="admin-checkbox">
                            <input type="checkbox" id="admin_job_skills">
                            <span>Skills required</span>
                        </label>
                    </div>

                    <div class="admin-form-actions">
                        <button type="submit" class="admin-primary-button">
                            Save Job
                        </button>
                        <button type="button" id="admin-job-cancel"
                                class="admin-secondary-button">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>

            <div class="admin-table-card">
                <div class="admin-table-heading">
                    <h3>All job listings</h3>
                    <span>Vacancy management</span>
                </div>

                <div class="admin-table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Title</th>
                                <th scope="col">Employer</th>
                                <th scope="col">Location</th>
                                <th scope="col">Category</th>
                                <th scope="col">Payment</th>
                                <th scope="col">Status</th>
                                <th scope="col">Applications</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="admin-jobs-body"></tbody>
                    </table>
                </div>
            </div>

        </section>

        <!-- ========================================
             APPLICATIONS
             ======================================== -->
        <section id="applications-section" class="admin-panel" hidden>

            <div class="admin-panel-heading">
                <div>
                    <span class="admin-section-label">APPLICATION MANAGEMENT</span>
                    <h2>Applications</h2>
                    <p>Review and manage job applications.</p>
                </div>

                <button type="button"
                        id="admin-new-application-button"
                        class="admin-primary-button">
                    <span>+</span> Create Application
                </button>
            </div>

            <div id="admin-application-editor" class="admin-editor" hidden>

                <div class="admin-editor-heading">
                    <h3 id="admin-application-editor-title">
                        Create Application
                    </h3>
                    <p>Assign an applicant, job and application status.</p>
                </div>

                <form id="admin-application-form" class="admin-form">

                    <input type="hidden" id="admin_application_id">

                    <div class="admin-form-grid">

                        <div class="admin-field">
                            <label for="admin_application_user">
                                Applicant
                            </label>
                            <select id="admin_application_user"
                                    required></select>
                        </div>

                        <div class="admin-field">
                            <label for="admin_application_job">Job</label>
                            <select id="admin_application_job"
                                    required></select>
                        </div>

                        <div class="admin-field">
                            <label for="admin_application_status">
                                Application status
                            </label>
                            <select id="admin_application_status"
                                    required></select>
                        </div>
                    </div>

                    <div class="admin-form-actions">
                        <button type="submit" class="admin-primary-button">
                            Save Application
                        </button>
                        <button type="button" id="admin-application-cancel"
                                class="admin-secondary-button">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>

            <div class="admin-table-card">
                <div class="admin-table-heading">
                    <h3>Submitted applications</h3>
                    <span>Application management</span>
                </div>

                <div class="admin-table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Applicant</th>
                                <th scope="col">Job</th>
                                <th scope="col">Status</th>
                                <th scope="col">Applied</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="admin-applications-body"></tbody>
                    </table>
                </div>
            </div>

        </section>

        <!-- ========================================
             REFERENCE DATA
             ======================================== -->
        <section id="reference-section" class="admin-panel" hidden>

            <div class="admin-panel-heading">
                <div>
                    <span class="admin-section-label">SYSTEM MANAGEMENT</span>
                    <h2>Reference Data</h2>
                    <p>Manage available job categories and locations.</p>
                </div>
            </div>

            <div class="admin-reference-grid">

                <!-- CATEGORIES -->
                <div class="admin-table-card">
                    <div class="admin-table-heading">
                        <h3>Job Categories</h3>
                        <span>Manage categories</span>
                    </div>

                    <div class="admin-reference-content">
                        <div class="admin-add-row">
                            <input type="text"
                                   id="new-category-name"
                                   placeholder="New category"
                                   aria-label="New category name">

                            <button type="button"
                                    id="add-category-button"
                                    class="admin-primary-button">
                                + Add
                            </button>
                        </div>
                    </div>

                    <div class="admin-table-scroll">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="admin-categories-body"></tbody>
                        </table>
                    </div>
                </div>

                <!-- LOCATIONS -->
                <div class="admin-table-card">
                    <div class="admin-table-heading">
                        <h3>Locations</h3>
                        <span>Manage locations</span>
                    </div>

                    <div class="admin-reference-content">
                        <div class="admin-add-row">
                            <input type="text"
                                   id="new-location-name"
                                   placeholder="New location"
                                   aria-label="New location name">

                            <button type="button"
                                    id="add-location-button"
                                    class="admin-primary-button">
                                + Add
                            </button>
                        </div>
                    </div>

                    <div class="admin-table-scroll">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="admin-locations-body"></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </section>

    </div>
</main>

<script src="/computerproject/assets/js/admin.js" defer></script>

<?php require 'partials/footer.php'; ?>