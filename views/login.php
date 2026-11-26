<?php

$title = 'Log In - Job Portal';

require 'partials/header.php';

?>

<link
    rel="stylesheet"
    href="/computerproject/assets/css/login.css"
>

<main class="login-page">

    <div class="login-wrapper">

        <div class="login-layout">

            <!-- LEFT INFORMATION PANEL -->
            <section class="login-info">

                <div class="login-info-content">

                    <span class="login-eyebrow">
                        WELCOME BACK
                    </span>

                    <h1>
                        Your next opportunity
                        <span>starts here.</span>
                    </h1>

                    <p>
                        Sign in to your Job Portal account to
                        discover opportunities, manage your
                        applications and stay connected.
                    </p>

                    <div class="login-benefits">

                        <div class="login-benefit">

                            <div class="login-benefit-icon">
                                ✓
                            </div>

                            <span>
                                Explore available job opportunities
                            </span>

                        </div>

                        <div class="login-benefit">

                            <div class="login-benefit-icon">
                                ✓
                            </div>

                            <span>
                                Manage your account in one place
                            </span>

                        </div>

                        <div class="login-benefit">

                            <div class="login-benefit-icon">
                                ✓
                            </div>

                            <span>
                                Track your applications and progress
                            </span>

                        </div>

                    </div>

                </div>

                <div class="login-info-footer">
                    JOB PORTAL · YOUR CAREER, YOUR FUTURE
                </div>

            </section>


            <!-- RIGHT LOGIN FORM -->
            <section class="login-form-section">

                <div class="login-form-content">

                    <div class="login-form-heading">

                        <span class="login-form-eyebrow">
                            ACCOUNT ACCESS
                        </span>

                        <h2>
                            Log in to your account
                        </h2>

                        <p>
                            Welcome back! Enter your details
                            to continue.
                        </p>

                    </div>


                    <!-- API MESSAGE -->
                    <div
                        id="login-message"
                        class="login-message"
                        role="alert"
                        aria-live="polite"
                        hidden
                    ></div>


                    <form
                        id="login-form"
                        class="login-form"
                    >

                        <!-- EMAIL -->
                        <div class="login-field">

                            <label for="email">
                                Email address
                            </label>

                            <div class="login-input-wrapper">

                                <span class="login-input-icon">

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
                                            x="3"
                                            y="5"
                                            width="18"
                                            height="14"
                                            rx="2"
                                        ></rect>

                                        <path d="m3 7 9 6 9-6"></path>
                                    </svg>

                                </span>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="you@example.com"
                                    autocomplete="email"
                                    maxlength="254"
                                    required
                                >

                            </div>

                        </div>


                        <!-- PASSWORD -->
                        <div class="login-field">

                            <label for="password">
                                Password
                            </label>

                            <div class="login-input-wrapper">

                                <span class="login-input-icon">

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
                                            y="10"
                                            width="14"
                                            height="11"
                                            rx="2"
                                        ></rect>

                                        <path
                                            d="M8 10V7a4 4 0 0 1 8 0v3"
                                        ></path>
                                    </svg>

                                </span>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="login-password-toggle"
                                    id="toggle-password"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                >
                                    Show
                                </button>

                            </div>

                        </div>


                        <!-- SUBMIT -->
                        <button
                            type="submit"
                            id="login-button"
                            class="login-submit-button"
                        >

                            <span id="login-button-text">
                                Log in
                            </span>

                            <span
                                id="login-button-arrow"
                                aria-hidden="true"
                            >
                                →
                            </span>

                        </button>

                    </form>


                    <!-- REGISTER LINK -->
                    <div class="login-register">

                        <p>
                            Don't have an account?

                            <a href="/computerproject/register">
                                Create an account
                            </a>
                        </p>

                    </div>


                    <div class="login-back">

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
    src="/computerproject/assets/js/login.js"
    defer
></script>

<?php

require 'partials/footer.php';

?>