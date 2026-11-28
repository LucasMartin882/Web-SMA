<div class="card">
  <div class="card-header">
    <h5 class="mb-0"><?= htmlspecialchars($pageTitle) ?></h5>
  </div>
  <div class="card-body">
    <a href="<?= url('admin/extracurricular/create') ?>" class="btn btn-danger mb-3">Tambah Ekstrakurikuler</a>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Nama</th>
            <th>Pembina</th>
            <th>Jadwal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($dataEkskul)): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Belum ada data ekstrakurikuler.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($dataEkskul as $x): ?>
              <tr>
                <td><?= htmlspecialchars((string)$x['id']) ?></td>
                <td>
                  <img src="<?= imageUrl($x['image']) ?>" alt="<?= htmlspecialchars($x['name']) ?>"
                    height="80" class="rounded object-fit-cover" style="width: 120px;"
                    onerror="this.onerror=null;this.src='<?= url('assets/img/no-image.jpg') ?>'">
                </td>
                <td><?= htmlspecialchars($x['name']) ?></td>
                <td><?= htmlspecialchars($x['coach'] ?: '-') ?></td>
                <td><?= htmlspecialchars($x['schedule'] ?: '-') ?></td>
                <td>
                  <a href="<?= url('admin/extracurricular/edit/' . $x['id']) ?>" class="btn btn-warning btn-sm" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a href="<?= url('admin/extracurricular/delete/' . $x['id']) ?>"
                    class="btn btn-danger btn-sm"
                    title="Hapus"
                    onclick="return confirm('Apakah Anda yakin ingin menghapus ekstrakurikuler ini?');">
                    <i class="fas fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>