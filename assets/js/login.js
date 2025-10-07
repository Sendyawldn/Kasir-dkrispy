(() => {
  "use strict";

  const forms = document.querySelectorAll(".needs-validation");

  Array.from(forms).forEach((form) => {
    form.addEventListener(
      "submit",
      (event) => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }

        form.classList.add("was-validated");
      },
      false
    );
  });
})();

document.addEventListener("DOMContentLoaded", function () {
  const themeToggle = document.querySelector(".bd-mode-toggle");
  const themeButtons = document.querySelectorAll("[data-bs-theme-value]");
  const activeTheme = localStorage.getItem("theme") || "auto";

  const setTheme = (theme) => {
    document.documentElement.setAttribute("data-bs-theme", theme);
    localStorage.setItem("theme", theme);

    themeButtons.forEach((button) => {
      button.classList.remove("active");
      button.setAttribute("aria-pressed", "false");
    });

    const activeButton = document.querySelector(
      `[data-bs-theme-value="${theme}"]`
    );
    if (activeButton) {
      activeButton.classList.add("active");
      activeButton.setAttribute("aria-pressed", "true");
    }
  };

  // Set initial theme
  setTheme(activeTheme);

  // Handle theme change
  themeButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const selectedTheme = button.getAttribute("data-bs-theme-value");
      setTheme(selectedTheme);
    });
  });
});

function togglePassword() {
  var passwordField = document.getElementById("floatingPassword");
  var toggleIcon = document.getElementById("toggleIcon");

  if (passwordField.type == "password") {
    passwordField.type = "text";
    toggleIcon.classList.remove("bi-eye");
    toggleIcon.classList.add("bi-eye-slash");
  } else {
    passwordField.type = "password";
    toggleIcon.classList.remove("bi-eye-slash");
    toggleIcon.classList.add("bi-eye");
  }
}
