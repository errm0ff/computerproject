 </div> <!-- /.site-content -->

    <footer class="site-footer">
        <div class="site-footer-inner">

            <div class="site-footer-main">

                <!-- BRAND -->
                <div class="footer-brand-column">

                    <a href="/computerproject/jobs"
                       class="site-brand footer-brand">

                        <span class="site-brand-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="7" width="18" height="14"
                                      rx="2" stroke="currentColor"
                                      stroke-width="1.8"/>
                                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                                      stroke="currentColor"
                                      stroke-width="1.8"/>
                                <path d="M3 13h18M10 13v2h4v-2"
                                      stroke="currentColor"
                                      stroke-width="1.8"/>
                            </svg>
                        </span>

                        <span class="site-brand-name">
                            Job<span>Portal</span><span class="brand-dot">.</span>
                        </span>
                    </a>

                    <p class="footer-description">
                        Connecting talented people with great opportunities.
                        Discover jobs, explore possibilities and take the
                        next step in your career.
                    </p>

                    <span class="footer-location">
                        United Kingdom
                    </span>

                </div>

                <!-- JOB SEEKERS -->
                <div class="footer-links-column">
                    <h3>For Job Seekers</h3>

                    <ul>
                        <li>
                            <a href="/computerproject/jobs">
                                Browse Jobs
                            </a>
                        </li>

                        <?php if (
                            !empty($_SESSION['user_id'])
                            && (int) ($_SESSION['user_privilege'] ?? 0) === 1
                        ): ?>
                            <li>
                                <a href="/computerproject/applications">
                                    My Applications
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (empty($_SESSION['user_id'])): ?>
                            <li>
                                <a href="/computerproject/register">
                                    Create an Account
                                </a>
                            </li>
                            <li>
                                <a href="/computerproject/auth/login">
                                    Log in
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- EMPLOYERS -->
                <div class="footer-links-column">
                    <h3>For Employers</h3>

                    <ul>
                        <?php if (
                            !empty($_SESSION['user_id'])
                            && (int) ($_SESSION['user_privilege'] ?? 0) === 2
                        ): ?>
                            <li>
                                <a href="/computerproject/employer">
                                    Employer Dashboard
                                </a>
                            </li>
                        <?php endif; ?>

                        <li>
                            <a href="/computerproject/contact">
                                Contact Us
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- COMPANY -->
                <div class="footer-links-column">
                    <h3>Company</h3>

                    <ul>
                        <li>
                            <a href="/computerproject/about">
                                About Us
                            </a>
                        </li>
                        <li>
                            <a href="/computerproject/contact">
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="site-footer-bottom">
                <p>
                    &copy; <?= date('Y') ?> Job Portal.
                    All rights reserved.
                </p>

                <span>
                    Built for your next opportunity.
                </span>
            </div>

        </div>
    </footer>

</div> <!-- /.site-shell -->

<script src="/computerproject/assets/js/bootstrap.bundle.min.js"></script>
<script src="/computerproject/assets/js/layout.js" defer></script>
<script src="/computerproject/assets/js/jobs.js" defer></script>
</body>
</html>