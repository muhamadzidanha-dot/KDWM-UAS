<?php

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH  . '/models/SalesOrderModel.php';
require_once APP_PATH  . '/models/SalesOrderDetailModel.php';
require_once APP_PATH  . '/models/ProductModel.php';
require_once APP_PATH  . '/models/CustomerModel.php';

/**
 * OrderController — Manajemen Sales Order
 * Kompatibel: PHP 7.3+
 */
class OrderController extends BaseController
{
    /** @var SalesOrderModel */
    private $orderModel;
    /** @var SalesOrderDetailModel */
    private $detailModel;
    /** @var ProductModel */
    private $productModel;
    /** @var CustomerModel */
    private $customerModel;

    public function __construct()
    {
        $this->orderModel    = new SalesOrderModel();
        $this->detailModel   = new SalesOrderDetailModel();
        $this->productModel  = new ProductModel();
        $this->customerModel = new CustomerModel();
    }

    /** GET /orders */
    public function index()
    {
        $this->requireRole(['admin', 'sales', 'manager']);

        $user = $this->currentUser();

        if ($user['role'] === 'sales') {
            $orders = $this->orderModel->getBySalesId($user['id']);
        } else {
            $orders = $this->orderModel->getAllWithDetails();
        }

        $this->render('orders/index', [
            'pageTitle' => 'Data Sales Order',
            'orders'    => $orders,
            'user'      => $user,
        ]);
    }

    /** GET /orders/detail?id= */
    public function detail()
    {
        $this->requireRole(['admin', 'sales', 'manager']);

        $id    = (int)$this->get('id', 0);
        $order = $this->orderModel->findWithDetails($id);

        if (!$order) {
            $this->setFlash('error', 'Order tidak ditemukan.');
            $this->redirect('orders');
            return;
        }

        $user = $this->currentUser();
        if ($user['role'] === 'sales' && (int)$order['sales_id'] !== (int)$user['id']) {
            $this->setFlash('error', 'Anda tidak memiliki akses ke order ini.');
            $this->redirect('orders');
            return;
        }

        $details = $this->detailModel->getByOrderId($id);

        $this->render('orders/detail', [
            'pageTitle' => 'Detail Order #' . $order['id'],
            'order'     => $order,
            'details'   => $details,
            'user'      => $user,
        ]);
    }

    /** GET /orders/create */
    public function create()
    {
        $this->requireRole(['admin', 'sales']);

        $customers = $this->customerModel->all('customer_name');
        $products  = $this->productModel->all('product_name');

        $this->render('orders/create', [
            'pageTitle' => 'Buat Sales Order',
            'customers' => $customers,
            'products'  => $products,
        ]);
    }

    /** POST /orders/store */
    public function store()
    {
        $this->requireRole(['admin', 'sales']);

        $customerId = (int)$this->post('customer_id', 0);
        $productIds = isset($_POST['product_id']) ? $_POST['product_id'] : [];
        $qtys       = isset($_POST['qty'])        ? $_POST['qty']        : [];
        $user       = $this->currentUser();

        if (!$customerId) {
            $this->setFlash('error', 'Pilih customer terlebih dahulu.');
            $this->redirect('orders/create');
            return;
        }

        $items      = [];
        $grandTotal = 0;

        foreach ($productIds as $key => $productId) {
            $productId = (int)$productId;
            $qty       = (int)(isset($qtys[$key]) ? $qtys[$key] : 0);

            if ($productId <= 0 || $qty <= 0) continue;

            $product = $this->productModel->find($productId);
            if (!$product) continue;

            if ((int)$product['stock'] < $qty) {
                $this->setFlash('error', "Stok {$product['product_name']} tidak cukup (tersedia: {$product['stock']}).");
                $this->redirect('orders/create');
                return;
            }

            $subtotal    = (float)$product['price'] * $qty;
            $grandTotal += $subtotal;

            $items[] = [
                'product_id' => $productId,
                'product'    => $product,
                'qty'        => $qty,
                'subtotal'   => $subtotal,
            ];
        }

        if (empty($items)) {
            $this->setFlash('error', 'Tambahkan minimal 1 produk dengan qty > 0.');
            $this->redirect('orders/create');
            return;
        }

        try {
            $this->orderModel->beginTransaction();

            $orderId = $this->orderModel->create($customerId, $user['id'], $grandTotal, 'draft');

            foreach ($items as $item) {
                $this->detailModel->create(
                    $orderId,
                    $item['product_id'],
                    $item['qty'],
                    $item['subtotal']
                );
                $this->productModel->reduceStock($item['product_id'], $item['qty']);
            }

            $this->orderModel->commit();

        } catch (Exception $e) {
            $this->orderModel->rollBack();
            $this->setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
            $this->redirect('orders/create');
            return;
        }

        $this->setFlash('success', "Sales Order #{$orderId} berhasil dibuat.");
        $this->redirect('orders');
    }

    /** POST /orders/update-status */
    public function updateStatus()
    {
        $this->requireRole('admin');

        $id     = (int)$this->post('id', 0);
        $status = $this->post('status', '');
        $order  = $this->orderModel->find($id);

        if (!$order) {
            $this->setFlash('error', 'Order tidak ditemukan.');
            $this->redirect('orders');
            return;
        }

        if ($status === 'dibatalkan' && $order['status'] !== 'dibatalkan') {
            $details = $this->detailModel->getByOrderId($id);
            foreach ($details as $detail) {
                $this->productModel->restoreStock($detail['product_id'], $detail['qty']);
            }
        }

        $this->orderModel->updateStatus($id, $status);
        $this->setFlash('success', "Status order #{$id} diubah menjadi '{$status}'.");
        $this->redirect('orders');
    }
}
