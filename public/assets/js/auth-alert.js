const authAlert = document.querySelector('[data-auth-alert]');

if (authAlert) {
    window.alert(authAlert.textContent.trim());
}
