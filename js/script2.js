window.addEventListener("DOMContentLoaded", function () {
    const slider = document.getElementById("flashSaleSlider");

    function rotateProducts() {
        const firstItem = slider.querySelector(".product-card");
        if (firstItem) {
            slider.appendChild(firstItem); // Đưa SP1 xuống cuối
        }
    }

    setInterval(rotateProducts, 3000); // Mỗi 3 giây thay vị trí
});

const signUpButton = document.getElementById('signUp');
const signInButton = document.getElementById('signIn');
const container = document.getElementById('container');

signUpButton.addEventListener('click', () => {
    container.classList.add('right-panel-active');
});

signInButton.addEventListener('click', () => {
    container.classList.remove('right-panel-active');
});
document.addEventListener("DOMContentLoaded", function() {
    let chatButton = document.getElementById("chat-button");
    let chatBox = document.getElementById("chat-box");
    let closeChat = document.getElementById("close-chat");

    chatButton.addEventListener("click", function() {
        if (chatBox.style.display === "none" || chatBox.style.display === "") {
            chatBox.style.display = "block";
        } else {
            chatBox.style.display = "none";
        }
    });

    closeChat.addEventListener("click", function() {
        chatBox.style.display = "none";
    });
});
