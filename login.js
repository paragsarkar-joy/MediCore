const loginForm = document.getElementById("loginForm");
loginForm.addEventListener("submit", async function (event) {
    event.preventDefault();
    const message = document.getElementById("loginMessage");
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || password.length < 8) {
        message.style.color = "red";
        message.textContent = "Enter a valid email and a password of at least 8 characters.";
        return;
    }
    try {
        const response = await fetch("backend/login.php", {
            method: "POST", headers: {"Content-Type":"application/json"},
            body: JSON.stringify({email, password, remember: document.getElementById("remember").checked}), credentials: "same-origin"
        });
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || "Login failed.");
        message.style.color = "green";
        message.textContent = result.message;
        const destinations = {admin:"admin-dashboard.html", doctor:"doctor-dashboard.html",
            receptionist:"receptionist-dashboard.html", patient:"dashboard.php"};
        window.location.href = destinations[result.role] || "dashboard.php";
    } catch (error) {
        message.style.color = "red";
        message.textContent = error.message || "Could not connect to the server.";
    }
});

// Message after a successful registration
if (new URLSearchParams(window.location.search).has("registered")) {
    const message = document.getElementById("loginMessage");
    message.style.color = "green";
    message.textContent = "Registration successful. Please log in.";
}
