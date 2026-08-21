<?php

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\CustomerController;
use App\Controllers\CollectorController;
use App\Controllers\AdminController;

/** @var \App\Core\Router $router */

// Marketing
$router->get('/', [HomeController::class, 'index']);
$router->get('/how-it-works', [HomeController::class, 'howItWorks']);
$router->get('/pricing', [HomeController::class, 'pricing']);
$router->get('/offers', [HomeController::class, 'offers']);
$router->get('/partners', [HomeController::class, 'partners']);
$router->get('/impact', [HomeController::class, 'impact']);
$router->get('/contact', [HomeController::class, 'contact']);

// Auth
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// Customer portal
$router->get('/app', [CustomerController::class, 'dashboard']);
$router->get('/app/pickup', [CustomerController::class, 'pickupForm']);
$router->post('/app/pickup', [CustomerController::class, 'requestPickup']);
$router->get('/app/wallet', [CustomerController::class, 'wallet']);
$router->get('/app/bills', [CustomerController::class, 'bills']);
$router->get('/app/bills/{id}/pdf', [CustomerController::class, 'invoicePdf']);
$router->get('/app/tracking/{id}', [CustomerController::class, 'tracking']);
$router->get('/app/offers', [CustomerController::class, 'offers']);
$router->get('/app/disputes', [CustomerController::class, 'disputes']);
$router->post('/app/disputes', [CustomerController::class, 'raiseDispute']);
$router->get('/app/profile', [CustomerController::class, 'profile']);
$router->post('/app/profile', [CustomerController::class, 'updateProfile']);
$router->post('/app/rate', [CustomerController::class, 'ratePickup']);

// Collector portal
$router->get('/collector', [CollectorController::class, 'dashboard']);
$router->post('/collector/duty', [CollectorController::class, 'toggleDuty']);
$router->get('/collector/jobs', [CollectorController::class, 'jobs']);
$router->post('/collector/jobs/{id}/accept', [CollectorController::class, 'acceptJob']);
$router->get('/collector/jobs/{id}', [CollectorController::class, 'jobDetail']);
$router->post('/collector/jobs/{id}/complete', [CollectorController::class, 'completeJob']);
$router->get('/collector/earnings', [CollectorController::class, 'earnings']);

// Admin panel
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/zones', [AdminController::class, 'zones']);
$router->post('/admin/zones', [AdminController::class, 'saveZone']);
$router->get('/admin/rates', [AdminController::class, 'rates']);
$router->post('/admin/rates', [AdminController::class, 'saveRate']);
$router->get('/admin/users', [AdminController::class, 'users']);
$router->post('/admin/users/{id}/toggle', [AdminController::class, 'toggleUser']);
$router->post('/admin/users/collectors', [AdminController::class, 'saveCollector']);
$router->get('/admin/promotions', [AdminController::class, 'promotions']);
$router->post('/admin/promotions', [AdminController::class, 'savePromotion']);
$router->get('/admin/billing', [AdminController::class, 'billing']);
$router->post('/admin/billing/run', [AdminController::class, 'runBilling']);
$router->get('/admin/invoices/{id}/pdf', [AdminController::class, 'invoicePdf']);
$router->get('/admin/disputes', [AdminController::class, 'disputes']);
$router->post('/admin/disputes/{id}', [AdminController::class, 'resolveDispute']);
$router->get('/admin/reports', [AdminController::class, 'reports']);
$router->get('/admin/reports/csv', [AdminController::class, 'reportCsv']);
$router->get('/admin/reports/pdf', [AdminController::class, 'reportPdf']);
