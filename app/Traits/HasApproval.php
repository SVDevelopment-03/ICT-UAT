<?php

namespace App\Traits;

use App\Models\Approval;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

trait HasApproval
{
    // protected static function bootHasApproval(): void
    // {
    //     static::created(function (Model $model) {
    //         $user = Filament::auth()->user();

    //         if (! $user) {
    //             return;
    //         }

    //         $model->approval()->create([
    //             'module'     => strtolower(class_basename($model)),
    //             'created_by' => $user->id,
    //             'status'     => 'draft',
    //         ]);
    //     });
    //     // static::updating(function (Model $model) {
    //     //     if (! $model->approval) {
    //     //         return;
    //     //     }

    //     //     // Force re-approval if already approved
    //     //     if ($model->approval->status === 'approved') {
    //     //         $model->approval->update([
    //     //             'status' => 'pending',
    //     //             'approved_by' => null,
    //     //             'approved_at' => null,
    //     //         ]);
    //     //     }
    //     // });

    //     static::created(function (Model $model) {
    //         $user = Filament::auth()->user();

    //         if (! $user) {
    //             return;
    //         }

    //         $model->approval()->create([
    //             'module'     => strtolower(class_basename($model)),
    //             'created_by' => $user->id,
    //             'status'     => 'draft',
    //         ]);
    //     });
    // }



    // protected static function bootHasApproval(): void
    // {
    //     static::created(function (Model $model) {

    //         $user = Filament::auth()->user();

    //         if (! $user) return;

    //         // ✅ SUPER ADMIN OR APPROVER → AUTO APPROVE + AUTO PUBLISH
    //         if (
    //             $user->hasRole('super_admin') ||
    //             \App\Support\ApprovalHelper::userIsApprover('property')
    //         ) {

    //             $model->approval()->create([
    //                 'module'      => strtolower(class_basename($model)),
    //                 'created_by'  => $user->id,
    //                 'status'      => 'approved',
    //                 'approved_by' => $user->id,
    //                 'approved_at' => now(),
    //             ]);

    //             // ✅ Auto publish property
    //             $model->update([
    //                 'status'       => 'published',
    //                 'published_at' => now(),
    //             ]);

    //             return; // 🚀 IMPORTANT: stop here
    //         }

    //         // ❌ NORMAL USER → DRAFT
    //         $model->approval()->create([
    //             'module'     => strtolower(class_basename($model)),
    //             'created_by' => $user->id,
    //             'status'     => 'draft',
    //         ]);
    //     });
    // }


    protected static function bootHasApproval(): void
    {
        static::created(function (Model $model) {

            $user = Filament::auth()->user();
            if (! $user) return;

            $module = strtolower(class_basename($model));

            // ✅ AUTO APPROVE (Super Admin + Approver)
            if (
                $user->hasRole('super_admin') ||
                \App\Support\ApprovalHelper::userIsApprover($module)
            ) {

                $model->approval()->create([
                    'module'      => $module,
                    'created_by'  => $user->id,
                    'status'      => 'approved',
                    'approved_by' => $user->id,
                    'approved_at' => now(),
                ]);

                // ✅ Only if model has these fields
                if (in_array('status', $model->getFillable())) {
                    $model->update([
                        'status'       => 'published',
                        'published_at' => now(),
                    ]);
                }

                return;
            }

            // ❌ NORMAL FLOW
            $model->approval()->create([
                'module'     => $module,
                'created_by' => $user->id,
                'status'     => 'draft',
            ]);
        });
    }
    public function approval()
    {
        return $this->morphOne(Approval::class, 'approvable');
    }
}
