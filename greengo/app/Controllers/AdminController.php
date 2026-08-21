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
            'title' => 'Admin Dashboard',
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
            'title' => 'Rate Cards',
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
        flash('success', 'New rate version saved (history preserved).');
        $this->redirect('/admin/rates');
    }

    public function users(): void
    {
        $user = $this->admin();
        $this->view('admin/users', [
            'title' => 'Users',
            'user' => $user,
            'users' => (new User())->listByRole(),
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
            'title' => 'Billing Engine',
            'user' => $user,
            'invoices' => $invoices,
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }

    public function runBilling(): void
    {
        $this->admin();
        verify_csrf();
        $month = (string)$this->input('billing_month', date('Y-m', strtotime('first day of last month')));
        $result = (new Invoice())->runMonthlyBilling($month);
        flash('success', "Billing complete for {$result['month']}: {$result['created']} invoice(s) created.");
        $this->redirect('/admin/billing');
    }

    public function disputes(): void
    {
        $user = $this->admin();
        $this->view('admin/disputes', [
            'title' => 'Dispute Console',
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
        $db = \App\Core\Database::pdo();
        $byCategory = $db->query(
            "SELECT wc.name, SUM(ci.weight_kg) AS kg, SUM(ci.amount) AS amount
             FROM collection_items ci
             JOIN waste_categories wc ON wc.id = ci.waste_category_id
             GROUP BY wc.id
             ORDER BY kg DESC"
        )->fetchAll();
        $this->view('admin/reports', [
            'title' => 'Reports',
            'user' => $user,
            'byCategory' => $byCategory,
            'pickupStats' => (new PickupRequest())->stats(),
            'paidOut' => (new Wallet())->totalPaidOut(),
            'layout_portal' => 'admin',
        ], 'layouts/portal');
    }
}
