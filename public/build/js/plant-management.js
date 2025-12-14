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
    const plantModalEl = document.getElementById('plantModal');
    const logModalEl = document.getElementById('logModal');
    const plantForm = document.getElementById('plant-form');
    const logForm = document.getElementById('log-form');
    const tableBody = document.getElementById('plant-table-body');
    
    if (!plantModalEl) return; // Stop if main modal is not found

    const plantModal = new bootstrap.Modal(plantModalEl);
    const logModal = new bootstrap.Modal(logModalEl);

    // --- Helper Functions ---
    const createTableRow = (plant) => {
        const isAdmin = true; // Assuming this script only runs for admins
        let adminActions = '';
        if (isAdmin) {
            adminActions = `
            <td>
                <div class="hstack gap-3 fs-15">
                    <a href="javascript:void(0);" class="link-secondary btn-log" data-id="${plant.id}" title="Catat Log"><i class="ri-history-line"></i></a>
                    <a href="/plants/${plant.id}/print" target="_blank" class="link-secondary" title="Cetak Label"><i class="ri-printer-line"></i></a>
                    <a href="javascript:void(0);" class="link-primary btn-edit" data-id="${plant.id}" title="Edit"><i class="ri-edit-2-line"></i></a>
                    <a href="javascript:void(0);" class="link-danger btn-delete" data-id="${plant.id}" title="Hapus"><i class="ri-delete-bin-5-line"></i></a>
                </div>
            </td>`;
        }
        return `
            <tr id="plant-row-${plant.id}">
                <td class="fw-medium name">${plant.name}</td>
                <td class="species">${plant.species || ''}</td>
                <td class="planted_at">${plant.formatted_planted_at}</td>
                ${adminActions}
            </tr>`;
    };

    const showSwal = (type, message) => {
        Swal.fire({
            title: type === 'success' ? 'Sukses!' : 'Error!',
            text: message,
            icon: type,
            confirmButtonClass: 'btn btn-primary w-xs mt-2',
            buttonsStyling: false
        });
    };

    // --- Event Handlers ---
    document.getElementById('btn-add-plant')?.addEventListener('click', () => {
        plantForm.reset();
        plantModalEl.querySelector('.modal-title').textContent = 'Tambah Tanaman';
        document.getElementById('form-method').value = 'POST';
        document.getElementById('plant-id').value = '';
        plantModal.show();
    });

    plantForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const id = document.getElementById('plant-id').value;
        const url = id ? `/plants/${id}` : '/plants';
        const formData = new FormData(plantForm);
        if (id) formData.append('_method', 'PUT');

        axios.post(url, formData).then(({ data }) => {
            const newRowHtml = createTableRow(data.plant);
            if (id) {
                document.getElementById(`plant-row-${id}`).outerHTML = newRowHtml;
            } else {
                document.getElementById('no-data-row')?.remove();
                tableBody.insertAdjacentHTML('afterbegin', newRowHtml);
            }
            plantModal.hide();
            showSwal('success', data.message);
        }).catch(error => {
            const errorMsg = error.response?.data?.message || 'Terjadi kesalahan.';
            showSwal('error', errorMsg);
        });
    });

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
        const btnEdit = target.closest('.btn-edit');
        const btnDelete = target.closest('.btn-delete');
        const btnLog = target.closest('.btn-log');

        if (btnEdit) {
            const id = btnEdit.dataset.id;
            axios.get(`/plants/${id}/edit`).then(({ data }) => {
                plantForm.reset();
                plantModalEl.querySelector('.modal-title').textContent = 'Edit Tanaman';
                document.getElementById('form-method').value = 'PUT';
                document.getElementById('plant-id').value = data.id;
                document.getElementById('name-field').value = data.name;
                document.getElementById('species-field').value = data.species;
                document.getElementById('planted_at-field').value = data.planted_at;
                document.getElementById('notes-field').value = data.notes;
                plantModal.show();
            }).catch(() => showSwal('error', 'Gagal mengambil data.'));
        }

        if (btnDelete) {
            const id = btnDelete.dataset.id;
            Swal.fire({
                title: 'Anda Yakin?',
                text: "Data tanaman ini akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonClass: 'btn btn-danger w-xs me-2 mt-2',
                cancelButtonClass: 'btn btn-light w-xs mt-2',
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

    plantModalEl.addEventListener('hidden.bs.modal', () => plantForm.reset());
    logModalEl.addEventListener('hidden.bs.modal', () => logForm.reset());
});
