function validateForm() {
    var firstName = document.getElementById("First Name").value;
    var lastName = document.getElementById("Last Name").value;
    var email = document.getElementById("Email").value;
    var phoneNumber = document.getElementById("Phone Number").value;
    var password = document.getElementById("New Password").value;
    var confirmPassword = document.getElementById("Comfirm Password").value;

    if (firstName == "" || lastName == "" || email == "" || phoneNumber == "" || password == "" || confirmPassword == "") {
        alert("Please fill in all fields.");
        return false;
    }

    if (password !== confirmPassword) {
        alert("Passwords do not match.");
        return false;
    }

    return true; 
}

document.querySelector("form").addEventListener("submit", function(event) {
    if (!validateForm()) {
        event.preventDefault(); 
    }
});

function validateForm() {
    var newPassword = document.getElementById("New Password").value;
    var confirmPassword = document.getElementById("Confirm Password").value;

    if (newPassword != confirmPassword) {
        alert("Passwords do not match");
        return false;
    }
    return true;
}