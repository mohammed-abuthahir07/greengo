<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Address;
use App\Models\Dispute;
use App\Models\Invoice;
use App\Models\PickupRequest;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Wallet;
use App\Services\InvoicePdf;

class CustomerController extends Controller
{
    public function dashboard(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $pickups = (new PickupRequest())->forCustomer((int)$user['id']);
        $wallet = (new Wallet())->forUser((int)$user['id']);
        $accrual = (new Invoice())->currentAccrual((int)$user['id']);
        $address = (new Address())->defaultForUser((int)$user['id']);

        $this->view('customer/dashboard', [
            'title' => 'Dashboard',
            'user' => $user,
            'pickups' => $pickups,
            'wallet' => $wallet,
            'accrual' => $accrual,
            'address' => $address,
            'layout_portal' => 'customer',
        ], 'layouts/portal');
    }

    public function pickupForm(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $addresses = (new Address())->forUser((int)$user['id']);
        $this->view('customer/pickup', [
            'title' => 'Request pickup',
            'user' => $user,
            'addresses' => $addresses,
            'layout_portal' => 'customer',
        ], 'layouts/portal');
    }

    public function requestPickup(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        verify_csrf();

        $type = (string)$this->input('request_type', 'INSTANT');
        $scheduled = null;
        if ($type === 'NEXT_DAY') {
            $scheduled = date('Y-m-d 09:00:00', strtotime('+1 day'));
        } elseif ($type === 'RECURRING') {
            $scheduled = date('Y-m-d 09:00:00', strtotime('next monday'));
        }

        (new PickupRequest())->createRequest([
            'customer_id' => (int)$user['id'],
            'address_id' => (int)$this->input('address_id'),
            'request_type' => $type,
            'scheduled_for' => $scheduled,
            'notes' => trim((string)$this->input('notes')),
        ]);

        flash('success', 'Pickup requested.');
        $this->redirect('/app');
    }

    public function wallet(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $wallet = (new Wallet())->forUser((int)$user['id']);
        $txns = $wallet ? (new Wallet())->transactions((int)$wallet['id']) : [];
        $this->view('customer/wallet', [
            'title' => 'Wallet',
            'user' => $user,
            'wallet' => $wallet,
            'transactions' => $txns,
            'layout_portal' => 'customer',
        ], 'layouts/portal');
    }

    public function bills(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $this->view('customer/bills', [
            'title' => 'Bills',
            'user' => $user,
            'invoices' => (new Invoice())->forCustomer((int)$user['id']),
            'accrual' => (new Invoice())->currentAccrual((int)$user['id']),
            'layout_portal' => 'customer',
        ], 'layouts/portal');
    }

    public function invoicePdf(string $id): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $invoice = (new Invoice())->detailed((int)$id);
        if (!$invoice || (int)$invoice['customer_id'] !== (int)$user['id']) {
            flash('error', 'Invoice not found.');
            $this->redirect('/app/bills');
        }
        (new InvoicePdf())->streamInvoice($invoice);
    }

    public function tracking(string $id): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $pickup = (new PickupRequest())->detail((int)$id);
        if (!$pickup || (int)$pickup['customer_id'] !== (int)$user['id']) {
            flash('error', 'Pickup not found.');
            $this->redirect('/app');
        }
        $this->view('customer/tracking', [
            'title' => 'Tracking',
            'user' => $user,
            'pickup' => $pickup,
            'layout_portal' => 'customer',
        ], 'layouts/portal');
    }

    public function offers(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $this->view('customer/offers', [
            'title' => 'Offers',
            'user' => $user,
            'promotions' => (new Promotion())->active(),
            'layout_portal' => 'customer',
        ], 'layouts/portal');
    }

    public function disputes(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $this->view('customer/disputes', [
            'title' => 'Disputes',
            'user' => $user,
            'disputes' => (new Dispute())->forUser((int)$user['id']),
            'pickups' => (new PickupRequest())->forCustomer((int)$user['id']),
            'layout_portal' => 'customer',
        ], 'layouts/portal');
    }

    public function raiseDispute(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        verify_csrf();
        (new Dispute())->raise([
            'raised_by_id' => (int)$user['id'],
            'pickup_request_id' => (int)$this->input('pickup_request_id') ?: null,
            'invoice_id' => null,
            'reason' => trim((string)$this->input('reason')),
        ]);
        flash('success', 'Dispute submitted. Our team will review it.');
        $this->redirect('/app/disputes');
    }

    public function profile(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        $this->view('customer/profile', [
            'title' => 'Profile',
            'user' => $user,
            'addresses' => (new Address())->forUser((int)$user['id']),
            'layout_portal' => 'customer',
        ], 'layouts/portal');
    }

    public function updateProfile(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        verify_csrf();
        (new User())->updateProfile((int)$user['id'], [
            'full_name' => trim((string)$this->input('full_name')),
            'email' => trim((string)$this->input('email')),
            'language' => $this->input('language', 'en'),
            'wallet_offset_opt_in' => $this->input('wallet_offset_opt_in'),
        ]);
        flash('success', 'Profile updated.');
        $this->redirect('/app/profile');
    }

    public function ratePickup(): void
    {
        $user = $this->requireRole(['CUSTOMER']);
        verify_csrf();
        // Simple rating insert via PDO helper in PickupRequest context
        $pickupId = (int)$this->input('pickup_request_id');
        $stars = max(1, min(5, (int)$this->input('stars')));
        $comment = trim((string)$this->input('comment'));
        $pickup = (new PickupRequest())->detail($pickupId);
        if ($pickup && (int)$pickup['customer_id'] === (int)$user['id'] && $pickup['collector_id']) {
            $db = \App\Core\Database::pdo();
            $cp = $db->prepare('SELECT user_id FROM collector_profiles WHERE id = ?');
            $cp->execute([(int)$pickup['collector_id']]);
            $collectorUserId = (int)($cp->fetch()['user_id'] ?? 0);
            if ($collectorUserId) {
                $db->prepare(
                    'INSERT IGNORE INTO ratings (pickup_request_id, given_by_id, received_by_id, stars, comment)
                     VALUES (?, ?, ?, ?, ?)'
                )->execute([$pickupId, $user['id'], $collectorUserId, $stars, $comment]);
            }
        }
        flash('success', 'Thanks for your rating.');
        $this->redirect('/app');
    }
}
