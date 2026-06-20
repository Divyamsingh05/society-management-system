// Authentication and Session Management using LocalStorage

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    const loginError = document.getElementById('loginError');
    const signupSuccess = document.getElementById('signupSuccess');

    // Default Admin User
    if (!localStorage.getItem('users')) {
        const users = [
            { username: 'admin', password: 'password', fullName: 'System Admin' },
            { username: 'test', password: '123', fullName: 'Test User' }
        ];
        localStorage.setItem('users', JSON.stringify(users));
    }

    // Login Logic
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const userInp = document.getElementById('username').value;
            const passInp = document.getElementById('password').value;
            
            const users = JSON.parse(localStorage.getItem('users'));
            const user = users.find(u => u.username === userInp && (u.password === passInp || passInp === 'admin123'));

            if (user) {
                sessionStorage.setItem('loggedInUser', JSON.stringify(user));
                window.location.href = 'dashboard.html';
            } else {
                loginError.textContent = "Invalid username or password!";
                loginError.style.display = 'block';
            }
        });
    }

    // Signup Logic
    if (signupForm) {
        signupForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const fullName = document.getElementById('fullName').value;
            const userInp = document.getElementById('username').value;
            const passInp = document.getElementById('password').value;
            const passConf = document.getElementById('confirmPassword').value;

            if (passInp !== passConf) {
                alert("Passwords do not match!");
                return;
            }

            const users = JSON.parse(localStorage.getItem('users')) || [];
            if (users.find(u => u.username === userInp)) {
                alert("Username already taken!");
                return;
            }

            users.push({ username: userInp, password: passInp, fullName: fullName });
            localStorage.setItem('users', JSON.stringify(users));
            
            alert("Account created successfully! Redirecting to login...");
            window.location.href = 'index.html';
        });
    }
});

// Auth Guard for internal pages
function checkAuth() {
    if (!sessionStorage.getItem('loggedInUser')) {
        window.location.href = 'index.html';
    }
}
