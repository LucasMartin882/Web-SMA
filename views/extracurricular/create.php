<div class="card">
  <div class="card-header">
    <h5 class="mb-0"><?= htmlspecialchars($pageTitle) ?></h5>
  </div>
  <div class="card-body">
    <form action="<?= url('admin/extracurricular/store') ?>" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="name" class="form-label">Nama Ekstrakurikuler</label>
        <input type="text" id="name" name="name" class="form-control" maxlength="100" required>
      </div>
      <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" class="form-control" rows="4"></textarea>
      </div>
      <div class="mb-3">
        <label for="coach" class="form-label">Pembina</label>
        <input type="text" id="coach" name="coach" class="form-control" maxlength="150">
      </div>
      <div class="mb-3">
        <label for="schedule" class="form-label">Jadwal</label>
        <input type="text" id="schedule" name="schedule" class="form-control" maxlength="150" placeholder="Contoh: Sabtu, 14.00 - 16.00 WIB">
      </div>
      <div class="mb-3">
        <label for="image" class="form-label">Image</label>
        <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <div class="form-text">Format yang diperbolehkan: jpg, jpeg, png, webp. Maksimal 2MB.</div>
      </div>
      <a href="<?= url('admin/extracurricular') ?>" class="btn btn-secondary">Kembali</a>
      <button type="submit" class="btn btn-success">Simpan</button>
    </form>
  </div>
</div>
