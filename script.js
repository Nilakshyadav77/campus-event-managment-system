// script.js
// basic client side validation for registration form

function validateForm() {
    var name = document.forms["regForm"]["student_name"].value;
    var roll = document.forms["regForm"]["roll_no"].value;
    var phone = document.forms["regForm"]["phone"].value;

    if (name.trim() == "") {
        alert("Please enter your name");
        return false;
    }

    if (roll.trim() == "") {
        alert("Please enter your roll number");
        return false;
    }

    if (phone.length != 10 || isNaN(phone)) {
        alert("Phone number must be 10 digits");
        return false;
    }

    return true; // form will submit
}

// simple confirm before deleting registration (used in admin panel)
function confirmDelete() {
    return confirm("Are you sure you want to delete this registration?");
}
