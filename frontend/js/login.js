/* ==========================================================================
   Read2Recall – User Login Script (Module 1)
   Submits login credentials to backend/auth/login.php and handles redirects
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("loginForm");
    const submitBtn = document.getElementById("submitBtn");
    const formAlert = document.getElementById("formAlert");

    if (!form) return;

    const fieldNames = ["email", "password"];

    /**
     * Clear previous alert and per-field validation messages.
     */
    function clearFeedback() {
        formAlert.className = "alert d-none";
        formAlert.textContent = "";

        fieldNames.forEach((name) => {
            const input = document.getElementById(name);
            const errorBox = document.getElementById(`error-${name}`);
            if (input) input.classList.remove("is-invalid");
            if (errorBox) errorBox.textContent = "";
        });
    }

    /**
     * Display a top-level Bootstrap alert message.
     *
     * @param {"success" | "danger" | "info" | "warning"} type
     * @param {string} message
     */
    function showAlert(type, message) {
        formAlert.className = `alert alert-${type}`;
        formAlert.textContent = message;
    }

    /**
     * Display field-level error messages returned by the PHP backend.
     *
     * @param {Record<string, string>} errors
     */
    function showFieldErrors(errors) {
        Object.entries(errors).forEach(([field, message]) => {
            const input = document.getElementById(field);
            const errorBox = document.getElementById(`error-${field}`);
            if (input) input.classList.add("is-invalid");
            if (errorBox) errorBox.textContent = message;
        });
    }

    // Show status message when redirected after logout or unauthorized access
    const params = new URLSearchParams(window.location.search);
    if (params.get("logged_out") === "1") {
        showAlert("success", "You have been logged out safely.");
    } else if (params.get("auth_required") === "1") {
        showAlert("warning", "Please log in to access your dashboard.");
    }

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        clearFeedback();

        const originalBtnText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = "Logging In...";

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: "POST",
                body: formData,
                credentials: "same-origin",
            });

            const result = await response.json();

            if (response.ok && result.success) {
                showAlert("success", result.message || "Login successful!");
                window.location.href = result.redirect || "dashboard.php";
            } else {
                showAlert("danger", result.message || "Invalid email or password.");
                if (result.errors && typeof result.errors === "object") {
                    showFieldErrors(result.errors);
                }
            }
        } catch (error) {
            showAlert(
                "danger",
                "Could not reach the server. Make sure Apache and MySQL are running in XAMPP."
            );
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalBtnText;
        }
    });
});
