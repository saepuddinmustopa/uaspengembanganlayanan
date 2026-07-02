document.addEventListener("DOMContentLoaded", function () {
    const togglePassword = document.querySelector("#togglePassword");
    const passwordInput = document.querySelector("#password");
    const loginForm = document.querySelector("#loginForm");
    const loginBtn = document.querySelector(".btn-login");

    // 1. Interaktivitas Show/Hide Password
    togglePassword.addEventListener("click", function () {
        // Ambil tipe input saat ini
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);

        // Ubah ikon mata
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
    });

    // 2. Efek Loading Interaktif saat Submit Form
    loginForm.addEventListener("submit", function () {
        // Mengubah teks tombol menjadi loading state
        loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        loginBtn.style.opacity = "0.8";
        loginBtn.style.pointerEvents = "none";
    });
});
