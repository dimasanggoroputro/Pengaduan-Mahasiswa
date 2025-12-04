<!-- Modal Delete -->
<div class="modal fade" id="modalDelete<?= $row['id_pengaduan']; ?>" tabindex="-1" aria-labelledby="modalDeleteLabel<?= $row['id_pengaduan']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalDeleteLabel<?= $row['id_pengaduan']; ?>">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        Apakah kamu yakin ingin menghapus pengaduan ini?
      </div>
      <div class="modal-footer">
        <form method="POST" action="delete_pengaduan.php">
          <input type="hidden" name="id_pengaduan" value="<?= $row['id_pengaduan']; ?>">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="delete" class="btn btn-danger">Hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>
