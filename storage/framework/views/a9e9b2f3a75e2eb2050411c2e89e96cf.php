<!-- Add Log Modal -->
<div class="modal fade" id="logModal" tabindex="-1" aria-labelledby="logModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logModalLabel">Catat Log Perawatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="log-form" onsubmit="return false;">
                <div class="modal-body">
                    <input type="hidden" id="log-plant-id">
                    <div class="mb-3">
                        <label for="activity-type-field" class="form-label">Tipe Aktivitas</label>
                        <select class="form-select" id="activity-type-field" name="activity_type" required>
                            <option value="">Pilih Tipe...</option>
                            <option value="Siram">Siram</option>
                            <option value="Pupuk">Pupuk</option>
                            <option value="Panen">Panen</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="description-field" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description-field" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Log</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /home/reyhananf/Personal/Studies/projects/kenali-tanaman/resources/views/plants/partials/modal-log.blade.php ENDPATH**/ ?>