<?php

$title = 'Edit Job - Job Portal';

require 'partials/header.php';

?>

<link
    rel="stylesheet"
    href="/computerproject/assets/css/employer-create.css"
>

<main class="create-job-page edit-job-page"
      data-job-id="<?= (int) ($jobId ?? 0) ?>">

    <!-- HERO -->
    <section class="create-job-hero">

        <div class="create-job-wrapper">

            <a
                href="/computerproject/employer"
                class="create-job-back-link"
            >
                <span aria-hidden="true">←</span>
                Back to Employer Dashboard
            </a>

            <div class="create-job-hero-content">

                <span class="create-job-eyebrow">
                    EMPLOYER WORKSPACE
                </span>

                <h1>
                    Edit <span>Job Listing.</span>
                </h1>

                <p>
                    Update the details of your vacancy,
                    manage requirements and control
                    whether the job is open to applications.
                </p>

            </div>

        </div>

    </section>


    <!-- MAIN -->
    <section class="create-job-main">

        <div class="create-job-wrapper">

            <div class="create-job-section-heading">

                <span class="create-job-section-label">
                    VACANCY MANAGEMENT
                </span>

                <h2>Job Details</h2>

                <p>
                    Make changes to your job listing below.
                </p>

            </div>


            <!-- API MESSAGE -->
            <div
                id="job-message"
                class="create-job-message"
                role="alert"
                aria-live="polite"
                hidden
            ></div>


            <!-- LOADING -->
            <div
                id="job-loading"
                class="create-job-loading"
                role="status"
            >
                <div
                    class="create-job-spinner"
                    aria-hidden="true"
                ></div>

                <h3>Loading job details...</h3>

                <p>
                    Retrieving your vacancy information.
                </p>
            </div>


            <div class="create-job-layout">

                <!-- FORM COLUMN -->
                <div class="create-job-form-column">

                    <form
                        id="edit-job-form"
                        class="create-job-form"
                        novalidate
                        hidden
                    >

                        <!-- BASIC INFORMATION -->
                        <div class="create-job-card">

                            <div class="create-job-card-heading">

                                <span class="create-job-step">
                                    01
                                </span>

                                <div>
                                    <h3>Basic Information</h3>

                                    <p>
                                        Update the title and description
                                        of your vacancy.
                                    </p>
                                </div>

                            </div>


                            <!-- TITLE -->
                            <div class="create-job-field">

                                <div class="create-job-label-row">

                                    <label for="title">
                                        Job title
                                        <span class="create-job-required">*</span>
                                    </label>

                                    <span
                                        id="title-counter"
                                        class="create-job-counter"
                                    >
                                        0 / 70
                                    </span>

                                </div>

                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    maxlength="70"
                                    placeholder="e.g. Part-time Sales Assistant"
                                    aria-describedby="error-title"
                                    required
                                >

                                <div
                                    id="error-title"
                                    class="create-job-field-error"
                                    hidden
                                ></div>

                            </div>


                            <!-- DESCRIPTION -->
                            <div class="create-job-field">

                                <div class="create-job-label-row">

                                    <label for="description">
                                        Job description
                                        <span class="create-job-required">*</span>
                                    </label>

                                    <span
                                        id="description-counter"
                                        class="create-job-counter"
                                    >
                                        0 / 400
                                    </span>

                                </div>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="7"
                                    maxlength="400"
                                    placeholder="Describe the role and responsibilities..."
                                    aria-describedby="error-description"
                                    required
                                ></textarea>

                                <div
                                    id="error-description"
                                    class="create-job-field-error"
                                    hidden
                                ></div>

                            </div>

                        </div>


                        <!-- CLASSIFICATION -->
                        <div class="create-job-card">

                            <div class="create-job-card-heading">

                                <span class="create-job-step">
                                    02
                                </span>

                                <div>
                                    <h3>Job Classification</h3>

                                    <p>
                                        Choose the location and category
                                        for your vacancy.
                                    </p>
                                </div>

                            </div>


                            <div class="create-job-field-grid">

                                <div class="create-job-field">

                                    <label for="location_id">
                                        Location
                                        <span class="create-job-required">*</span>
                                    </label>

                                    <select
                                        id="location_id"
                                        name="location_id"
                                        aria-describedby="error-location_id"
                                        required
                                    >
                                        <option value="">
                                            Select location
                                        </option>
                                    </select>

                                    <div
                                        id="error-location_id"
                                        class="create-job-field-error"
                                        hidden
                                    ></div>

                                </div>


                                <div class="create-job-field">

                                    <label for="category_id">
                                        Job category
                                        <span class="create-job-required">*</span>
                                    </label>

                                    <select
                                        id="category_id"
                                        name="category_id"
                                        aria-describedby="error-category_id"
                                        required
                                    >
                                        <option value="">
                                            Select category
                                        </option>
                                    </select>

                                    <div
                                        id="error-category_id"
                                        class="create-job-field-error"
                                        hidden
                                    ></div>

                                </div>

                            </div>

                        </div>


                        <!-- PAYMENT AND REQUIREMENTS -->
                        <div class="create-job-card">

                            <div class="create-job-card-heading">

                                <span class="create-job-step">
                                    03
                                </span>

                                <div>
                                    <h3>Payment & Requirements</h3>

                                    <p>
                                        Update payment information and
                                        requirements for applicants.
                                    </p>
                                </div>

                            </div>


                            <div class="create-job-field">

                                <label for="price">
                                    Payment (£)
                                    <span class="create-job-required">*</span>
                                </label>

                                <div class="create-job-payment-wrapper">

                                    <span class="create-job-currency">
                                        £
                                    </span>

                                    <input
                                        type="number"
                                        id="price"
                                        name="price"
                                        min="1"
                                        step="1"
                                        aria-describedby="error-price"
                                        required
                                    >

                                </div>

                                <div
                                    id="error-price"
                                    class="create-job-field-error"
                                    hidden
                                ></div>

                            </div>


                            <div class="create-job-checkbox-card">

                                <label class="create-job-checkbox-label">

                                    <input
                                        type="checkbox"
                                        id="skills_required"
                                        name="skills_required"
                                    >

                                    <span class="create-job-checkbox-content">

                                        <strong>
                                            Specific skills are required
                                        </strong>

                                        <span>
                                            Candidates should have
                                            particular skills or experience
                                            to perform this role.
                                        </span>

                                    </span>

                                </label>

                            </div>

                        </div>


                        <!-- STATUS MANAGEMENT -->
                        <div class="create-job-card">

                            <div class="create-job-card-heading">

                                <span class="create-job-step">
                                    04
                                </span>

                                <div>
                                    <h3>Vacancy Status</h3>

                                    <p>
                                        Control whether your listing
                                        is accepting applications.
                                    </p>
                                </div>

                            </div>


                            <div class="edit-job-status-row">

                                <div class="edit-job-status-info">

                                    <strong>
                                        Current status
                                    </strong>

                                    <span
                                        id="job-status"
                                        class="edit-job-status-badge"
                                        aria-live="polite"
                                    >
                                        Loading...
                                    </span>

                                </div>


                                <button
                                    type="button"
                                    id="status-button"
                                    class="create-job-cancel-button edit-job-status-button"
                                >
                                    Change Status
                                </button>

                            </div>

                        </div>


                        <!-- SAVE ACTIONS -->
                        <div class="create-job-form-actions">

                            <a
                                href="/computerproject/employer"
                                class="create-job-cancel-button"
                            >
                                Back to Dashboard
                            </a>

                            <button
                                type="submit"
                                id="save-button"
                                class="create-job-submit-button"
                            >
                                <span id="save-button-text">
                                    Save Changes
                                </span>

                                <span aria-hidden="true">→</span>
                            </button>

                        </div>

                    </form>

                </div>


                <!-- SIDEBAR -->
                <aside class="create-job-sidebar">

                    <div class="create-job-tips-card">

                        <div class="create-job-tips-icon">
                            ✦
                        </div>

                        <h3>
                            Keep your listing up to date
                        </h3>

                        <p>
                            Accurate job information helps
                            candidates understand what
                            you're looking for.
                        </p>

                        <ul>
                            <li>
                                <span>✓</span>
                                Keep the job title clear.
                            </li>

                            <li>
                                <span>✓</span>
                                Update responsibilities when needed.
                            </li>

                            <li>
                                <span>✓</span>
                                Make sure payment is accurate.
                            </li>

                            <li>
                                <span>✓</span>
                                Close vacancies that are no longer available.
                            </li>
                        </ul>

                    </div>


                    <div class="create-job-help-card">

                        <h3>Need assistance?</h3>

                        <p>
                            Have questions about managing
                            your vacancy?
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
    src="/computerproject/assets/js/employer-edit.js"
    defer
></script>

<?php require 'partials/footer.php'; ?>