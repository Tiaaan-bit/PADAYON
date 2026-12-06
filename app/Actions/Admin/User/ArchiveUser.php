<?php

namespace App\Actions\Admin\User;

use App\Enums\Admin\User\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ArchiveUser
{
    public function execute(User $user): void
    {
        if (!$user->isUser()) {
            abort(404);
        }

        if ($user->status !== UserStatus::PENDING) {
            throw ValidationException::withMessages([
                'user' => 'Please deactivate this customer before archiving.',
            ]);
        }

        DB::transaction(function () use ($user) {
            $user
                ->forceFill([
                    'archived_by' => Auth::id(),
                    'is_online' => false,
                ])
                ->save();

            $user->delete();
        });
    }
}
