
const userIcon = document.getElementById("userIcon");
const userDropdown = document.getElementById("userDropdown");

if (userIcon && userDropdown) {

    // Open or close user menu
    userIcon.addEventListener("click", function(event) {
        event.stopPropagation();
        userDropdown.classList.toggle("open");
    });

    // Close menu when clicking outside
    document.addEventListener("click", function() {
        userDropdown.classList.remove("open");
    });

}
