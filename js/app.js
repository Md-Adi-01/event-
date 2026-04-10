function register() {
  const name = document.getElementById("name").value;
  const email = document.getElementById("email").value;
  const password = document.getElementById("password").value;
  const role = document.getElementById("role").value;

  // Simple validation
  if (!name || !email || !password) {
    alert("Please fill all fields");
    return;
  }

  fetch("register.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `name=${name}&email=${email}&password=${password}&role=${role}`
  })
  .then(res => res.text())
  .then(data => {
    alert(data);

    if (data.includes("Registered")) {
      window.location.href = "login.html";
    }
  })
  .catch(err => {
    alert("Error connecting to server");
    console.error(err);
  });
}