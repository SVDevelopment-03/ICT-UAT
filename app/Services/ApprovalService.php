<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\ApprovalLog;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

class ApprovalService
{
    protected function userId(): ?int
    {
        return Filament::auth()->id();
    }

    public function submit(Model $model): void
    {
        if (! $this->userId()) return;

        $model->approval->update([
            'status'       => 'pending',
            'submitted_at' => now(),
        ]);

        ApprovalLog::create([
            'approval_id'  => $model->approval->id,
            'action'       => 'submitted',
            'performed_by' => $this->userId(),
        ]);
    }

    public function approve(Approval $approval): void
    {
        if (! $this->userId()) return;

        $approval->update([
            'status'      => 'approved',
            'approved_by' => $this->userId(),
            'approved_at' => now(),
        ]);

        ApprovalLog::create([
            'approval_id'  => $approval->id,
            'action'       => 'approved',
            'performed_by' => $this->userId(),
        ]);
    }

    public function reject(Approval $approval, ?string $remarks = null): void
    {
        if (! $this->userId()) return;

        $approval->update([
            'status' => 'rejected',
        ]);

        ApprovalLog::create([
            'approval_id'  => $approval->id,
            'action'       => 'rejected',
            'remarks'      => $remarks,
            'performed_by' => $this->userId(),
        ]);
    }
}
