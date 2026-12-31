const form = document.querySelector('form');
const password = document.getElementById('password');
const confirmPassword = document.getElementById('confirm-password');

form.addEventListener('submit', function (event) {
    

    if (password.value !== confirmPassword.value) {
        event.preventDefault();
        alert('As palavras-passe não coincidem.');
        confirmPassword.focus();
    }
});
