<?php

namespace App\Services\Auth;

use App\Enums\Admin\User\UserStatus;
use App\Models\User;
use Illuminate\Auth\Events\Verified;

class EmailVerificationService
{
    public function resend(User $user): bool
    {
        if ($user->hasVerifiedEmail()) {
            return false;
        }

        $user->sendEmailVerificationNotification();

        return true;
    }

    public function verify(User $user, string $code): bool
    {
        if ($user->hasVerifiedEmail() || !$user->email_verification_code || !$user->email_verification_code_expires_at || now()->greaterThan($user->email_verification_code_expires_at) || $code !== $user->email_verification_code) {
            return false;
        }

        $user
            ->forceFill([
                'email_verified_at' => now(),

                // Preserve admin reactivation rules.
                'status' => $user->requires_admin_reactivation ? UserStatus::PENDING : UserStatus::ACTIVE,

                'email_verification_code' => null,
                'email_verification_code_expires_at' => null,
            ])
            ->save();

        // Explicitly dispatch Laravel's verification event.
        event(new Verified($user));

        return true;
    }
}
