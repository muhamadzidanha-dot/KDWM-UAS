<?php

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH  . '/models/SalesOrderModel.php';

/**
 * ReportController — Laporan & PDF
 * Role: admin, manager
 * Kompatibel: PHP 7.3+
 */
class ReportController extends BaseController
{
    /** @var SalesOrderModel */
    private $orderModel;

    public function __construct()
    {
        $this->orderModel = new SalesOrderModel();
    }

    /** GET /reports */
    public function index()
    {
        $this->requireRole(['admin', 'manager']);

        $start = $this->get('start', '');
        $end   = $this->get('end', '');

        if (!empty($start) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) $start = '';
        if (!empty($end)   && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end))   $end   = '';

        $startParam = !empty($start) ? $start : null;
        $endParam   = !empty($end)   ? $end   : null;

        $reportSales   = $this->orderModel->reportBySales($startParam, $endParam);
        $reportProduct = $this->orderModel->reportByProduct($startParam, $endParam);

        $this->render('reports/index', [
            'pageTitle'     => 'Laporan Penjualan',
            'reportSales'   => $reportSales,
            'reportProduct' => $reportProduct,
            'start'         => $start,
            'end'           => $end,
        ]);
    }

    /** GET /reports/pdf */
    public function exportPdf()
    {
        $this->requireRole(['admin', 'manager']);

        $start = $this->get('start', '');
        $end   = $this->get('end', '');

        $startParam = !empty($start) ? $start : null;
        $endParam   = !empty($end)   ? $end   : null;

        $orders        = $this->orderModel->reportAllOrders($startParam, $endParam);
        $reportSales   = $this->orderModel->reportBySales($startParam, $endParam);
        $reportProduct = $this->orderModel->reportByProduct($startParam, $endParam);

        $this->render('reports/pdf', [
            'orders'        => $orders,
            'reportSales'   => $reportSales,
            'reportProduct' => $reportProduct,
            'start'         => $start,
            'end'           => $end,
        ], 'none');
    }
}
