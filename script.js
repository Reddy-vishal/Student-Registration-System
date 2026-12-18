
$(document).ready(function () {

    // Smooth form appearance
    $("form").hide().fadeIn(700);

    // Button hover effect
    $("button").hover(
        function () {
            $(this).css("letter-spacing", "1px");
        },
        function () {
            $(this).css("letter-spacing", "0px");
        }
    );

    // Mobile number validation
    $("#registrationForm").on("submit", function (event) {
        let mobile = $("input[name='mobile']").val();

        if (!/^[0-9]{10}$/.test(mobile)) {
            alert("Please enter a valid 10-digit mobile number.");
            event.preventDefault();
        }
    });

});
