<?php

$title = 'Create Account - Job Portal';

require 'partials/header.php';

?>

<link rel="stylesheet"
      href="/computerproject/assets/css/register.css">

<main class="register-page">

    <div class="register-wrapper">

        <div class="register-layout">

            <!-- LEFT INFORMATION PANEL -->
            <section class="register-info">

                <div class="register-info-content">

                    <span class="register-eyebrow">
                        JOIN JOB PORTAL
                    </span>

                    <h1>
                        Your future
                        <span>starts here.</span>
                    </h1>

                    <p>
                        Create your account and take the first
                        step towards finding flexible work
                        opportunities across the UK.
                    </p>

                    <div class="register-benefits">

                        <div class="register-benefit">
                            <span class="register-benefit-icon">✓</span>
                            <span>Discover available job opportunities</span>
                        </div>

                        <div class="register-benefit">
                            <span class="register-benefit-icon">✓</span>
                            <span>Apply for jobs through one platform</span>
                        </div>

                        <div class="register-benefit">
                            <span class="register-benefit-icon">✓</span>
                            <span>Keep track of your applications</span>
                        </div>

                    </div>

                    <div class="register-info-note">
                        <div class="register-note-icon">✦</div>
                        <div>
                            <strong>One account. More opportunities.</strong>
                            <p>
                                Everything you need to start your
                                job search in one place.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="register-info-footer">
                    JOB PORTAL · YOUR CAREER, YOUR FUTURE
                </div>

            </section>


            <!-- RIGHT REGISTRATION FORM -->
            <section class="register-form-section">

                <div class="register-form-content">

                    <div class="register-form-heading">

                        <span class="register-form-eyebrow">
                            CREATE YOUR ACCOUNT
                        </span>

                        <h2>
                            Get started today
                        </h2>

                        <p>
                            Enter your details below to create
                            your Job Portal account.
                        </p>

                    </div>

                    <!-- API MESSAGE -->
                    <div
                        id="register-message"
                        class="register-message"
                        role="alert"
                        aria-live="polite"
                        hidden
                    ></div>

                    <form
                        id="register-form"
                        class="register-form"
                        novalidate
                    >

                        <!-- PERSONAL INFORMATION -->
                        <div class="register-form-group-heading">
                            <span class="register-group-number">01</span>
                            <h3>Personal information</h3>
                        </div>

                        <div class="register-field-row">

                            <!-- FIRST NAME -->
                            <div class="register-field">

                                <label for="first_name">
                                    First name
                                </label>

                                <input
                                    type="text"
                                    id="first_name"
                                    name="first_name"
                                    maxlength="50"
                                    autocomplete="given-name"
                                    placeholder="First name"
                                    aria-describedby="error-first_name"
                                    required
                                >

                                <span
                                    class="register-field-error"
                                    id="error-first_name"
                                    hidden
                                ></span>

                            </div>

                            <!-- LAST NAME -->
                            <div class="register-field">

                                <label for="last_name">
                                    Last name
                                </label>

                                <input
                                    type="text"
                                    id="last_name"
                                    name="last_name"
                                    maxlength="50"
                                    autocomplete="family-name"
                                    placeholder="Last name"
                                    aria-describedby="error-last_name"
                                    required
                                >

                                <span
                                    class="register-field-error"
                                    id="error-last_name"
                                    hidden
                                ></span>

                            </div>

                        </div>


                        <!-- EMAIL -->
                        <div class="register-field">

                            <label for="email">
                                Email address
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                maxlength="60"
                                autocomplete="email"
                                placeholder="you@example.com"
                                aria-describedby="error-email"
                                required
                            >

                            <span
                                class="register-field-error"
                                id="error-email"
                                hidden
                            ></span>

                        </div>


                        <!-- PHONE -->
                        <div class="register-field">

                            <label for="phone">
                                Telephone number
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                autocomplete="tel"
                                placeholder="07123 456789"
                                aria-describedby="error-phone"
                                required
                            >

                            <span
                                class="register-field-error"
                                id="error-phone"
                                hidden
                            ></span>

                        </div>


                        <!-- DATE OF BIRTH -->
                        <div class="register-field">

                            <label for="dob">
                                Date of birth
                            </label>

                            <input
                                type="date"
                                id="dob"
                                name="dob"
                                max="<?= date('Y-m-d') ?>"
                                aria-describedby="error-dob"
                                required
                            >

                            <span
                                class="register-field-error"
                                id="error-dob"
                                hidden
                            ></span>

                        </div>


                        <!-- EDUCATION -->
                        <div class="register-field">

                            <label for="education_level">
                                Education level
                            </label>

                            <select
                                id="education_level"
                                name="education_level"
                                aria-describedby="error-education_level"
                                required
                            >
                                <option value="">
                                    Select education level
                                </option>

                                <option value="1">
                                    Secondary school
                                </option>

                                <option value="2">
                                    College / Diploma
                                </option>

                                <option value="3">
                                    Bachelor's degree
                                </option>

                                <option value="4">
                                    Master's degree
                                </option>

                                <option value="5">
                                    Doctoral degree / PhD
                                </option>
                            </select>

                            <span
                                class="register-field-error"
                                id="error-education_level"
                                hidden
                            ></span>

                        </div>


                        <!-- ACCOUNT SECURITY -->
                        <div class="register-form-group-heading register-security-heading">
                            <span class="register-group-number">02</span>
                            <h3>Account security</h3>
                        </div>


                        <!-- PASSWORD -->
                        <div class="register-field">

                            <label for="password">
                                Password
                            </label>

                            <div class="register-password-wrapper">

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Create a password"
                                    aria-describedby="password-requirements error-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="register-password-toggle"
                                    data-target="password"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                >
                                    Show
                                </button>

                            </div>

                            <div
                                id="password-requirements"
                                class="register-password-requirements"
                            >
                                <span>Password must contain:</span>

                                <ul>
                                    <li id="rule-length">
                                        At least 8 characters
                                    </li>

                                    <li id="rule-upper">
                                        An uppercase letter
                                    </li>

                                    <li id="rule-lower">
                                        A lowercase letter
                                    </li>

                                    <li id="rule-number">
                                        A number
                                    </li>
                                </ul>
                            </div>

                            <span
                                class="register-field-error"
                                id="error-password"
                                hidden
                            ></span>

                        </div>


                        <!-- CONFIRM PASSWORD -->
                        <div class="register-field">

                            <label for="password_confirmation">
                                Confirm password
                            </label>

                            <div class="register-password-wrapper">

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Repeat your password"
                                    aria-describedby="error-password_confirmation"
                                    required
                                >

                                <button
                                    type="button"
                                    class="register-password-toggle"
                                    data-target="password_confirmation"
                                    aria-label="Show password confirmation"
                                    aria-pressed="false"
                                >
                                    Show
                                </button>

                            </div>

                            <span
                                class="register-field-error"
                                id="error-password_confirmation"
                                hidden
                            ></span>

                        </div>


                        <!-- SUBMIT -->
                        <button
                            type="submit"
                            id="register-button"
                            class="register-submit-button"
                        >
                            <span id="register-button-text">
                                Create account
                            </span>

                            <span
                                id="register-button-arrow"
                                aria-hidden="true"
                            >
                                →
                            </span>
                        </button>

                    </form>


                    <!-- LOGIN LINK -->
                    <div class="register-login-link">

                        <p>
                            Already have an account?

                            <a href="/computerproject/auth/login">
                                Log in
                            </a>
                        </p>

                    </div>

                    <div class="register-back-link">

                        <a href="/computerproject/jobs">
                            <span aria-hidden="true">←</span>
                            Back to job listings
                        </a>

                    </div>

                </div>

            </section>

        </div>

    </div>

</main>

<script
    src="/computerproject/assets/js/register.js"
    defer
></script>

<?php

require 'partials/footer.php';

?>