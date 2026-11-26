document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');

    if (password && confirmation) {
        const check = () => {
            confirmation.setCustomValidity(
                confirmation.value !== '' && confirmation.value !== password.value
                    ? 'Пароли не совпадают'
                    : ''
            );
        };

        password.addEventListener('input', check);
        confirmation.addEventListener('input', check);
    }

    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);

            if (!input) {
                return;
            }

            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            button.textContent = visible ? 'Показать' : 'Скрыть';
            button.setAttribute('aria-pressed', String(!visible));
        });
    });
});
