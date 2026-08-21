<?php

namespace App\Models;

use App\Core\Model;

class Dispute extends Model
{
    protected string $table = 'disputes';

    public function forUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT * FROM disputes WHERE raised_by_id = ? ORDER BY created_at DESC',
            [$userId]
        );
    }

    public function openAll(): array
    {
        return $this->fetchAll(
            'SELECT d.*, u.full_name, u.phone
             FROM disputes d
             JOIN users u ON u.id = d.raised_by_id
             ORDER BY FIELD(d.status, \'OPEN\',\'IN_REVIEW\',\'RESOLVED\',\'REJECTED\'), d.created_at DESC'
        );
    }

    public function raise(array $data): int
    {
        return $this->insert(
            'INSERT INTO disputes (raised_by_id, pickup_request_id, invoice_id, reason, status)
             VALUES (?, ?, ?, ?, \'OPEN\')',
            [
                $data['raised_by_id'],
                $data['pickup_request_id'] ?: null,
                $data['invoice_id'] ?: null,
                $data['reason'],
            ]
        );
    }

    public function resolve(int $id, string $status, string $note): void
    {
        $this->exec(
            'UPDATE disputes SET status = ?, resolution_note = ?, resolved_at = NOW() WHERE id = ?',
            [$status, $note, $id]
        );
    }
}
