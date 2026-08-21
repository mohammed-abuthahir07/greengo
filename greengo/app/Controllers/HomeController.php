<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Promotion;
use App\Models\WasteCategory;
use App\Models\Wallet;
use App\Models\PickupRequest;

class HomeController extends Controller
{
    public function index(): void
    {
        $stats = [
            'kg_recycled' => 12840,
            'paid_out' => (new Wallet())->totalPaidOut() + 84250,
            'co2_saved' => 3120,
            'households' => 1850,
        ];
        $this->view('home/index', [
            'title' => 'GreenLoop — Waste to Wallet',
            'stats' => $stats,
            'promotions' => (new Promotion())->active(),
        ]);
    }

    public function howItWorks(): void
    {
        $this->view('home/how', ['title' => 'How It Works']);
    }

    public function pricing(): void
    {
        $this->view('home/pricing', [
            'title' => 'Rate Card',
            'categories' => (new WasteCategory())->withCurrentRates(),
        ]);
    }

    public function offers(): void
    {
        $this->view('home/offers', [
            'title' => 'Offers & Promotions',
            'promotions' => (new Promotion())->active(),
        ]);
    }

    public function partners(): void
    {
        $this->view('home/partners', ['title' => 'Become a Collector']);
    }

    public function impact(): void
    {
        $pickupStats = (new PickupRequest())->stats();
        $this->view('home/impact', [
            'title' => 'Impact',
            'pickupStats' => $pickupStats,
            'paidOut' => (new Wallet())->totalPaidOut(),
        ]);
    }

    public function contact(): void
    {
        $this->view('home/contact', ['title' => 'Contact & FAQ']);
    }
}
