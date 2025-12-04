<div class="row">
        <?php if ($total_pengaduan > 0) : ?>
            <?php while ($row = mysqli_fetch_assoc($result)) : 
                // Menentukan warna berdasarkan status
                $statusClass = ($row['status'] == 'Diproses') ? 'warning' : 
                               (($row['status'] == 'Selesai') ? 'success' : 
                               (($row['status'] == 'Ditolak') ? 'danger' : 'secondary'));
            ?>
            <div class="col-md-4 mb-3">
                <div class="card border-<?= $statusClass; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= ($row['anonim'] == 'Ya') ? 'Anonim' : $row['nama']; ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?= $row['nama_kategori']; ?></h6>
                        <p class="card-text"><?= substr($row['deskripsi'], 0, 50) . '...'; ?></p>
                        
                        <div class="d-flex align-items-center justify-content-between">
                            <!-- Status Badge -->
                            <span class="badge bg-<?= $statusClass; ?>"><?= $row['status']; ?></span>

                            <!-- Tombol Detail -->
                            <button class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" 
                                data-bs-target="#detailModal<?= $row['id_pengaduan']; ?>">
                                <i class="fa-solid fa-circle-info"></i> Detail
                            </button>                
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Detail -->
            <div class="modal fade" id="detailModal<?= $row['id_pengaduan']; ?>" tabindex="-1" 
                aria-labelledby="modalLabel<?= $row['id_pengaduan']; ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalLabel<?= $row['id_pengaduan']; ?>">Detail Pengaduan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <!-- Kolom Kiri (Gambar) -->
                                <div class="col-md-5 text-center align-self-center">
                                    <?php if (!empty($row['bukti'])) : ?>
                                        <img src="../<?= $row['bukti']; ?>" alt="Bukti" class="img-fluid rounded shadow">
                                    <?php else : ?>
                                        <p class="text-muted">Tidak ada bukti</p>
                                    <?php endif; ?>
                                </div>
                                <!-- Kolom Kanan (Detail Informasi) -->
                                <div class="col-md-7">
                                    <p><strong>Nama:</strong> <?= ($row['anonim'] == 'Ya') ? 'Anonim' : $row['nama']; ?></p>
                                    <p><strong>Kategori:</strong> <?= $row['nama_kategori']; ?></p>
                                    <p><strong>Pesan:</strong> <?= $row['deskripsi']; ?></p>
                                    <p><strong>Tanggal Dikirim:</strong> <?= $row['tanggal_pengaduan']; ?></p>
                                    <p><strong>Status:</strong> <span class="badge bg-<?= $statusClass; ?>"><?= $row['status']; ?></span></p>
                                </div>
                            </div>
                            <!-- Tombol Ubah Status -->
                            <form method="POST" action="" class="mt-3">
                                <input type="hidden" name="id_pengaduan" value="<?= $row['id_pengaduan']; ?>">
                                <label>Alasan (Opsional):</label>
                                <textarea name="alasan" class="form-control" rows="3"><?= $row['alasan'] ?? ''; ?></textarea>
                                <select name="status" class="form-select my-2">
                                    <option value="Dikirim" <?= ($row['status'] == 'Dikirim') ? 'selected' : ''; ?>>Dikirim</option>
                                    <option value="Diproses" <?= ($row['status'] == 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                                    <option value="Selesai" <?= ($row['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                    <option value="Ditolak" <?= ($row['status'] == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-success w-100">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>
        <?php else : ?>
            <div class="text-center mt-4">
                <h5 class="text-muted">Tidak ada pengaduan untuk kategori dan status ini.</h5>
            </div>
        <?php endif; ?>
    </div>