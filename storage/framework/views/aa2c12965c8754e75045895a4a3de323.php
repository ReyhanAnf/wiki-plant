<div class="modal fade" id="plantModal" tabindex="-1" aria-labelledby="modalPlantLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-soft-info p-3">
                <h5 class="modal-title" id="modalPlantLabel">Tambah Tanaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close-modal"></button>
            </div>
            <div class="modal-body">
                <form id="plant-form" enctype="multipart/form-data">
                    <input type="hidden" id="form-method" name="_method" value="POST">
                    <input type="hidden" id="plant-id" name="id">

                    <!-- Tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom nav-success nav-justified mb-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#basic-info" role="tab">
                                <i class="ri-file-list-line me-1 align-bottom"></i> Basic Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#details" role="tab">
                                <i class="ri-plant-line me-1 align-bottom"></i> Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#maintenance" role="tab">
                                <i class="ri-tools-line me-1 align-bottom"></i> Maintenance
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content text-muted">
                        <!-- Basic Info Tab -->
                        <div class="tab-pane active" id="basic-info" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <label for="name" class="form-label">Nama Tanaman</label>
                                    <input type="text" class="form-control" id="name" name="name" required placeholder="Contoh: Monstera Deliciosa">
                                </div>
                                <div class="col-lg-6">
                                    <label for="species" class="form-label">Spesies (Latin)</label>
                                    <input type="text" class="form-control" id="species" name="species" placeholder="Contoh: Monstera deliciosa Liebm.">
                                </div>
                                <div class="col-lg-6">
                                    <label for="family" class="form-label">Keluarga (Family)</label>
                                    <input type="text" class="form-control" id="family" name="family" placeholder="Contoh: Araceae">
                                </div>
                                <div class="col-lg-6">
                                    <label for="category" class="form-label">Kategori</label>
                                    <input type="text" class="form-control" id="category" name="category" placeholder="Contoh: Tanaman Hias, Herbal">
                                </div>
                                <div class="col-lg-12">
                                    <label for="photo" class="form-label">Foto Tanaman</label>
                                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <!-- Details Tab -->
                        <div class="tab-pane" id="details" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <label for="origin" class="form-label">Asal (Origin)</label>
                                    <input type="text" class="form-control" id="origin" name="origin" placeholder="Contoh: Amerika Tengah">
                                </div>
                                <div class="col-lg-6">
                                    <label for="temperature" class="form-label">Suhu Ideal</label>
                                    <input type="text" class="form-control" id="temperature" name="temperature" placeholder="Contoh: 18-30°C">
                                </div>
                                <div class="col-lg-12">
                                    <label for="description" class="form-label">Deskripsi Lengkap</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Jelaskan tentang tanaman ini..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Maintenance Tab -->
                        <div class="tab-pane" id="maintenance" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-lg-4">
                                    <label for="care_level" class="form-label">Level Perawatan</label>
                                    <select class="form-select" id="care_level" name="care_level" required>
                                        <option value="easy">Easy (Mudah)</option>
                                        <option value="medium" selected>Medium (Sedang)</option>
                                        <option value="hard">Hard (Sulit)</option>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label for="sunlight" class="form-label">Kebutuhan Cahaya</label>
                                    <select class="form-select" id="sunlight" name="sunlight" required>
                                        <option value="full_sun">Full Sun (Langsung)</option>
                                        <option value="partial_shade" selected>Partial Shade (Teduh)</option>
                                        <option value="shade">Shade (Gelap)</option>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label for="watering" class="form-label">Penyiraman</label>
                                    <select class="form-select" id="watering" name="watering" required>
                                        <option value="frequent">Frequent (Sering)</option>
                                        <option value="moderate" selected>Moderate (Sedang)</option>
                                        <option value="sparse">Sparse (Jarang)</option>
                                    </select>
                                </div>
                                <div class="col-lg-6">
                                    <label for="planted_at" class="form-label">Tanggal Tanam (Opsional)</label>
                                    <input type="date" class="form-control" id="planted_at" name="planted_at">
                                </div>
                                <div class="col-lg-12">
                                    <label for="notes" class="form-label">Catatan Tambahan</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Catatan khusus perawatan..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" form="plant-form" class="btn btn-success" id="btn-save-plant">Simpan</button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/reyhananf/Data/Projects/Collage/kenali-tanaman/resources/views/plants/partials/modal-plant.blade.php ENDPATH**/ ?>