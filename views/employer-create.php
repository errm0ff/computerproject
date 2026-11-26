<?php
$title = 'Create Job - Job Portal';

require 'partials/header.php';
?>

<link
    rel="stylesheet"
    href="/computerproject/assets/css/employer-create.css"
    >

<main class="create-job-page">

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
                    Create a <span>New Job.</span>
                </h1>

                <p>
                    Post a new opportunity and connect with
                    candidates looking for flexible employment.
                </p>

            </div>

        </div>
    </section>


    <!-- MAIN CONTENT -->
    <section class="create-job-main">

        <div class="create-job-wrapper">

            <div class="create-job-section-heading">
                <div>
                    <span class="create-job-section-label">
                        NEW VACANCY
                    </span>

                    <h2>Job Details</h2>

                    <p>
                        Complete the information below
                        to publish your vacancy.
                    </p>
                </div>
            </div>


            <!-- GLOBAL API MESSAGE -->
            <div
                id="job-message"
                class="create-job-message"
                role="alert"
                aria-live="polite"
                hidden
                ></div>


            <!-- LOADING -->
            <div
                id="options-loading"
                class="create-job-loading"
                role="status"
                >
                <div class="create-job-spinner" aria-hidden="true"></div>

                <h3>Preparing your form...</h3>

                <p>
                    Loading available job categories
                    and locations.
                </p>
            </div>


            <div class="create-job-layout">

                <!-- FORM -->
                <div class="create-job-form-column">

                    <form
                        id="create-job-form"
                        class="create-job-form"
                        novalidate
                        hidden
                        >

                        <!-- ==================================
                             BASIC INFORMATION
                             ================================== -->

                        <div class="create-job-card">

                            <div class="create-job-card-heading">

                                <span class="create-job-step">
                                    01
                                </span>

                                <div>
                                    <h3>Basic Information</h3>
                                    <p>
                                        Tell candidates about
                                        the position you're offering.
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

                                <p class="create-job-field-hint">
                                    Use a clear title that describes
                                    the actual position.
                                </p>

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
                                    placeholder="Describe the role, responsibilities, working conditions and what candidates can expect..."
                                    aria-describedby="error-description"
                                    required
                                    ></textarea>

                                <p class="create-job-field-hint">
                                    Include the main responsibilities
                                    and important details of the position.
                                </p>

                                <div
                                    id="error-description"
                                    class="create-job-field-error"
                                    hidden
                                    ></div>

                            </div>

                        </div>


                        <!-- ==================================
                             LOCATION AND CATEGORY
                             ================================== -->

                        <div class="create-job-card">

                            <div class="create-job-card-heading">

                                <span class="create-job-step">
                                    02
                                </span>

                                <div>
                                    <h3>Job Classification</h3>
                                    <p>
                                        Help candidates find your
                                        vacancy through search and filters.
                                    </p>
                                </div>

                            </div>


                            <div class="create-job-field-grid">

                                <!-- LOCATION -->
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


                                <!-- CATEGORY -->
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


                        <!-- ==================================
                             PAYMENT AND REQUIREMENTS
                             ================================== -->

                        <div class="create-job-card">

                            <div class="create-job-card-heading">

                                <span class="create-job-step">
                                    03
                                </span>

                                <div>
                                    <h3>Payment & Requirements</h3>
                                    <p>
                                        Set the payment amount and specify
                                        whether particular skills are needed.
                                    </p>
                                </div>

                            </div>


                            <!-- PAYMENT -->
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
                                        placeholder="Enter payment amount"
                                        aria-describedby="error-price"
                                        required
                                        >

                                </div>

                                <p class="create-job-field-hint">
                                    Enter the payment amount in GBP.
                                </p>

                                <div
                                    id="error-price"
                                    class="create-job-field-error"
                                    hidden
                                    ></div>

                            </div>


                            <!-- SKILLS -->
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
                                            Select this if candidates need
                                            particular skills or experience
                                            to perform the role.
                                        </span>

                                    </span>

                                </label>

                            </div>

                        </div>


                        <!-- SUBMIT -->
                        <div class="create-job-form-actions">

                            <a
                                href="/computerproject/employer"
                                class="create-job-cancel-button"
                                >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                id="create-job-button"
                                class="create-job-submit-button"
                                >
                                <span id="create-job-button-text">
                                    Create Job
                                </span>

                                <span aria-hidden="true">
                                    →
                                </span>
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
                            Tips for a great job post
                        </h3>

                        <p>
                            A clear and informative job listing
                            helps candidates understand the role
                            before applying.
                        </p>

                        <ul>

                            <li>
                                <span>✓</span>
                                Use a specific and descriptive job title.
                            </li>

                            <li>
                                <span>✓</span>
                                Explain the main responsibilities.
                            </li>

                            <li>
                                <span>✓</span>
                                Include relevant working conditions.
                            </li>

                            <li>
                                <span>✓</span>
                                Clearly state the payment amount.
                            </li>

                            <li>
                                <span>✓</span>
                                Indicate whether skills are required.
                            </li>

                        </ul>

                    </div>


                    <div class="create-job-help-card">

                        <h3>
                            Need assistance?
                        </h3>

                        <p>
                            Have questions about creating a
                            vacancy or managing job listings?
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
    src="/computerproject/assets/js/employer-create.js"
    defer
></script>

<?php
require 'partials/footer.php';
?>