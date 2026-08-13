<?php

namespace App\Controllers;

use App\Models\PharmacyAuditLog;
use App\Models\PharmacyMedicine;
use App\Models\PharmacySale;
use App\Models\PharmacyShift;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

require_once 'Secure_Controller.php';

/**
 * Native Dynamic Production Pharmacy Controller for OpenSourcePOS
 */
class Pharmacy extends Secure_Controller
{
    private PharmacyMedicine $medicineModel;
    private PharmacyShift $shiftModel;
    private PharmacySale $saleModel;
    private PharmacyAuditLog $auditModel;

    public function __construct()
    {
        parent::__construct('pharmacy');

        $this->medicineModel = model(PharmacyMedicine::class);
        $this->shiftModel    = model(PharmacyShift::class);
        $this->saleModel     = model(PharmacySale::class);
        $this->auditModel    = model(PharmacyAuditLog::class);
    }

    /**
     * Renders main Pharmacy SPA Dashboard view.
     */
    public function getIndex(): string
    {
        $userInfo          = $this->employee->get_logged_in_employee_info();
        $data['user_info'] = $userInfo;
        $data['is_admin']  = $this->employee->isAdmin((int) $userInfo->person_id);

        return view('pharmacy/manage', $data);
    }

    /**
     * Returns medicines JSON
     */
    public function getMedicines(): ResponseInterface
    {
        $search    = $this->request->getGet('search');
        $medicines = $this->medicineModel->searchMedicines($search);

        return $this->response->setJSON([
            'success'   => true,
            'medicines' => $medicines,
        ]);
    }

    /**
     * Saves or updates a medicine item with Audit Trail
     */
    public function postSaveMedicine(): ResponseInterface
    {
        $userInfo = $this->employee->get_logged_in_employee_info();
        $id       = $this->request->getPost('id');

        $data = [
            'name'                  => $this->request->getPost('name'),
            'sku'                   => $this->request->getPost('sku'),
            'category'              => $this->request->getPost('category'),
            'price'                 => (float) $this->request->getPost('price'),
            'cost_price'            => (float) $this->request->getPost('cost_price'),
            'stock'                 => (int) $this->request->getPost('stock'),
            'min_stock'             => (int) $this->request->getPost('min_stock'),
            'rack_location'         => $this->request->getPost('rack_location'),
            'batch_number'          => $this->request->getPost('batch_number'),
            'expiry_date'           => $this->request->getPost('expiry_date'),
            'prescription_required' => $this->request->getPost('prescription_required') ? 1 : 0,
            'manufacturer'          => $this->request->getPost('manufacturer'),
        ];

        if (! empty($id)) {
            $this->medicineModel->update($id, $data);
            $this->auditModel->log(
                (int) $userInfo->person_id,
                $userInfo->username ?? 'Staff',
                'UPDATE_MEDICINE',
                'medicine',
                (string) $id,
                "Updated stock to {$data['stock']} and price to {$data['price']}",
            );
            $msg = 'Medicine updated successfully.';
        } else {
            $newId = $this->medicineModel->insert($data);
            $this->auditModel->log(
                (int) $userInfo->person_id,
                $userInfo->username ?? 'Staff',
                'CREATE_MEDICINE',
                'medicine',
                (string) $newId,
                "Created new medicine: {$data['name']} (SKU: {$data['sku']})",
            );
            $msg = 'Medicine created successfully.';
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $msg,
        ]);
    }

    /**
     * Deletes a medicine with Audit Trail
     */
    public function postDeleteMedicine(): ResponseInterface
    {
        $userInfo = $this->employee->get_logged_in_employee_info();
        $id       = $this->request->getPost('id');
        if (! empty($id)) {
            $med = $this->medicineModel->find($id);
            $this->medicineModel->delete($id);

            $this->auditModel->log(
                (int) $userInfo->person_id,
                $userInfo->username ?? 'Staff',
                'DELETE_MEDICINE',
                'medicine',
                (string) $id,
                'Deleted medicine: ' . ($med->name ?? 'ID ' . $id),
            );

            return $this->response->setJSON(['success' => true, 'message' => 'Medicine deleted']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Invalid ID']);
    }

    /**
     * Returns current active shift for logged in employee
     */
    public function getActiveShift(): ResponseInterface
    {
        $userInfo = $this->employee->get_logged_in_employee_info();
        $shift    = $this->shiftModel->getActiveShift((int) $userInfo->person_id);

        return $this->response->setJSON([
            'success'     => true,
            'activeShift' => $shift,
        ]);
    }

    /**
     * Starts a new cashier shift
     */
    public function postStartShift(): ResponseInterface
    {
        $userInfo   = $this->employee->get_logged_in_employee_info();
        $personId   = (int) $userInfo->person_id;
        $username   = $userInfo->username ?? ($userInfo->first_name . ' ' . $userInfo->last_name);
        $startFloat = (float) $this->request->getPost('start_float');

        $existing = $this->shiftModel->getActiveShift($personId);
        if ($existing) {
            return $this->response->setJSON([
                'success'     => true,
                'activeShift' => $existing,
            ]);
        }

        $shiftData = [
            'person_id'        => $personId,
            'username'         => $username,
            'start_float'      => $startFloat,
            'cash_sales'       => 0.00,
            'expected_closing' => $startFloat,
            'status'           => 'active',
            'start_time'       => date('Y-m-d H:i:s'),
        ];

        $shiftId = $this->shiftModel->insert($shiftData);
        $shift   = $this->shiftModel->find($shiftId);

        $this->auditModel->log($personId, $username, 'START_SHIFT', 'shift', (string) $shiftId, "Opened cash drawer with float \${$startFloat}");

        return $this->response->setJSON([
            'success'     => true,
            'activeShift' => $shift,
        ]);
    }

    /**
     * Closes and reconciles active shift
     */
    public function postCloseShift(): ResponseInterface
    {
        $userInfo      = $this->employee->get_logged_in_employee_info();
        $personId      = (int) $userInfo->person_id;
        $username      = $userInfo->username ?? ($userInfo->first_name . ' ' . $userInfo->last_name);
        $actualClosing = (float) $this->request->getPost('actual_closing');

        $shift = $this->shiftModel->getActiveShift($personId);
        if (! $shift) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active shift found']);
        }

        $expectedClosing = (float) $shift->start_float + (float) $shift->cash_sales;
        $discrepancy     = $actualClosing - $expectedClosing;

        $updateData = [
            'expected_closing' => $expectedClosing,
            'actual_closing'   => $actualClosing,
            'discrepancy'      => $discrepancy,
            'status'           => 'closed',
            'end_time'         => date('Y-m-d H:i:s'),
        ];

        $this->shiftModel->update($shift->id, $updateData);

        $this->auditModel->log($personId, $username, 'CLOSE_SHIFT', 'shift', (string) $shift->id, "Closed shift. Counted: \${$actualClosing}, Discrepancy: \${$discrepancy}");

        return $this->response->setJSON([
            'success' => true,
            'summary' => [
                'username'         => $shift->username,
                'start_time'       => $shift->start_time,
                'end_time'         => date('Y-m-d H:i:s'),
                'start_float'      => (float) $shift->start_float,
                'total_cash_sales' => (float) $shift->cash_sales,
                'expected_closing' => $expectedClosing,
                'actual_closing'   => $actualClosing,
                'discrepancy'      => $discrepancy,
            ],
        ]);
    }

    /**
     * Processes a POS billing checkout sale with Database Transaction & Stock Validation
     */
    public function postProcessSale(): ResponseInterface
    {
        $userInfo = $this->employee->get_logged_in_employee_info();
        $personId = (int) $userInfo->person_id;
        $username = $userInfo->username ?? ($userInfo->first_name . ' ' . $userInfo->last_name);

        $customerName       = $this->request->getPost('customer_name');
        $doctorName         = $this->request->getPost('doctor_name');
        $prescriptionNumber = $this->request->getPost('prescription_number');
        $paymentMethod      = $this->request->getPost('payment_method') ?? 'Cash';
        $discount           = (float) $this->request->getPost('discount');
        $cartJson           = $this->request->getPost('cart');

        $cart = json_decode($cartJson, true);
        if (empty($cart)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cart is empty']);
        }

        $db = Database::connect();
        $db->transStart();

        // Validate stock levels before checkout
        foreach ($cart as $item) {
            $medId  = (int) $item['id'];
            $reqQty = (int) $item['quantity'];
            $med    = $this->medicineModel->find($medId);

            if (! $med || (int) $med->stock < $reqQty) {
                $db->transRollback();

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Insufficient stock for ' . ($med ? $med->name : "Item #{$medId}") . '. Available: ' . ($med ? $med->stock : 0),
                ]);
            }
        }

        $subtotal = 0.0;

        foreach ($cart as $item) {
            $subtotal += ((float) $item['price'] * (int) $item['quantity']);
        }
        $totalAmount = max(0, $subtotal - $discount);

        $shift   = $this->shiftModel->getActiveShift($personId);
        $shiftId = $shift ? $shift->id : null;

        $invoiceNum = 'INV-PHARM-' . date('Ymd') . '-' . mt_rand(1000, 9999);

        $saleData = [
            'invoice_number'      => $invoiceNum,
            'person_id'           => $personId,
            'shift_id'            => $shiftId,
            'customer_name'       => $customerName,
            'doctor_name'         => $doctorName,
            'prescription_number' => $prescriptionNumber,
            'subtotal'            => $subtotal,
            'discount'            => $discount,
            'total_amount'        => $totalAmount,
            'payment_method'      => $paymentMethod,
            'sale_time'           => date('Y-m-d H:i:s'),
        ];

        $saleId = $this->saleModel->insert($saleData);

        // Deduct inventory & record sale items
        foreach ($cart as $item) {
            $medId = (int) $item['id'];
            $qty   = (int) $item['quantity'];
            $price = (float) $item['price'];

            $db->table('pharmacy_sale_items')->insert([
                'sale_id'       => $saleId,
                'medicine_id'   => $medId,
                'medicine_name' => $item['name'],
                'batch_number'  => $item['batch_number'] ?? null,
                'quantity'      => $qty,
                'unit_price'    => $price,
                'total_price'   => $price * $qty,
            ]);

            $db->query("UPDATE ospos_pharmacy_medicines SET stock = GREATEST(0, stock - {$qty}) WHERE id = {$medId}");
        }

        // Update shift cash sales
        if ($shift && strtolower($paymentMethod) === 'cash') {
            $newCashSales = (float) $shift->cash_sales + $totalAmount;
            $this->shiftModel->update($shift->id, [
                'cash_sales'       => $newCashSales,
                'expected_closing' => (float) $shift->start_float + $newCashSales,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Transaction failed during checkout']);
        }

        // Audit Log
        $this->auditModel->log($personId, $username, 'PROCESS_SALE', 'sale', (string) $saleId, "Invoice {$invoiceNum} generated. Total: \${$totalAmount}");

        return $this->response->setJSON([
            'success'        => true,
            'invoice_number' => $invoiceNum,
            'total_amount'   => $totalAmount,
            'sale_id'        => $saleId,
        ]);
    }

    /**
     * Gets single printable invoice details
     */
    public function getInvoice(int $saleId): ResponseInterface
    {
        $sale = $this->saleModel->find($saleId);
        if (! $sale) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invoice not found']);
        }

        $items = $this->saleModel->getSaleItems($saleId);

        return $this->response->setJSON([
            'success' => true,
            'sale'    => $sale,
            'items'   => $items,
        ]);
    }

    /**
     * Returns sales history
     */
    public function getSalesHistory(): ResponseInterface
    {
        $sales = $this->saleModel->orderBy('id', 'DESC')->findAll(50);

        return $this->response->setJSON([
            'success' => true,
            'sales'   => $sales,
        ]);
    }

    /**
     * Returns audit logs
     */
    public function getAuditLogs(): ResponseInterface
    {
        $logs = $this->auditModel->orderBy('id', 'DESC')->findAll(50);

        return $this->response->setJSON([
            'success' => true,
            'logs'    => $logs,
        ]);
    }

    /**
     * Returns analytics overview metrics & stock alerts
     */
    public function getAnalytics(): ResponseInterface
    {
        $medicines = $this->medicineModel->findAll();
        $sales     = $this->saleModel->findAll();

        $totalMedicines = count($medicines);
        $totalStock     = 0;
        $totalValue     = 0.0;
        $lowStockCount  = 0;
        $expiringCount  = 0;

        $threeMonths = date('Y-m-d', strtotime('+90 days'));

        foreach ($medicines as $m) {
            $totalStock += (int) $m->stock;
            $totalValue += ((float) $m->cost_price * (int) $m->stock);

            if ((int) $m->stock <= (int) $m->min_stock) {
                $lowStockCount++;
            }

            if (! empty($m->expiry_date) && $m->expiry_date <= $threeMonths) {
                $expiringCount++;
            }
        }

        $totalRevenue = 0.0;

        foreach ($sales as $s) {
            $totalRevenue += (float) $s->total_amount;
        }

        return $this->response->setJSON([
            'success'        => true,
            'totalMedicines' => $totalMedicines,
            'totalStock'     => $totalStock,
            'totalValue'     => round($totalValue, 2),
            'totalRevenue'   => round($totalRevenue, 2),
            'totalSales'     => count($sales),
            'lowStockCount'  => $lowStockCount,
            'expiringCount'  => $expiringCount,
        ]);
    }
}
