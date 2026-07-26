const form = document.getElementById("loginForm");

form.addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(form);

    const username = formData.get("username").trim();
    const password = formData.get("password").trim();

    if(username === "" || password === ""){
        alert("Please fill in all fields");
        return;
    }

    if(password.length < 6){
        alert("Password must be at least 6 characters");
        return;
    }

    fetch("login.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {

        console.log("SERVER RESPONSE:", data);

        if(data === "user"){
            window.location.href = "dashboard.php";
        }

        else if(data === "admin"){
            window.location.href = "admin dashboard.php";
        }

        else{
            alert(data);
        }

    })
    .catch(err => {
        console.error("ERROR:", err);
    });
});