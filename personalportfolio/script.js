const signBtn = document.querySelector(".signin-btn");

if (signBtn) {
    signBtn.addEventListener("click", () => {
        window.location.href = "admin/index.php";
    });
}
