document.querySelectorAll('.menu-toggle').forEach(function (button) {
    button.addEventListener('click', function () {
        const open = button.getAttribute('aria-expanded') !== 'true';
        button.setAttribute('aria-expanded', String(open));
        document.getElementById('top-navigation').classList.toggle('is-open', open);
    });
});

document.querySelectorAll('[data-photo-input]').forEach(function (input) {
    const preview = document.querySelector('[data-photo-preview]');
    const feedback = document.querySelector('[data-photo-feedback]');
    let urls = [];
    function validateFiles() {
        const removed = document.querySelectorAll('input[name="remove_photos[]"]:checked').length;
        const available = 10 - Number(input.dataset.existingPhotos || 0) + removed;
        const files = Array.from(input.files);
        let message = '';
        if (files.length > available) {
            const avec_s = available > 1 ? 's' : '';
            message = 'Vous pouvez ajouter ' + available + ` photo${avec_s} supplémentaire${avec_s}.`;
        } else if (files.some(function (file) { return file.size > 5 * 1024 * 1024; })) {
            message = 'Chaque photo doit peser au maximum 5 Mo.';
        } else if (files.some(function (file) { return !['image/jpeg', 'image/png', 'image/webp'].includes(file.type); })) {
            message = 'Choisissez uniquement des photos JPG, PNG ou WEBP.';
        }
        input.setCustomValidity(message);
        const avec_s = available > 1 ? 's' : '';
        feedback.textContent = message || (files.length ? files.length + ` photo${avec_s} sélectionnée${avec_s}. La première sera la couverture.` : 'Aucune photo sélectionnée.');
    }
    document.querySelectorAll('input[name="remove_photos[]"]').forEach(function (checkbox) {
        checkbox.addEventListener('change', validateFiles);
    });
    input.addEventListener('change', function () {
        urls.forEach(function (url) { URL.revokeObjectURL(url); });
        urls = [];
        preview.replaceChildren();
        const files = Array.from(input.files);
        validateFiles();
        files.forEach(function (file) {
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return;
            const figure = document.createElement('figure');
            const img = document.createElement('img');
            const caption = document.createElement('figcaption');
            const url = URL.createObjectURL(file);
            urls.push(url);
            img.src = url;
            img.alt = file.name;
            caption.textContent = file.name;
            figure.append(img, caption);
            preview.append(figure);
        });
    });
});

let failedForm = null;
let failedButton = null;

document.querySelectorAll('form[method="post" i]').forEach(function (form) {
    form.addEventListener('submit', async function (event) {
        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }
        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
            event.preventDefault();
            return;
        }
        if (event.defaultPrevented) return;

        event.preventDefault();
        const message = document.getElementById('erreur-reseau');
        failedForm = form;
        failedButton = event.submitter;
        if (!navigator.onLine) {
            message.hidden = false;
            return;
        }
        message.hidden = true;
        if (!form.dataset.requestToken) {
            const bytes = crypto.getRandomValues(new Uint8Array(16));
            form.dataset.requestToken = Array.from(bytes, function (value) {
                return value.toString(16).padStart(2, '0');
            }).join('');
        }
        const data = new FormData(form);
        if (event.submitter && event.submitter.name) {
            data.append(event.submitter.name, event.submitter.value);
        }
        form.dataset.submitting = 'true';
        form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]').forEach(function (button) {
            if (!button.disabled) {
                button.disabled = true;
                button.dataset.submitLocked = 'true';
            }
        });
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                headers: { 'X-Request-Token': form.dataset.requestToken }
            });
            const content = await response.text();
            failedForm = null;
            failedButton = null;
            if (response.redirected) {
                window.location.href = response.url;
            } else {
                document.open();
                document.write(content);
                document.close();
            }
        } catch (error) {
            message.hidden = false;
            delete form.dataset.submitting;
            form.querySelectorAll('[data-submit-locked]').forEach(function (button) {
                button.disabled = false;
                delete button.dataset.submitLocked;
            });
        }
    });
});

window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-submitting]').forEach(function (form) {
        delete form.dataset.submitting;
    });
    document.querySelectorAll('[data-submit-locked]').forEach(function (button) {
        button.disabled = false;
        delete button.dataset.submitLocked;
    });
});

window.addEventListener('offline', function () {
    document.getElementById('erreur-reseau').hidden = false;
});
window.addEventListener('online', function () {
    document.getElementById('erreur-reseau').hidden = !failedForm;
});
if (!navigator.onLine) {
    document.getElementById('erreur-reseau').hidden = false;
}

document.getElementById('retry-request').addEventListener('click', function () {
    if (failedForm) {
        failedForm.requestSubmit(failedButton || undefined);
    } else {
        document.getElementById('erreur-reseau').hidden = navigator.onLine;
    }
});
