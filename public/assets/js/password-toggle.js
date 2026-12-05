document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.getAttribute('aria-controls'));

        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(tampil));
        button.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        button.setAttribute('title', tampil ? 'Sembunyikan password' : 'Tampilkan password');
    });
});
