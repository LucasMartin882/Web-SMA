<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/News.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Extracurricular.php';

class HomeController extends Controller
{
    private $newsModel;
    private $categoryModel;
    private $ekskulModel;

    public function __construct($pdo)
    {
        $this->newsModel = new News($pdo);
        $this->categoryModel = new Category($pdo);
        $this->ekskulModel = new Extracurricular($pdo);
    }

    public function index()
    {
        $this->viewPublic('home/index', [
            'pageTitle' => 'Beranda',
            'menu'      => 'beranda',
            'news'      => array_slice($this->newsModel->getAll(), 0, 3),
            'ekskul'    => array_slice($this->ekskulModel->getAll(), 0, 3)
        ]);
    }

    public function berita()
    {
        $this->viewPublic('home/berita', [
            'pageTitle'  => 'Berita Sekolah',
            'menu'       => 'berita',
            'news'       => $this->newsModel->getAll(),
            'categories' => $this->categoryModel->getAll()
        ]);
    }

    public function category($id_category = null)
    {
        if (empty($id_category)) {
            $this->redirect('berita');
        }

        $category = $this->categoryModel->getById($id_category);

        if (!$category) {
            http_response_code(404);
            echo "Kategori tidak ditemukan.";
            exit;
        }

        $this->viewPublic('home/berita', [
            'pageTitle'        => 'Kategori: ' . $category['name'],
            'menu'             => 'berita',
            'news'             => $this->newsModel->getByCategoryId($id_category),
            'categories'       => $this->categoryModel->getAll(),
            'activeCategoryId' => $id_category
        ]);
    }

    public function news($slug = null)
    {
        if (empty($slug)) {
            $this->redirect('berita');
        }

        $newsItem = $this->newsModel->getBySlug($slug);
        if (!$newsItem) {
            http_response_code(404);
            echo "Berita tidak ditemukan.";
            exit;
        }
        $this->viewPublic('home/detail', [
            'pageTitle' => $newsItem['title'],
            'menu'      => 'berita',
            'news'      => $newsItem
        ]);
    }

    public function ekstrakurikuler()
    {
        $this->viewPublic('home/ekstrakurikuler', [
            'pageTitle' => 'Ekstrakurikuler',
            'menu'      => 'ekstrakurikuler',
            'ekskul'    => $this->ekskulModel->getAll()
        ]);
    }
}
