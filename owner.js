function f() {
    if (document.getElementById("name").value === "hopeclothing" && document.getElementById("password").value === "admin123") {
        window.location.href = "adminpage.html";
        alert("Login Successfully");
    }
}
