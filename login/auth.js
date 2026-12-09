// Detect if we are inside the 'login' subfolder
const isSubfolder = window.location.pathname.includes('/login/');
const backendPath = isSubfolder ? "../backend/" : "backend/";

function showLogin() {
  const loginForm = document.getElementById("loginForm");
  const signupForm = document.getElementById("signupForm");
  if (!loginForm || !signupForm) return;

  loginForm.classList.add("active");
  signupForm.classList.remove("active");

  const tabs = document.querySelectorAll(".tab");
  if (tabs.length >= 2) {
    tabs[0].classList.add("active");
    tabs[1].classList.remove("active");
  }
}

function showSignup() {
  const loginForm = document.getElementById("loginForm");
  const signupForm = document.getElementById("signupForm");
  if (!loginForm || !signupForm) return;

  signupForm.classList.add("active");
  loginForm.classList.remove("active");

  const tabs = document.querySelectorAll(".tab");
  if (tabs.length >= 2) {
    tabs[1].classList.add("active");
    tabs[0].classList.remove("active");
  }
}

// DIRECT LOGIN (No OTP)
function performLogin() {
  const email = document.getElementById("loginEmail").value;
  const pass = document.getElementById("loginPass").value;

  if (!email || !pass) {
    alert("Please enter email and password");
    return;
  }

  const loginData = new FormData();
  loginData.append("email", email);
  loginData.append("password", pass);

  const loginBtn = document.getElementById("loginBtn");
  loginBtn.innerText = "Signing in...";
  loginBtn.disabled = true;

  fetch(backendPath + "login.php", {
    method: "POST",
    body: loginData
  })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
        localStorage.setItem("wedrentUser", JSON.stringify(data.user));
        window.location.href = isSubfolder ? "../index.html" : "index.html";
      } else {
        alert(data.message || "Invalid login credentials");
        loginBtn.innerText = "Login";
        loginBtn.disabled = false;
      }
    })
    .catch(err => {
      console.error("Login Error:", err);
      alert("An error occurred during login.");
      loginBtn.innerText = "Login";
      loginBtn.disabled = false;
    });
}

// DIRECT SIGNUP (No OTP)
function performSignup() {
  const name = document.getElementById("signupName").value;
  const phone = document.getElementById("signupPhone").value;
  const email = document.getElementById("signupEmail").value;
  const pass = document.getElementById("signupPass").value;
  const role = document.getElementById("signupRole").value;

  if (!name || !phone || !email || !pass || !role) {
    alert("Please fill all fields");
    return;
  }

  const signupData = new FormData();
  signupData.append("name", name);
  signupData.append("phone", phone);
  signupData.append("email", email);
  signupData.append("password", pass);
  signupData.append("role", role);

  const signupBtn = document.getElementById("signupBtn");
  signupBtn.innerText = "Creating account...";
  signupBtn.disabled = true;

  fetch(backendPath + "register.php", {
    method: "POST",
    body: signupData
  })
    .then(res => res.text())
    .then(data => {
      if (data.trim() === "success") {
        alert("Account created successfully. Please login.");
        showLogin();
      } else {
        alert("Signup failed: " + data);
        signupBtn.innerText = "Sign Up";
        signupBtn.disabled = false;
      }
    })
    .catch(err => {
      console.error("Signup Error:", err);
      alert("An error occurred during signup.");
      signupBtn.innerText = "Sign Up";
      signupBtn.disabled = false;
    });
}





