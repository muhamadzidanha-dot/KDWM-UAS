<?php

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH  . '/models/CustomerModel.php';

/**
 * CustomerController — CRUD Customer
 * Role: admin only
 * Kompatibel: PHP 7.3+
 */
class CustomerController extends BaseController
{
    /** @var CustomerModel */
    private $model;

    public function __construct()
    {
        $this->model = new CustomerModel();
    }

    /** GET /customers */
    public function index()
    {
        $this->requireRole('admin');
        $customers = $this->model->all('customer_name');
        $this->render('customers/index', [
            'pageTitle' => 'Data Customer',
            'customers' => $customers,
        ]);
    }

    /** GET /customers/create */
    public function create()
    {
        $this->requireRole('admin');
        $this->render('customers/create', ['pageTitle' => 'Tambah Customer']);
    }

    /** POST /customers/store */
    public function store()
    {
        $this->requireRole('admin');

        $name    = $this->post('customer_name', '');
        $address = $this->post('address', '');
        $phone   = $this->post('phone', '');

        if (empty($name) || empty($address) || empty($phone)) {
            $this->setFlash('error', 'Semua field wajib diisi.');
            $this->redirect('customers/create');
            return;
        }

        $this->model->create($name, $address, $phone);
        $this->setFlash('success', "Customer '{$name}' berhasil ditambahkan.");
        $this->redirect('customers');
    }

    /** GET /customers/edit?id= */
    public function edit()
    {
        $this->requireRole('admin');
        $id       = (int)$this->get('id', 0);
        $customer = $this->model->find($id);

        if (!$customer) {
            $this->setFlash('error', 'Customer tidak ditemukan.');
            $this->redirect('customers');
            return;
        }

        $this->render('customers/edit', [
            'pageTitle' => 'Edit Customer',
            'customer'  => $customer,
        ]);
    }

    /** POST /customers/update */
    public function update()
    {
        $this->requireRole('admin');

        $id      = (int)$this->post('id', 0);
        $name    = $this->post('customer_name', '');
        $address = $this->post('address', '');
        $phone   = $this->post('phone', '');

        if (empty($name) || empty($address) || empty($phone)) {
            $this->setFlash('error', 'Semua field wajib diisi.');
            $this->redirect('customers/edit&id=' . $id);
            return;
        }

        $this->model->updateCustomer($id, $name, $address, $phone);
        $this->setFlash('success', "Customer '{$name}' berhasil diperbarui.");
        $this->redirect('customers');
    }

    /** GET /customers/delete?id= */
    public function delete()
    {
        $this->requireRole('admin');
        $id       = (int)$this->get('id', 0);
        $customer = $this->model->find($id);

        if (!$customer) {
            $this->setFlash('error', 'Customer tidak ditemukan.');
            $this->redirect('customers');
            return;
        }

        $this->model->deleteById($id);
        $this->setFlash('success', "Customer '{$customer['customer_name']}' berhasil dihapus.");
        $this->redirect('customers');
    }
}
