// Login Logic
const loginForm = document.getElementById('loginForm');

if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Simple demo check
        const user = document.getElementById('username').value;
        const pass = document.getElementById('password').value;

        if (user === "admin" && pass === "password") {
            // Save login state (for real apps use tokens)
            localStorage.setItem('isLoggedIn', 'true');
            window.location.href = "index.html";
        } else {
            alert("Invalid credentials. Hint: admin/password");
        }
    });
}

// Logout Logic (Call this function from your Sidebar Logout button)
function handleLogout() {
    // Clear the session
    localStorage.removeItem('isLoggedIn');
    // Redirect to login page
    window.location.href = "login.html";
}

// Add event listener to the logout button in the sidebar
document.addEventListener('DOMContentLoaded', () => {
    const logoutBtn = document.querySelector('.logout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            handleLogout();
        });
    }
});

// Function to handle logout
function handleLogout() {
    // 1. Clear the login state from the browser's memory
    localStorage.removeItem('isLoggedIn');
    
    // 2. Optional: Add a small delay for a smoother transition
    console.log("Logging out...");
    
    // 3. Redirect to the login page
    window.location.href = "login.html";
}

// Attach the event listener to the sidebar logout button
document.addEventListener('DOMContentLoaded', () => {
    const logoutBtn = document.querySelector('.logout');
    
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            // Prevent the default link behavior (jumping to the top of page)
            e.preventDefault();
            handleLogout();
        });
    }
});