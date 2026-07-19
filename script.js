// ===============================
// Confirm Logout
// ===============================
function confirmLogout() {
    return confirm("Are you sure you want to logout?");
}

// ===============================
// Confirm Delete Item
// ===============================
function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
}

// ===============================
// Form Validation
// ===============================
function validateRegister() {

    let name = document.getElementById("fullname").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;
    let password = document.getElementById("password").value;

    if(name==""){
        alert("Please enter your full name.");
        return false;
    }

    if(email==""){
        alert("Please enter your email.");
        return false;
    }

    if(phone.length!=10){
        alert("Phone number must contain 10 digits.");
        return false;
    }

    if(password.length<5){
        alert("Password should contain at least 5 characters.");
        return false;
    }

    return true;
}

// ===============================
// Contact Form Validation
// ===============================
function validateContact(){

    let subject=document.getElementById("subject").value;
    let message=document.getElementById("message").value;

    if(subject==""){
        alert("Enter subject.");
        return false;
    }

    if(message==""){
        alert("Enter message.");
        return false;
    }

    return true;
}