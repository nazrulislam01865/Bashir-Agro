const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarClose = document.querySelector('[data-sidebar-close]');
const sidebar = document.querySelector('[data-sidebar]');
const overlay = document.querySelector('[data-sidebar-overlay]');

function closeSidebar() {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('open');
    document.body.style.overflow = '';
}

function openSidebar() {
    sidebar?.classList.add('open');
    overlay?.classList.add('open');
    if (window.innerWidth <= 1020) document.body.style.overflow = 'hidden';
}

sidebarToggle?.addEventListener('click', () => sidebar?.classList.contains('open') ? closeSidebar() : openSidebar());
sidebarClose?.addEventListener('click', closeSidebar);
overlay?.addEventListener('click', closeSidebar);
document.querySelectorAll('.admin-nav-link').forEach((link) => link.addEventListener('click', () => {
    if (window.innerWidth <= 1020) closeSidebar();
}));

const profileTrigger = document.querySelector('[data-profile-trigger]');
const profileMenu = document.querySelector('[data-profile-menu]');

function closeProfileMenu() {
    profileMenu?.classList.remove('open');
    profileTrigger?.setAttribute('aria-expanded', 'false');
}

profileTrigger?.addEventListener('click', (event) => {
    event.stopPropagation();
    const willOpen = !profileMenu?.classList.contains('open');
    profileMenu?.classList.toggle('open', willOpen);
    profileTrigger.setAttribute('aria-expanded', String(willOpen));
});
profileMenu?.addEventListener('click', (event) => event.stopPropagation());
document.addEventListener('click', closeProfileMenu);

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeSidebar();
        closeProfileMenu();
    }
});

window.addEventListener('resize', () => {
    if (window.innerWidth > 1020) closeSidebar();
});

document.querySelectorAll('[data-alert-close]').forEach((button) => {
    button.addEventListener('click', () => {
        const alert = button.closest('[data-alert]');
        alert?.classList.add('hide');
        window.setTimeout(() => alert?.remove(), 210);
    });
});

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm || 'Are you sure you want to continue?')) event.preventDefault();
    });
});

const pointsContainer = document.querySelector('[data-points-container]');

function reindexPoints() {
    pointsContainer?.querySelectorAll('.repeat-row').forEach((row, index) => {
        row.querySelectorAll('[name]').forEach((field) => {
            field.name = field.name.replace(/points\[\d+\]/, `points[${index}]`);
        });
    });
}

document.querySelector('[data-add-point]')?.addEventListener('click', () => {
    if (!pointsContainer) return;
    if (pointsContainer.children.length >= 8) {
        window.alert('You can add up to 8 key points.');
        return;
    }

    const index = pointsContainer.children.length;
    const row = document.createElement('div');
    row.className = 'repeat-row';
    row.innerHTML = `
        <input type="hidden" name="points[${index}][id]" value="">
        <div class="field grow"><label><span>Point text</span><em>Required</em></label><input name="points[${index}][text]" maxlength="240" required></div>
        <label class="toggle-control compact"><input type="checkbox" name="points[${index}][is_active]" value="1" checked><span class="toggle-track"><span></span></span><span class="toggle-copy"><b>Active</b></span></label>
        <button type="button" class="icon-btn danger" data-remove-point aria-label="Remove point">
            <svg class="admin-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 15H6L5 6M10 11v5M14 11v5"/></svg>
        </button>`;
    pointsContainer.appendChild(row);
    reindexPoints();
    row.querySelector('input[name*="[text]"]')?.focus();
});

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-remove-point]');
    if (!button) return;

    const rows = pointsContainer?.querySelectorAll('.repeat-row') ?? [];
    if (rows.length <= 1) {
        window.alert('At least one key point is required.');
        return;
    }

    button.closest('.repeat-row')?.remove();
    reindexPoints();
});

document.querySelectorAll('[data-image-field]').forEach((field) => {
    const input = field.querySelector('[data-image-input]');
    const dropzone = field.querySelector('.image-dropzone');
    const fileName = field.querySelector('[data-image-file-name]');
    const preview = field.querySelector('[data-image-preview]');
    const previewWrap = field.querySelector('[data-image-preview-wrap]');
    const previewNote = field.querySelector('[data-image-preview-note]');
    const allowedTypes = (input?.dataset.allowedTypes || 'image/jpeg,image/png,image/webp')
        .split(',')
        .map((type) => type.trim())
        .filter(Boolean);
    const allowedExtensions = (input?.dataset.allowedExtensions || 'jpg,jpeg,png,webp')
        .split(',')
        .map((extension) => extension.trim().toLowerCase())
        .filter(Boolean);

    const showFile = (file) => {
        if (!file) return;
        const extension = file.name.includes('.') ? file.name.split('.').pop().toLowerCase() : '';
        const typeAllowed = file.type ? allowedTypes.includes(file.type) : false;
        const extensionAllowed = allowedExtensions.includes(extension);

        if (!typeAllowed && !extensionAllowed) {
            window.alert(input?.dataset.typeMessage || 'Please select a valid image file.');
            if (input) input.value = '';
            return;
        }
        const maxKb = Number(input?.dataset.maxKb || 5120);
        if (file.size > maxKb * 1024) {
            window.alert(`The selected image is larger than ${(maxKb / 1024).toFixed(maxKb % 1024 === 0 ? 0 : 1)} MB.`);
            if (input) input.value = '';
            return;
        }

        if (fileName) fileName.textContent = file.name;
        const reader = new FileReader();
        reader.addEventListener('load', () => {
            if (preview) {
                preview.src = reader.result;
                preview.hidden = false;
            }
            previewWrap?.classList.add('has-image');
            if (previewNote) previewNote.textContent = 'This new image will be saved when you submit the form.';
        });
        reader.readAsDataURL(file);
    };

    input?.addEventListener('change', () => showFile(input.files?.[0]));
    ['dragenter', 'dragover'].forEach((type) => dropzone?.addEventListener(type, (event) => {
        event.preventDefault();
        dropzone.classList.add('dragging');
    }));
    dropzone?.addEventListener('dragleave', (event) => {
        event.preventDefault();
        dropzone.classList.remove('dragging');
    });
    dropzone?.addEventListener('drop', (event) => {
        event.preventDefault();
        dropzone.classList.remove('dragging');
        const file = event.dataTransfer?.files?.[0];
        if (!file || !input) return;
        try {
            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
        } catch (_) {
            // The preview still works in browsers that prevent programmatic FileList assignment.
        }
        showFile(file);
    });
});

const passwordInput = document.querySelector('[data-password-input]');
const passwordToggle = document.querySelector('[data-password-toggle]');
const capsLockHint = document.querySelector('[data-caps-lock]');

passwordToggle?.addEventListener('click', () => {
    if (!passwordInput) return;
    const show = passwordInput.type === 'password';
    passwordInput.type = show ? 'text' : 'password';
    passwordToggle.querySelector('span').textContent = show ? 'Hide' : 'Show';
    passwordToggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    passwordInput.focus();
});

passwordInput?.addEventListener('keyup', (event) => {
    capsLockHint?.classList.toggle('show', event.getModifierState?.('CapsLock') === true);
});
passwordInput?.addEventListener('blur', () => capsLockHint?.classList.remove('show'));
