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
                'status' => UserStatus::ACTIVE,
                'requires_admin_reactivation' => false,
                'email_verification_code' => null,
                'email_verification_code_expires_at' => null,
            ])
            ->save();

        event(new Verified($user));

        return true;
    }
}
