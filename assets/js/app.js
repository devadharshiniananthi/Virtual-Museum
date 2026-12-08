// ===== app.js - Custom JS for Virtual Museum =====

// Show alert message
function showMessage(msg) {
    alert(msg);
}

// Confirm before deleting
function confirmDelete() {
    return confirm("Are you sure you want to delete?");
}

// Live search for galleries or user lists
function liveSearch(inputId, resultId) {
    let input = document.getElementById(inputId);

    input.addEventListener("keyup", function () {
        let value = input.value.toLowerCase();
        let items = document.getElementById(resultId).children;

        for (let i = 0; i < items.length; i++) {
            let text = items[i].innerText.toLowerCase();
            items[i].style.display = text.includes(value) ? "" : "none";
        }
    });
}

// Preview image before upload
function previewImage(input, imgId) {
    const file = input.files[0];
    const reader = new FileReader();

    reader.onload = function (e) {
        document.getElementById(imgId).src = e.target.result;
    }

    if (file) {
        reader.readAsDataURL(file);
    }
}