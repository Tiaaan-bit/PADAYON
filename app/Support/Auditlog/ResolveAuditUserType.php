<?php

namespace App\Support\AuditLog;

use BackedEnum;
use Illuminate\Database\Eloquent\Model;

class ResolveAuditUserType
{
    public function resolve(?Model $user, string $guard): string
    {
        if ($user) {
            if (isset($user->role)) {
                $role = $user->role instanceof BackedEnum
                    ? $user->role->value
                    : $user->role;

                return match ($role) {
                    'admin' => 'admin',
                    'staff' => 'staff',
                    'user' => 'customer',
                    default => 'unknown',
                };
            }

            return match (class_basename($user)) {
                'Therapists', 'Therapist' => 'therapist',
                'Staff' => 'staff',
                default => 'unknown',
            };
        }

        return 'unknown';
    }
}
