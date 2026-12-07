
$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        let name = $("input[name='fullname']").val().trim();
        let mobile = $("input[name='mobile']").val().trim();

        if (name.length < 3) {
            alert("Please enter a valid full name.");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(mobile)) {
            alert("Please enter a valid 10-digit mobile number.");
            event.preventDefault();
            return;
        }

        alert("Form validated successfully! Submitting your registration.");

    });

});
