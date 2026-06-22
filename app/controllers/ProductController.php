<?php

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH  . '/models/ProductModel.php';

/**
 * ProductController — CRUD Produk
 * Role: admin only
 * Kompatibel: PHP 7.3+
 */
class ProductController extends BaseController
{
    /** @var ProductModel */
    private $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    /** GET /products */
    public function index()
    {
        $this->requireRole('admin');
        $products = $this->model->all('product_code');
        $this->render('products/index', [
            'pageTitle' => 'Data Produk',
            'products'  => $products,
        ]);
    }

    /** GET /products/create */
    public function create()
    {
        $this->requireRole('admin');
        $this->render('products/create', ['pageTitle' => 'Tambah Produk']);
    }

    /** POST /products/store */
    public function store()
    {
        $this->requireRole('admin');

        $code  = strtoupper($this->post('product_code', ''));
        $name  = $this->post('product_name', '');
        $price = (float)$this->post('price', 0);
        $stock = (int)$this->post('stock', 0);

        if (empty($code) || empty($name) || $price <= 0) {
            $this->setFlash('error', 'Semua field wajib diisi dengan benar.');
            $this->redirect('products/create');
            return;
        }

        if ($this->model->findByCode($code)) {
            $this->setFlash('error', "Kode produk '{$code}' sudah digunakan.");
            $this->redirect('products/create');
            return;
        }

        $this->model->create($code, $name, $price, $stock);
        $this->setFlash('success', "Produk '{$name}' berhasil ditambahkan.");
        $this->redirect('products');
    }

    /** GET /products/edit?id= */
    public function edit()
    {
        $this->requireRole('admin');
        $id      = (int)$this->get('id', 0);
        $product = $this->model->find($id);

        if (!$product) {
            $this->setFlash('error', 'Produk tidak ditemukan.');
            $this->redirect('products');
            return;
        }

        $this->render('products/edit', [
            'pageTitle' => 'Edit Produk',
            'product'   => $product,
        ]);
    }

    /** POST /products/update */
    public function update()
    {
        $this->requireRole('admin');

        $id    = (int)$this->post('id', 0);
        $code  = strtoupper($this->post('product_code', ''));
        $name  = $this->post('product_name', '');
        $price = (float)$this->post('price', 0);
        $stock = (int)$this->post('stock', 0);

        if (empty($code) || empty($name) || $price <= 0) {
            $this->setFlash('error', 'Semua field wajib diisi dengan benar.');
            $this->redirect('products/edit&id=' . $id);
            return;
        }

        $this->model->updateProduct($id, $code, $name, $price, $stock);
        $this->setFlash('success', "Produk '{$name}' berhasil diperbarui.");
        $this->redirect('products');
    }

    /** GET /products/delete?id= */
    public function delete()
    {
        $this->requireRole('admin');
        $id      = (int)$this->get('id', 0);
        $product = $this->model->find($id);

        if (!$product) {
            $this->setFlash('error', 'Produk tidak ditemukan.');
            $this->redirect('products');
            return;
        }

        $this->model->deleteById($id);
        $this->setFlash('success', "Produk '{$product['product_name']}' berhasil dihapus.");
        $this->redirect('products');
    }
}
