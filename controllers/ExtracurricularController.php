<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Extracurricular.php';

class ExtracurricularController extends Controller
{
  private $ekskulModel;
  private $uploadDir;

  public function __construct($pdo)
  {
    $this->ekskulModel = new Extracurricular($pdo);
    $this->uploadDir = __DIR__ . '/../uploads/';

    if (!is_dir($this->uploadDir)) {
      mkdir($this->uploadDir, 0777, true);
    }
  }

  private function handleImageUpload($redirectPath)
  {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
      return null;
    }

    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
      set_flash('danger', 'Terjadi kesalahan saat mengunggah gambar.');
      $this->redirect($redirectPath);
    }

    $originalName = $_FILES['image']['name'];
    $tmpFile = $_FILES['image']['tmp_name'];
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($fileExt, $allowedExt, true)) {
      set_flash('danger', 'Ekstensi file tidak diizinkan. Hanya jpg, jpeg, png, dan webp yang diperbolehkan.');
      $this->redirect($redirectPath);
    }

    $maxSize = 2 * 1024 * 1024; // 2MB
    if ($_FILES['image']['size'] > $maxSize) {
      set_flash('danger', 'Ukuran file terlalu besar. Maksimal 2MB.');
      $this->redirect($redirectPath);
    }

    $namaFile = uniqid("img_", true) . '.' . $fileExt;
    if (!move_uploaded_file($tmpFile, $this->uploadDir . $namaFile)) {
      set_flash('danger', 'Gagal menyimpan file gambar.');
      $this->redirect($redirectPath);
    }

    return $namaFile;
  }

  private function deleteImageFile($filename)
  {
    if (!empty($filename)) {
      $imagePath = $this->uploadDir . $filename;
      if (file_exists($imagePath) && is_file($imagePath)) {
        unlink($imagePath);
      }
    }
  }

  public function index()
  {
    $this->view('extracurricular/index', [
      'pageTitle'  => "Data Ekstrakurikuler",
      'dataEkskul' => $this->ekskulModel->getAll()
    ]);
  }

  public function create()
  {
    $this->view('extracurricular/create', [
      'pageTitle' => "Tambah Ekstrakurikuler"
    ]);
  }

  public function store()
  {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $this->redirect('admin/extracurricular');
    }

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $coach = trim($_POST['coach'] ?? '');
    $schedule = trim($_POST['schedule'] ?? '');

    if ($name === '') {
      set_flash('danger', 'Nama ekstrakurikuler wajib diisi.');
      $this->redirect('admin/extracurricular/create');
    }

    $namaFile = $this->handleImageUpload('admin/extracurricular/create');

    $ekskul = [
      'name'        => $name,
      'description' => $description !== '' ? $description : null,
      'coach'       => $coach !== '' ? $coach : null,
      'schedule'    => $schedule !== '' ? $schedule : null,
      'image'       => $namaFile
    ];
    $this->ekskulModel->store($ekskul);
    set_flash('success', 'Ekstrakurikuler berhasil ditambahkan.');
    $this->redirect('admin/extracurricular');
  }

  public function edit($id = null)
  {
    if (empty($id)) {
      set_flash('danger', 'ID ekstrakurikuler tidak valid.');
      $this->redirect('admin/extracurricular');
    }

    $ekskul = $this->ekskulModel->getById($id);
    if (!$ekskul) {
      set_flash('danger', 'Ekstrakurikuler tidak ditemukan.');
      $this->redirect('admin/extracurricular');
    }

    $this->view('extracurricular/edit', [
      'pageTitle' => "Edit Ekstrakurikuler",
      'ekskul'    => $ekskul
    ]);
  }

  public function update()
  {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $this->redirect('admin/extracurricular');
    }

    $id = $_POST['id'] ?? '';
    $existingEkskul = !empty($id) ? $this->ekskulModel->getById($id) : false;
    if (!$existingEkskul) {
      set_flash('danger', 'Ekstrakurikuler tidak ditemukan.');
      $this->redirect('admin/extracurricular');
    }

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $coach = trim($_POST['coach'] ?? '');
    $schedule = trim($_POST['schedule'] ?? '');

    if ($name === '') {
      set_flash('danger', 'Nama ekstrakurikuler wajib diisi.');
      $this->redirect('admin/extracurricular/edit/' . $id);
    }

    $namaFile = $this->handleImageUpload('admin/extracurricular/edit/' . $id);
    if ($namaFile !== null) {
      $this->deleteImageFile($existingEkskul['image']);
    }

    $ekskul = [
      'id'          => $id,
      'name'        => $name,
      'description' => $description !== '' ? $description : null,
      'coach'       => $coach !== '' ? $coach : null,
      'schedule'    => $schedule !== '' ? $schedule : null,
      'image'       => $namaFile
    ];
    $this->ekskulModel->update($ekskul);
    set_flash('success', 'Ekstrakurikuler berhasil diperbarui.');
    $this->redirect('admin/extracurricular');
  }

  public function delete($id = null)
  {
    if (empty($id)) {
      set_flash('danger', 'ID ekstrakurikuler tidak valid.');
      $this->redirect('admin/extracurricular');
    }

    $ekskul = $this->ekskulModel->getById($id);
    if (!$ekskul) {
      set_flash('danger', 'Ekstrakurikuler tidak ditemukan.');
      $this->redirect('admin/extracurricular');
    }

    $this->deleteImageFile($ekskul['image']);
    $this->ekskulModel->delete($id);
    set_flash('success', 'Ekstrakurikuler berhasil dihapus.');
    $this->redirect('admin/extracurricular');
  }
}
