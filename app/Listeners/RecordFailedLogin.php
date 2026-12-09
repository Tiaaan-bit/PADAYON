<?php

namespace App\Listeners;

use App\Actions\AuditLog\RecordAuditLog;
use App\DTOs\AuditLog\AuditLogData;
use App\Enums\AuditLog\AuditAction;
use App\Enums\AuditLog\AuditModule;
use App\Support\AuditLog\ResolveAuditUserType;
use Illuminate\Auth\Events\Failed;

class RecordFailedLogin
{
    public function __construct(private RecordAuditLog $recordAuditLog, private ResolveAuditUserType $userTypeResolver) {}

    public function handle(Failed $event): void
    {
        $this->recordAuditLog->execute(
            new AuditLogData(
                actor: null,
                userType: $this->userTypeResolver->resolve(null, $event->guard),
                action: AuditAction::FAILED_LOGIN,
                module: AuditModule::AUTHENTICATION,
                description: 'Failed login attempt.',
                newValues: [
                    'email' => $event->credentials['email'] ?? null,
                ],
            ),
        );
    }
}
