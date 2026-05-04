<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Approval;
use App\Models\ApprovalLog;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class ApprovalStats extends BaseWidget
{
    use HasWidgetShield;
    protected function getColumns(): int
    {
        return 6;
    }
    protected function getStats(): array
    {
        $user = auth()->user();
        $userId = $user->id;

        $stats = [];

        // =========================
        // CREATOR STATS (MY REQUESTS)
        // =========================
        $submitted = Approval::where('created_by', $userId)->count();

        if ($submitted > 0) {

            $approved = Approval::where('created_by', $userId)
                ->where('status', 'approved')
                ->count();

            $rejected = Approval::where('created_by', $userId)
                ->where('status', 'rejected')
                ->count();

            $pending = Approval::where('created_by', $userId)
                ->where('status', 'pending')
                ->count();

            // $stats[] = Stat::make('My Submissions', $submitted)
            //     ->color('info');

            // $stats[] = Stat::make('My Approved', $approved)
            //     ->color('success');

            // $stats[] = Stat::make('My Rejected', $rejected)
            //     ->color('danger');

            // $stats[] = Stat::make('My Pending', $pending)
            //     ->color('warning');
        }

        // =========================
        // APPROVER STATS (MY ACTIONS)
        // =========================
        $approvedByYou = ApprovalLog::where('performed_by', $userId)
            ->where('action', 'approved')
            ->count();

        $rejectedByYou = ApprovalLog::where('performed_by', $userId)
            ->where('action', 'rejected')
            ->count();

        // if ($approvedByYou > 0 || $rejectedByYou > 0) {

        //     $stats[] = Stat::make('Approved By Me', $approvedByYou)
        //         ->color('success');

        //     $stats[] = Stat::make('Rejected By Me', $rejectedByYou)
        //         ->color('danger');
        // }

        // =========================
        // GLOBAL PENDING (ONLY IF CAN APPROVE)
        // =========================
        if ($user->can('update_approval')) {

            $pendingApprovals = Approval::where('status', 'pending')->count();

            $stats[] = Stat::make('Pending To Approve', $pendingApprovals)
                ->color('warning');
        }

        return $stats;
    }
}
