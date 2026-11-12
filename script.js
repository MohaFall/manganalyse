document.addEventListener("DOMContentLoaded", () => {
    const loginDiv = document.getElementById("login-div");
    const registerDiv = document.getElementById("register-div");
    const infoDiv = document.getElementById("info-div");

    const switchToRegister = document.getElementById("switch-to-register");
    const switchToLogin = document.getElementById("switch-to-login");

    switchToRegister.addEventListener("click", (e) => {
        e.preventDefault();
        loginDiv.style.display = "none";
        infoDiv.style.display = "block";
        registerDiv.style.display = "block";
    });

    switchToLogin.addEventListener("click", (e) => {
        e.preventDefault();
        loginDiv.style.display = "block";
        infoDiv.style.display = "block";
        registerDiv.style.display = "none";
    });
});
