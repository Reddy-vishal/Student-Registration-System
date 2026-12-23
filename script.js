$(document).ready(function () {

    // Fade-in effect when the page loads
    $(".container").hide().fadeIn(800);

    // Highlight input fields when focused
    $("input, select, textarea").focus(function () {
        $(this).css("background-color", "#eef6ff");
    });

    $("input, select, textarea").blur(function () {
        $(this).css("background-color", "#f8fafc");
    });

    // Allow only numbers in mobile number field
    $("input[name='mobile']").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });

    // Confirmation before submitting
    $("#registrationForm").on("submit", function (event) {

        let mobile = $("input[name='mobile']").val();

        if (!/^[0-9]{10}$/.test(mobile)) {
            event.preventDefault();
            alert("Please enter a valid 10-digit mobile number.");
            return;
        }

        if (!confirm("Are you sure you want to submit your registration?")) {
            event.preventDefault();
        }
    });

    // Clear form button
    $("#registrationForm").on("reset", function () {
        setTimeout(function () {
            alert("All form fields have been cleared!");
        }, 0);
    });

});
