let fullName = document.querySelector("#fullname");
let email = document.querySelector("#email");
let password = document.querySelector("#password");
let submit = document.querySelector("#submit");

let nameBox = document.querySelector(".name-box");
let emailBox = document.querySelector(".email-box");
let passwordBox = document.querySelector(".password-box");

submit.addEventListener("click", (e) => {
    let hasError = false;

    if (fullName.value.trim() === "") {
        nameBox.innerHTML = "Please enter your name";
        nameBox.style.color = "red";
        fullName.style.border = "1px solid red";
        nameBox.style.marginTop = "0px";
        hasError = true;
    } else {
        nameBox.innerHTML = "";
        fullName.style.border = "";
    }

    if (email.value.trim() === "") {
        emailBox.innerHTML = "Please enter your email";
        emailBox.style.color = "red";
        email.style.border = "1px solid red";
        hasError = true;
    } else {
        emailBox.innerHTML = "";
        email.style.border = "";
    }

    if (password.value.trim() === "") {
        passwordBox.innerHTML = "Please enter your password";
        passwordBox.style.color = "red";
        password.style.border = "1px solid red";
        hasError = true;
    } else {
        passwordBox.innerHTML = "";
        password.style.border = "";
    }

    // Prevent form submission if any error exists
    if (hasError) {
        e.preventDefault();
    }
});
