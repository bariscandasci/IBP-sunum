function showClientError(message) {
    alert(message);
}

const registerForm = document.getElementById("registerForm");
if (registerForm) {
    registerForm.addEventListener("submit", function (e) {
        const fullName = registerForm.querySelector("input[name='full_name']").value.trim();
        const email = registerForm.querySelector("input[name='email']").value.trim();
        const password = registerForm.querySelector("input[name='password']").value;
        const confirmPassword = registerForm.querySelector("input[name='confirm_password']").value;

        if (fullName.length < 3) {
            e.preventDefault();
            showClientError("Full name must be at least 3 characters.");
            return;
        }
        if (!email.includes("@") || !email.includes(".")) {
            e.preventDefault();
            showClientError("Please enter a valid email.");
            return;
        }
        if (password.length < 6) {
            e.preventDefault();
            showClientError("Password must be at least 6 characters.");
            return;
        }
        if (password !== confirmPassword) {
            e.preventDefault();
            showClientError("Passwords do not match.");
        }
    });
}

const reservationForm = document.getElementById("reservationForm");
if (reservationForm) {
    reservationForm.addEventListener("submit", function (e) {
        const memberId = document.getElementById("selectedMemberId").value;
        const startTime = reservationForm.querySelector("input[name='start_time']").value;
        const endTime = reservationForm.querySelector("input[name='end_time']").value;

        if (!memberId) {
            e.preventDefault();
            showClientError("Please select a member from AJAX search results.");
            return;
        }
        if (startTime >= endTime) {
            e.preventDefault();
            showClientError("Start time must be earlier than end time.");
        }
    });
}
