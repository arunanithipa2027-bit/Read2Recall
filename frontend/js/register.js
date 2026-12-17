/* ==========================================================================
   Read2Recall – User Registration Script (Module 1)
   Submits registration data to backend/auth/register.php and displays feedback
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("registerForm");
    const submitBtn = document.getElementById("submitBtn");
    const formAlert = document.getElementById("formAlert");

    if (!form) return;

    const fieldNames = ["full_name", "email", "password", "confirm_password"];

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
     * @param {"success" | "danger"} type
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

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        clearFeedback();

        const originalBtnText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = "Creating Account...";

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: "POST",
                body: formData,
            });

            const result = await response.json();

            if (response.ok && result.success) {
                showAlert("success", result.message || "Registration successful!");
                form.reset();
            } else {
                showAlert("danger", result.message || "Registration failed. Please check your details.");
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
