<?php

namespace App\Actions\Admin\User;

use App\Enums\Admin\User\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RestoreUser
{
    public function execute(User $user): void
    {
        DB::transaction(function () use ($user) {
            $user->restore();

            $user
                ->forceFill([
                    'status' => UserStatus::PENDING,

                    // Require email verification again
                    'email_verified_at' => null,
                    'email_verification_code' => null,
                    'email_verification_code_expires_at' => null,

                    // Keep admin approval requirement
                    'requires_admin_reactivation' => true,

                    'archived_by' => null,
                    'is_online' => false,
                ])
                ->save();
        });
    }
}
