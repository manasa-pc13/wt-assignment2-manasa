$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        const form = this;

        const email = $("#email").val().trim();
        const phone = $("#phone").val().trim();

        // Remove spaces, brackets and hyphens
        const cleanPhone = phone.replace(/[\s().-]/g, "");

        let error = "";

        // Required field validation
        if (!form.checkValidity()) {

            error = "Please complete all required fields correctly.";

        }

        // Gmail validation
        else if (
            !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ||
            !email.toLowerCase().endsWith("@gmail.com")
        ) {

            error = "Please enter a valid Gmail address.";

        }

        // International phone validation
         else if (!/^[6-9][0-9]{9}$/.test(phone)) {
    error = "Please enter a valid 10-digit Indian mobile number.";
}
        // Agreement validation
        else if (!$("#agree").is(":checked")) {

            error = "Please confirm that your information is correct.";

        }

        // Display errors
        if (error !== "") {

            event.preventDefault();

            $("#clientError").text(error);

            return false;

        }

        $("#clientError").text("");

        // Allow PHP to process the form
        return true;

    });

    // Clear error messages when user changes input
    $("input, select, textarea").on("input change", function () {

        $("#clientError").text("");

    });

});
