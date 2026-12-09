function checkSession() {
    let userStr = localStorage.getItem("wedrentUser");
    let user = null;
    try {
        user = JSON.parse(userStr);
    } catch (e) {
        user = null;
    }

    if (!user || typeof user !== 'object' || !user.id) {
        console.warn("Invalid or missing session. Redirecting to login.");
        localStorage.removeItem("wedrentUser");

        // Find if we are in a subfolder or root
        const pathname = window.location.pathname;
        const isSub = pathname.includes('/login/') || pathname.includes('/js/');
        const loginPath = isSub ? "auth.html" : "login/auth.html";

        if (!pathname.includes("auth.html")) {
            window.location.href = loginPath;
        }
        return null;
    }
    return user;
}

// Global logout function
function logoutUser() {
    console.log("Logging out...");
    localStorage.removeItem("wedrentUser");
    const pathname = window.location.pathname;
    const loginPath = pathname.includes('/login/') ? "auth.html" : "login/auth.html";
    window.location.href = loginPath;
}

// Mobile menu toggle
function toggleMobileMenu() {
    const nav = document.querySelector(".nav-container");
    const toggle = document.querySelector(".mobile-menu-toggle");
    if (nav) {
        nav.classList.toggle("active");
        if (toggle) {
            toggle.innerText = nav.classList.contains("active") ? "✕" : "☰";
        }
    }
}

document.addEventListener("DOMContentLoaded", () => {
    // Check session on load
    const user = checkSession();

    // Bind logout buttons (by ID or Class)
    document.querySelectorAll("#logoutBtn, .logout").forEach(btn => {
        btn.addEventListener("click", (e) => {
            e.preventDefault();
            logoutUser();
        });
    });

    // Close mobile menu when a link is clicked
    document.querySelectorAll(".nav a").forEach(link => {
        link.addEventListener("click", () => {
            const nav = document.querySelector(".nav-container");
            const toggle = document.querySelector(".mobile-menu-toggle");
            if (nav && nav.classList.contains("active")) {
                nav.classList.remove("active");
                if (toggle) toggle.innerText = "☰";
            }
        });
    });
});
