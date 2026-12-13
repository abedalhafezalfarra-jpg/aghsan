$(document).ready(function () {
  let emailError = false;
  let passwordError = false;
  let confirmPasswordError = false;

  $("#passcheck").hide();
  $("#conpasscheck").hide();

  function validateEmail() {
    const emailEl = document.getElementById("email");
    if (!emailEl) {
      emailError = true;
      return true;
    }

    const regex = /^([_\-\.0-9a-zA-Z]+)@([_\-\.0-9a-zA-Z]+)\.([a-zA-Z]){2,7}$/;
    const value = emailEl.value.trim();

    if (regex.test(value)) {
      emailEl.classList.remove("is-invalid");
      emailError = true;
      return true;
    } else {
      emailEl.classList.add("is-invalid");
      emailError = false;
      return false;
    }
  }

  function validatePassword() {
    const passwordInput = $("#password");
    if (!passwordInput.length) {
      passwordError = true;
      return true;
    }

    const passwordValue = passwordInput.val() || "";
    if (passwordValue.length === 0) {
      $("#passcheck").show().html("**Password is required").css("color", "red");
      passwordError = false;
      return false;
    }

    if (passwordValue.length < 3 || passwordValue.length > 10) {
      $("#passcheck")
        .show()
        .html("**length of your password must be between 3 and 10")
        .css("color", "red");
      passwordError = false;
      return false;
    }

    $("#passcheck").hide();
    passwordError = true;
    return true;
  }

  function validateConfirmPassword() {
    const confirmInput = $("#conpassword");
    if (!confirmInput.length) {
      confirmPasswordError = true;
      return true;
    }

    const confirmPasswordValue = confirmInput.val() || "";
    const passwordValue = $("#password").val() || "";

    if (confirmPasswordValue === "" || passwordValue !== confirmPasswordValue) {
      $("#conpasscheck")
        .show()
        .html("**Password didn't Match")
        .css("color", "red");
      confirmPasswordError = false;
      return false;
    }

    $("#conpasscheck").hide();
    confirmPasswordError = true;
    return true;
  }

  $("#email").on("blur keyup", function () {
    validateEmail();
  });

  $("#password").on("keyup blur", function () {
    validatePassword();
    if ($("#conpassword").val()) {
      validateConfirmPassword();
    }
  });

  $("#conpassword").on("keyup blur", function () {
    validateConfirmPassword();
  });

  $("#login").on("click", function (e) {
    const isEmailValid = validateEmail();
    const isPasswordValid = validatePassword();
    const isConfirmValid = validateConfirmPassword();

    if (isEmailValid && isPasswordValid && isConfirmValid && emailError && passwordError && confirmPasswordError) {
      return true;
    }

    e.preventDefault();
    return false;
  });
});