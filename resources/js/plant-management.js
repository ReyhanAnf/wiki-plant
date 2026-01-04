import axios from 'axios';
window.axios = axios;

document.addEventListener('DOMContentLoaded', function () {

    // --- Global Setup ---
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfTokenMeta) {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfTokenMeta.getAttribute('content');
    } else {
        console.warn('CSRF meta tag not found. AJAX POST/PUT/DELETE requests will fail.');
    }
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

    // --- Cache DOM Elements ---
    const logModalEl = document.getElementById('logModal');
    const logForm = document.getElementById('log-form');
    const tableBody = document.getElementById('plant-table-body');

    if (!logModalEl) return; // Stop if log modal is not found

    const logModal = new bootstrap.Modal(logModalEl);



    // --- Event Handlers ---
    const showSwal = (type, message) => {
        Swal.fire({
            title: type === 'success' ? 'Sukses!' : 'Error!',
            text: message,
            icon: type,
            customClass: {
                confirmButton: 'btn btn-primary w-xs mt-2',
            },
            buttonsStyling: false
        });
    };

    // --- Event Handlers ---

    logForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const plantId = document.getElementById('log-plant-id').value;
        const url = `/plant-logs`;
        const formData = new FormData(logForm);
        formData.append('plant_id', plantId);

        axios.post(url, formData).then(({ data }) => {
            logModal.hide();
            showSwal('success', data.message);
        }).catch(error => {
            const errorMsg = error.response?.data?.message || 'Gagal menyimpan log.';
            showSwal('error', errorMsg);
        });
    });

    tableBody.addEventListener('click', (event) => {
        const { target } = event;
        const btnDelete = target.closest('.btn-delete');
        const btnLog = target.closest('.btn-log');

        if (btnDelete) {
            const id = btnDelete.dataset.id;
            Swal.fire({
                title: 'Anda Yakin?',
                text: "Data tanaman ini akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                    cancelButton: 'btn btn-light w-xs mt-2'
                },
                buttonsStyling: false,
                showCloseButton: true
            }).then(result => {
                if (result.isConfirmed) {
                    axios.delete(`/plants/${id}`).then((response) => {
                        document.getElementById(`plant-row-${id}`)?.remove();
                        showSwal('success', response.data.message || 'Data berhasil dihapus.');
                        // Refresh page if table becomes empty to show the default message
                        if (tableBody.children.length === 0) {
                            window.location.reload();
                        }
                    }).catch(() => showSwal('error', 'Gagal menghapus data.'));
                }
            });
        }

        if (btnLog) {
            const id = btnLog.dataset.id;
            logForm.reset();
            document.getElementById('log-plant-id').value = id;
            logModal.show();
        }
    });


    logModalEl.addEventListener('hidden.bs.modal', () => logForm.reset());

    // --- User Adoption Logic ---
    tableBody.addEventListener('click', (event) => {
        const btnAdopt = event.target.closest('.btn-adopt');
        if (btnAdopt) {
            const id = btnAdopt.dataset.id;
            const name = btnAdopt.dataset.name;

            // Optional: Ask for nickname
            Swal.fire({
                title: 'Adopsi Tanaman',
                text: `Ingin mengadopsi ${name}?`,
                input: 'text',
                inputPlaceholder: 'Beri nama panggilan (opsional)',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'btn btn-emerald-500 w-xs me-2 mt-2 bg-emerald-500 text-white',
                    cancelButton: 'btn btn-light w-xs mt-2'
                },
                buttonsStyling: false,
                showCloseButton: true
            }).then((result) => {
                if (result.isConfirmed) {
                    const nickname = result.value;
                    axios.post('/garden/adopt', {
                        plant_id: id,
                        nickname: nickname
                    }).then(({ data }) => {
                        if (data.success) {
                            showSwal('success', 'Tanaman berhasil ditambahkan ke kebunmu!');
                            // Disable button or change text
                            btnAdopt.disabled = true;
                            btnAdopt.innerHTML = '<i class="ri-check-line mr-1"></i> Tersimpan';
                            btnAdopt.classList.remove('btn-emerald-500', 'bg-emerald-500');
                            btnAdopt.classList.add('btn-secondary');
                        } else {
                            showSwal('error', data.message);
                        }
                    }).catch(error => {
                        const errorMsg = error.response?.data?.message || 'Gagal mengadopsi tanaman.';
                        showSwal('error', errorMsg);
                    });
                }
            });
        }
    });

});
