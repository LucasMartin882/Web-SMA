<div class="card">
  <div class="card-header">
    <h5 class="mb-0"><?= htmlspecialchars($pageTitle) ?></h5>
  </div>
  <div class="card-body">
    <form action="<?= url('admin/extracurricular/update') ?>" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= htmlspecialchars((string)$ekskul['id']) ?>">
      <div class="mb-3">
        <label for="name" class="form-label">Nama Ekstrakurikuler</label>
        <input type="text" id="name" name="name" class="form-control" maxlength="100" value="<?= htmlspecialchars($ekskul['name']) ?>" required>
      </div>
      <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" class="form-control" rows="4"><?= htmlspecialchars($ekskul['description'] ?? '') ?></textarea>
      </div>
      <div class="mb-3">
        <label for="coach" class="form-label">Pembina</label>
        <input type="text" id="coach" name="coach" class="form-control" maxlength="150" value="<?= htmlspecialchars($ekskul['coach'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label for="schedule" class="form-label">Jadwal</label>
        <input type="text" id="schedule" name="schedule" class="form-control" maxlength="150" value="<?= htmlspecialchars($ekskul['schedule'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label for="image" class="form-label">Image</label>
        <div class="card shadow-sm border-0 text-center py-5">
          <div class="card-body">
            <img
              src="<?= imageUrl($ekskul['image'] ?? null) ?>"
              alt="<?= htmlspecialchars($ekskul['name']) ?>"
              class="mb-3"
              style="max-width: 160px; max-height: 160px; object-fit: cover;"
              onerror="this.onerror=null;this.src='<?= url('assets/img/no-image.jpg') ?>'">
          </div>
        </div>
        <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <div class="form-text">Kosongkan jika tidak ingin mengubah gambar. Format: jpg, jpeg, png, webp (Maks. 2MB).</div>
      </div>
      <a href="<?= url('admin/extracurricular') ?>" class="btn btn-secondary">Kembali</a>
      <button type="submit" class="btn btn-success">Simpan</button>
    </form>
  </div>
</div>