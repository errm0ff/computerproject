document.addEventListener("DOMContentLoaded", () => {

    const API_URL = "/computerproject/api/auth/login";

    const form = document.getElementById("login-form");

    if (!form) {
        return;
    }

    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");

    const loginButton = document.getElementById("login-button");
    const buttonText = document.getElementById("login-button-text");
    const buttonArrow = document.getElementById("login-button-arrow");

    const messageElement = document.getElementById("login-message");
    const togglePassword = document.getElementById("toggle-password");

    let isSubmitting = false;

    /* ======================================================
       SHOW / HIDE PASSWORD
       ====================================================== */

    togglePassword.addEventListener("click", () => {

        const isVisible = passwordInput.type === "text";

        passwordInput.type = isVisible ? "password" : "text";

        togglePassword.textContent = isVisible ? "Show" : "Hide";

        togglePassword.setAttribute(
            "aria-label",
            isVisible ? "Show password" : "Hide password"
        );

        togglePassword.setAttribute(
            "aria-pressed",
            String(!isVisible)
        );
    });

    /* ======================================================
       UI HELPERS
       ====================================================== */

    function clearMessage() {
        messageElement.hidden = true;
        messageElement.textContent = "";

        messageElement.classList.remove(
            "is-error",
            "is-success"
        );
    }

    function showMessage(message, type = "error") {

        messageElement.textContent = message;

        messageElement.classList.remove(
            "is-error",
            "is-success"
        );

        messageElement.classList.add(
            type === "success" ? "is-success" : "is-error"
        );

        messageElement.hidden = false;
    }

    function setLoading(loading) {

        loginButton.disabled = loading;
        emailInput.disabled = loading;
        passwordInput.disabled = loading;
        togglePassword.disabled = loading;

        buttonText.textContent = loading
            ? "Logging in..."
            : "Log in";

        buttonArrow.hidden = loading;
    }

    emailInput.addEventListener("input", clearMessage);
    passwordInput.addEventListener("input", clearMessage);

    /* ======================================================
       LOGIN SUBMISSION
       ====================================================== */

    form.addEventListener("submit", async (event) => {

        event.preventDefault();

        if (isSubmitting) {
            return;
        }

        clearMessage();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const csrfElement = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (!csrfElement) {
            showMessage(
                "Security token is missing. Please refresh the page."
            );
            return;
        }

        const loginData = {
            email: emailInput.value.trim(),
            password: passwordInput.value
        };

        isSubmitting = true;
        setLoading(true);

        let redirecting = false;

        try {

            const response = await fetch(API_URL, {
                method: "POST",

                credentials: "same-origin",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-Token": csrfElement.content
                },

                body: JSON.stringify(loginData)
            });

            let result;

            try {
                result = await response.json();
            } catch {
                throw new Error(
                    "The server returned an invalid response."
                );
            }

            if (!response.ok || result.success !== true) {
                throw new Error(
                    typeof result.message === "string"
                        ? result.message
                        : "Login failed. Please check your details."
                );
            }

            showMessage(
                result.message || "Login successful. Redirecting...",
                "success"
            );

            // Only allow local application redirects.
            const fallback = "/computerproject/jobs";
            let redirect = fallback;

            if (typeof result.redirect === "string") {
                try {
                    const target = new URL(
                        result.redirect,
                        window.location.origin
                    );

                    if (
                        target.origin === window.location.origin &&
                        (
                            target.pathname === "/computerproject" ||
                            target.pathname.startsWith("/computerproject/")
                        )
                    ) {
                        redirect = target.href;
                    }
                } catch {
                    redirect = fallback;
                }
            }

            redirecting = true;
            window.location.assign(redirect);

        } catch (error) {

            console.error("Login API error:", error);

            showMessage(
                error.message ||
                "Unable to contact the server. Please try again."
            );

        } finally {

            if (!redirecting) {
                isSubmitting = false;
                setLoading(false);
            }
        }
    });
});