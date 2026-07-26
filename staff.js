const form = document.getElementById("staffForm");

form.addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(form);

    const password = document.getElementById("password").value;
    const confirm = document.getElementById("confirm").value;

    if(password !== confirm){
        alert("Passwords do not match");
        return;
    }

    fetch("add staff.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        window.location.reload();
    })
    .catch(err => console.log(err));
});