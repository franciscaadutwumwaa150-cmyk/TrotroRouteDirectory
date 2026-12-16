// 1. Live search by stop name (list page)
const search = document.getElementById('search');

if (search) {
    search.addEventListener('input', () => {
        const term = search.value.trim().toLowerCase();
        let shown = 0;

        document.querySelectorAll('.route-card').forEach((card) => {
            let found = false;

            card.querySelectorAll('.stop').forEach((stop) => {
                const match = term !== '' && stop.textContent.toLowerCase().includes(term);
                stop.classList.toggle('match', match);
                if (match) {
                    found = true;
                }
            });

            card.hidden = term !== '' && !found;
            if (!card.hidden) {
                shown++;
            }
        });

        document.getElementById('result-count').textContent =
            term === '' ? '' : shown + ' route(s) found';
        document.getElementById('no-results').hidden = shown > 0;
    });
}

// Shows a list of error messages above the form button
function showErrors(messages) {
    const box = document.getElementById('js-errors');
    box.innerHTML = '';
    messages.forEach((message) => {
        const item = document.createElement('li');
        item.textContent = message;
        box.appendChild(item);
    });
    box.hidden = messages.length === 0;
}

// 2. Login form validation
const loginForm = document.getElementById('login-form');

if (loginForm) {
    loginForm.addEventListener('submit', (event) => {
        const messages = [];
        if (loginForm.username.value.trim() === '') {
            messages.push('Enter your username.');
        }
        if (loginForm.password.value === '') {
            messages.push('Enter your password.');
        }
        showErrors(messages);
        if (messages.length > 0) {
            event.preventDefault();
        }
    });
}

// 3. Route form validation
const routeForm = document.getElementById('route-form');

if (routeForm) {
    routeForm.addEventListener('submit', (event) => {
        const messages = [];

        if (routeForm.route_name.value.trim() === '') {
            messages.push('Route name is required.');
        }
        if (routeForm.station.value.trim() === '') {
            messages.push('Station is required.');
        }

        let filled = 0;
        routeForm.querySelectorAll('.stop-row').forEach((row, index) => {
            const name = row.querySelector('[name="stop_name[]"]').value.trim();
            const fare = row.querySelector('[name="fare[]"]').value;

            if (name === '' && fare === '') {
                return; // empty rows are ignored
            }
            filled++;
            if (name === '' || fare === '' || Number(fare) < 0) {
                messages.push('Row ' + (index + 1) + ' needs a stop name and a fare of 0 or more.');
            }
        });

        if (filled < 2) {
            messages.push('Add at least 2 stops.');
        }

        showErrors(messages);
        if (messages.length > 0) {
            event.preventDefault();
        }
    });
}