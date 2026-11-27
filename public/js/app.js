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

    const formatPhone = (value) => {
        let digits = value.replace(/\D/g, '');

        if (digits === '') {
            return '';
        }

        if (digits[0] === '8') {
            digits = '7' + digits.slice(1);
        } else if (digits[0] !== '7') {
            digits = '7' + digits;
        }

        digits = digits.slice(0, 11);

        let result = '+7';

        if (digits.length > 1) result += ' (' + digits.slice(1, 4);
        if (digits.length > 4) result += ') ' + digits.slice(4, 7);
        if (digits.length > 7) result += '-' + digits.slice(7, 9);
        if (digits.length > 9) result += '-' + digits.slice(9, 11);

        return result;
    };

    document.querySelectorAll('[data-phone-mask]').forEach((input) => {
        input.value = formatPhone(input.value);
        input.addEventListener('input', () => {
            input.value = formatPhone(input.value);
        });
    });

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
