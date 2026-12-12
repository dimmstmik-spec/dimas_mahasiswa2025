/**
 * Sistem Konfirmasi Penghapusan Data (BAB 7).
 * Mendukung Modal Konfirmasi UI (default) maupun confirm() bawaan browser.
 */

const modal = document.getElementById('confirmModal');
const modalIcon = document.getElementById('modalIcon');
const modalTitle = document.getElementById('modalTitle');
const modalDescription = document.getElementById('modalDescription');
const modalConfirmBtn = document.getElementById('modalConfirmBtn');
const modalCancelBtn = document.getElementById('modalCancelBtn');
const useNativeCheckbox = document.getElementById('useNativeConfirm');

function buildConfirmationCopy(triggerEl) {
    const mode = triggerEl.dataset.mode || 'hard';
    const nama = triggerEl.dataset.nama || 'mahasiswa ini';
    const nim = triggerEl.dataset.nim ? ` (${triggerEl.dataset.nim})` : '';

    if (mode === 'soft') {
        return {
            title: 'Konfirmasi Soft Delete (Arsip)',
            message: `Apakah Anda yakin ingin mengarsipkan data ${nama}${nim}? Data masih tersimpan di database (status_aktif = 0) dan dapat dipulihkan.`,
            confirmText: 'Ya, Arsipkan',
            btnClass: 'btn btn-warning',
            isSoft: true,
        };
    }

    return {
        title: 'Konfirmasi Hard Delete (Permanen)',
        message: `Apakah Anda yakin ingin menghapus data ${nama}${nim} secara permanen? Tindakan ini tidak dapat dibatalkan!`,
        confirmText: 'Ya, Hapus Permanen',
        btnClass: 'btn btn-danger',
        isSoft: false,
    };
}

function openConfirmModal(triggerEl) {
    const copy = buildConfirmationCopy(triggerEl);

    modalTitle.textContent = copy.title;
    modalDescription.textContent = copy.message;
    modalConfirmBtn.href = triggerEl.getAttribute('href');
    modalConfirmBtn.textContent = copy.confirmText;
    modalConfirmBtn.className = copy.btnClass;
    modalIcon.classList.toggle('is-soft', copy.isSoft);

    modal.hidden = false;
    modal.setAttribute('aria-hidden', 'false');
    modalCancelBtn.focus();
}

function closeConfirmModal() {
    modal.hidden = true;
    modal.setAttribute('aria-hidden', 'true');
}

/**
 * Dipanggil oleh atribut onclick="return confirmDelete(this);" pada tombol Hapus.
 */
function confirmDelete(triggerEl) {
    if (!triggerEl) {
        return false;
    }

    if (useNativeCheckbox && useNativeCheckbox.checked) {
        const copy = buildConfirmationCopy(triggerEl);
        return window.confirm(copy.message);
    }

    openConfirmModal(triggerEl);
    return false;
}

if (modalCancelBtn && modal) {
    modalCancelBtn.addEventListener('click', closeConfirmModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeConfirmModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) {
            closeConfirmModal();
        }
    });
}
