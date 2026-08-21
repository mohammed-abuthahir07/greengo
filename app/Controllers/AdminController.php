<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Dispute;
use App\Models\Invoice;
use App\Models\PickupRequest;
use App\Models\Promotion;
use App\Models\RateCard;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\Wallet;
use App\Models\Zone;
use App\Services\InvoicePdf;

class AdminController extends Controller
{
    private function admin(): array
    {
        return $this->requireRole(['ADMIN', 'SUPER_ADMIN', 'FLEET_ADMIN']);
    }

    public function dashboard(): void
    {
        $user = $this->admin();
        $this->view('admin/dashboard', [
            'title' => 'Admin dashboard',
            'user' => $user,
            'pickupStats' => (new PickupRequest())->stats(),
            'roleCounts' => (new User())->countByRole(),
            'paidOut' => (new Wallet())->totalPaidOut(),
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function zones(): void
    {
        $user = $this->admin();
        $this->view('admin/zones', [
            'title' => 'Zones',
            'user' => $user,
            'zones' => (new Zone())->all('name ASC'),
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function saveZone(): void
    {
        $this->admin();
        verify_csrf();
        (new Zone())->createZone([
            'name' => trim((string)$this->input('name')),
            'city' => trim((string)$this->input('city')),
            'state' => trim((string)$this->input('state', 'Tamil Nadu')),
        ]);
        flash('success', 'Zone created.');
        $this->redirect('/admin/zones');
    }

    public function rates(): void
    {
        $user = $this->admin();
        $this->view('admin/rates', [
            'title' => 'Rate cards',
            'user' => $user,
            'rates' => (new RateCard())->listDetailed(),
            'categories' => (new WasteCategory())->active(),
            'zones' => (new Zone())->active(),
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function saveRate(): void
    {
        $user = $this->admin();
        verify_csrf();
        (new RateCard())->createRate([
            'waste_category_id' => (int)$this->input('waste_category_id'),
            'zone_id' => (int)$this->input('zone_id') ?: null,
            'rate_per_unit' => (float)$this->input('rate_per_unit'),
            'effective_from' => (string)$this->input('effective_from', date('Y-m-d')),
            'created_by' => (int)$user['id'],
            'notes' => trim((string)$this->input('notes')),
        ]);
        flash('success', 'New rate version saved. Earlier rates stay in history.');
        $this->redirect('/admin/rates');
    }

    public function users(): void
    {
        $user = $this->admin();
        $this->view('admin/users', [
            'title' => 'Users',
            'user' => $user,
            'users' => (new User())->listByRole(),
            'zones' => (new Zone())->active(),
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function toggleUser(string $id): void
    {
        $this->admin();
        verify_csrf();
        (new User())->toggleActive((int)$id);
        flash('success', 'User status updated.');
        $this->redirect('/admin/users');
    }

    public function saveCollector(): void
    {
        $this->admin();
        verify_csrf();
        $data = [
            'full_name' => trim((string)$this->input('full_name')),
            'phone' => trim((string)$this->input('phone')),
            'email' => trim((string)$this->input('email')),
            'password' => (string)$this->input('password'),
            'zone_id' => (int)$this->input('zone_id') ?: null,
            'vehicle_type' => trim((string)$this->input('vehicle_type')),
            'vehicle_no' => trim((string)$this->input('vehicle_no')),
        ];
        if ($data['full_name'] === '' || $data['phone'] === '' || strlen($data['password']) < 6) {
            flash('error', 'Name, phone, and a password of at least 6 characters are required.');
            $this->redirect('/admin/users');
        }
        $users = new User();
        if ($users->findByPhone($data['phone'])) {
            flash('error', 'Phone number already registered.');
            $this->redirect('/admin/users');
        }
        $users->createCollector($data);
        flash('success', 'Collector added. They now appear on the Collectors page.');
        $this->redirect('/admin/users');
    }

    public function promotions(): void
    {
        $user = $this->admin();
        $this->view('admin/promotions', [
            'title' => 'Promotions',
            'user' => $user,
            'promotions' => (new Promotion())->all('starts_at DESC'),
            'zones' => (new Zone())->active(),
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function savePromotion(): void
    {
        $this->admin();
        verify_csrf();
        (new Promotion())->createPromo([
            'title' => trim((string)$this->input('title')),
            'description' => trim((string)$this->input('description')),
            'type' => (string)$this->input('type'),
            'value' => (float)$this->input('value'),
            'starts_at' => (string)$this->input('starts_at'),
            'ends_at' => (string)$this->input('ends_at'),
            'target_zone_id' => (int)$this->input('target_zone_id') ?: null,
        ]);
        flash('success', 'Promotion created.');
        $this->redirect('/admin/promotions');
    }

    public function billing(): void
    {
        $user = $this->admin();
        $db = \App\Core\Database::pdo();
        $invoices = $db->query(
            'SELECT i.*, u.full_name, u.phone FROM invoices i JOIN users u ON u.id = i.customer_id ORDER BY i.generated_at DESC LIMIT 100'
        )->fetchAll();
        $this->view('admin/billing', [
            'title' => 'Billing',
            'user' => $user,
            'invoices' => $invoices,
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function runBilling(): void
    {
        $this->admin();
        verify_csrf();
        $month = trim((string)$this->input('billing_month', date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            flash('error', 'Choose a valid billing month.');
            $this->redirect('/admin/billing');
        }
        $result = (new Invoice())->runMonthlyBilling($month);
        $invoices = (new Invoice())->forMonth($month);
        if (!$invoices) {
            flash('error', 'No wet-waste charges for ' . $month . '. Collect and confirm wet waste first, then generate.');
            $this->redirect('/admin/billing');
        }
        $created = (int)$result['created'];
        header('X-GreenLoop-Created: ' . $created);
        (new InvoicePdf())->streamMonthPack($invoices, $month);
    }

    public function invoicePdf(string $id): void
    {
        $this->admin();
        $invoice = (new Invoice())->detailed((int)$id);
        if (!$invoice) {
            flash('error', 'Invoice not found.');
            $this->redirect('/admin/billing');
        }
        (new InvoicePdf())->streamInvoice($invoice);
    }

    public function disputes(): void
    {
        $user = $this->admin();
        $this->view('admin/disputes', [
            'title' => 'Disputes',
            'user' => $user,
            'disputes' => (new Dispute())->openAll(),
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function resolveDispute(string $id): void
    {
        $this->admin();
        verify_csrf();
        (new Dispute())->resolve(
            (int)$id,
            (string)$this->input('status', 'RESOLVED'),
            trim((string)$this->input('resolution_note'))
        );
        flash('success', 'Dispute updated.');
        $this->redirect('/admin/disputes');
    }

    public function reports(): void
    {
        $user = $this->admin();
        $data = $this->reportData();
        $this->view('admin/reports', [
            'title' => 'Reports',
            'user' => $user,
            'byCategory' => $data['byCategory'],
            'pickupStats' => $data['pickupStats'],
            'paidOut' => $data['paidOut'],
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function reportCsv(): void
    {
        $this->admin();
        $rows = $this->reportData()['byCategory'];
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="GreenLoop-collection-report.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Category', 'kg', 'Amount']);
        foreach ($rows as $row) {
            fputcsv($out, [
                (string)$row['name'],
                number_format((float)$row['kg'], 2, '.', ''),
                number_format((float)$row['amount'], 2, '.', ''),
            ]);
        }
        fclose($out);
        exit;
    }

    public function reportPdf(): void
    {
        $this->admin();
        $data = $this->reportData();
        (new InvoicePdf())->streamCollectionReport($data['byCategory'], [
            'collected' => (int)$data['pickupStats']['collected'],
            'paid_out' => $data['paidOut'],
        ]);
    }

    private function reportData(): array
    {
        $db = \App\Core\Database::pdo();
        $byCategory = $db->query(
            "SELECT wc.name, SUM(ci.weight_kg) AS kg, SUM(ci.amount) AS amount
             FROM collection_items ci
             JOIN waste_categories wc ON wc.id = ci.waste_category_id
             GROUP BY wc.id
             ORDER BY kg DESC"
        )->fetchAll();
        return [
            'byCategory' => $byCategory,
            'pickupStats' => (new PickupRequest())->stats(),
            'paidOut' => (new Wallet())->totalPaidOut(),
        ];
    }
}
