<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CollectionService;
use App\Models\CollectorProfile;
use App\Models\PickupRequest;
use App\Models\WasteCategory;

class CollectorController extends Controller
{
    private function profile(): array
    {
        $user = $this->requireRole(['COLLECTOR']);
        $profile = (new CollectorProfile())->byUserId((int)$user['id']);
        if (!$profile) {
            flash('error', 'Collector profile not found.');
            $this->redirect('/login');
        }
        return [$user, $profile];
    }

    public function dashboard(): void
    {
        [$user, $profile] = $this->profile();
        $model = new PickupRequest();
        $this->view('collector/dashboard', [
            'title' => 'Collector hub',
            'user' => $user,
            'profile' => $profile,
            'openJobs' => $model->openJobs($profile['zone_id'] ? (int)$profile['zone_id'] : null),
            'myJobs' => $model->assignedToCollector((int)$profile['id']),
            'completed' => (new CollectorProfile())->completedCount((int)$profile['id']),
            'layout_portal' => 'collector',
        ], 'layouts/portal');
    }

    public function toggleDuty(): void
    {
        [, $profile] = $this->profile();
        verify_csrf();
        (new CollectorProfile())->toggleDuty((int)$profile['id']);
        flash('success', 'Duty status updated.');
        $this->redirect('/collector');
    }

    public function jobs(): void
    {
        [$user, $profile] = $this->profile();
        $model = new PickupRequest();
        $this->view('collector/jobs', [
            'title' => 'Job queue',
            'user' => $user,
            'profile' => $profile,
            'openJobs' => $model->openJobs($profile['zone_id'] ? (int)$profile['zone_id'] : null),
            'myJobs' => $model->assignedToCollector((int)$profile['id']),
            'layout_portal' => 'collector',
        ], 'layouts/portal');
    }

    public function acceptJob(string $id): void
    {
        [, $profile] = $this->profile();
        verify_csrf();
        if (!(int)$profile['is_on_duty']) {
            flash('error', 'Turn on duty before you accept jobs.');
            $this->redirect('/collector/jobs');
        }
        (new PickupRequest())->accept((int)$id, (int)$profile['id']);
        flash('success', 'Job accepted.');
        $this->redirect('/collector/jobs/' . $id);
    }

    public function jobDetail(string $id): void
    {
        [$user, $profile] = $this->profile();
        $pickup = (new PickupRequest())->detail((int)$id);
        if (!$pickup) {
            flash('error', 'Job not found.');
            $this->redirect('/collector/jobs');
        }
        $this->view('collector/job_detail', [
            'title' => 'Job #' . $id,
            'user' => $user,
            'profile' => $profile,
            'pickup' => $pickup,
            'categories' => (new WasteCategory())->withCurrentRates(
                $pickup['zone_id'] ? (int)$pickup['zone_id'] : null
            ),
            'items' => (new PickupRequest())->items((int)$id),
            'layout_portal' => 'collector',
        ], 'layouts/portal');
    }

    public function completeJob(string $id): void
    {
        [, $profile] = $this->profile();
        verify_csrf();
        $weights = $_POST['weights'] ?? [];
        try {
            $result = (new CollectionService())->completePickup((int)$id, $weights);
            flash(
                'success',
                'Pickup completed. Recyclables credited ' . money($result['credit']) .
                '. Wet-waste charges added ' . money($result['non_recyclable_accrual']) . '.'
            );
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/collector/jobs/' . $id);
    }

    public function earnings(): void
    {
        [$user, $profile] = $this->profile();
        $this->view('collector/earnings', [
            'title' => 'Earnings',
            'user' => $user,
            'profile' => $profile,
            'summary' => (new CollectorProfile())->earningsSummary((int)$profile['id']),
            'layout_portal' => 'collector',
        ], 'layouts/portal');
    }
}
