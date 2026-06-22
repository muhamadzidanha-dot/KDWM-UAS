<?php

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH  . '/models/ProductModel.php';
require_once APP_PATH  . '/models/CustomerModel.php';
require_once APP_PATH  . '/models/SalesOrderModel.php';

/**
 * DashboardController
 * Kompatibel: PHP 7.3+
 */
class DashboardController extends BaseController
{
    /** @var ProductModel */
    private $productModel;
    /** @var CustomerModel */
    private $customerModel;
    /** @var SalesOrderModel */
    private $orderModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->customerModel = new CustomerModel();
        $this->orderModel    = new SalesOrderModel();
    }

    /** GET /dashboard */
    public function index()
    {
        $this->requireLogin();

        $user = $this->currentUser();

        $totalProduk   = $this->productModel->count();
        $totalCustomer = $this->customerModel->count();

        if ($user['role'] === 'sales') {
            $orders       = $this->orderModel->getBySalesId($user['id']);
            $totalOrder   = count($orders);
            $recentOrders = array_slice($orders, 0, 5);
        } else {
            $totalOrder   = $this->orderModel->count();
            $allOrders    = $this->orderModel->getAllWithDetails();
            $recentOrders = array_slice($allOrders, 0, 5);
        }

        $this->render('dashboard/index', [
            'pageTitle'     => 'Dashboard',
            'totalProduk'   => $totalProduk,
            'totalCustomer' => $totalCustomer,
            'totalOrder'    => $totalOrder,
            'recentOrders'  => $recentOrders,
            'user'          => $user,
        ]);
    }
}
