document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("contactForm");
    const successBox = document.getElementById("successBox");

    if (form) {
        form.addEventListener("submit", () => {
            form.classList.add("d-none");
            successBox.classList.remove("d-none");
        });
    }
});
