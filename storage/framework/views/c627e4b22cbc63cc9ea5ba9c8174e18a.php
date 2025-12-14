<!-- Add/Edit Plant Modal -->
<div class="modal fade" id="plantModal" tabindex="-1" aria-labelledby="plantModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="plantModalLabel">Tambah Tanaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="plant-form" onsubmit="return false;">
                <div class="modal-body">
                    <input type="hidden" name="_method" id="form-method" value="POST">
                    <input type="hidden" id="plant-id">

                    <div class="mb-3">
                        <label for="name-field" class="form-label">Nama Tanaman</label>
                        <input type="text" class="form-control" id="name-field" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="species-field" class="form-label">Spesies</label>
                        <input type="text" class="form-control" id="species-field" name="species">
                    </div>
                    <div class="mb-3">
                        <label for="planted_at-field" class="form-label">Tanggal Tanam</label>
                        <input type="date" class="form-control" id="planted_at-field" name="planted_at">
                    </div>
                    <div class="mb-3">
                        <label for="notes-field" class="form-label">Catatan</label>
                        <textarea class="form-control" id="notes-field" name="notes" rows="3"></textarea>
                    </div>
                    <div class="mb-0">
                        <label for="photo-field" class="form-label">Foto Tanaman</label>
                        <input type="file" class="form-control" id="photo-field" name="photo" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/plants/partials/modal-plant.blade.php ENDPATH**/ ?>