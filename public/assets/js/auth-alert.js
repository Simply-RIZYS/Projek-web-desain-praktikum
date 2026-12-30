if (document.querySelector('[data-clear-selected-model]')) {
    sessionStorage.removeItem('als_selected_model');
}

const alertMessages = Array.from(
    document.querySelectorAll('[data-flash-alert], [data-auth-alert]')
)
    .map((el) => el.textContent.trim())
    .filter((text) => text !== '');

if (alertMessages.length > 0) {
    const uniqueMessages = Array.from(new Set(alertMessages));
    window.alert(`ALS Brother\n\n${uniqueMessages.join('\n')}`);
}
