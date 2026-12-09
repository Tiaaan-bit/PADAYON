<?php

namespace App\Listeners;

use App\Actions\AuditLog\RecordAuditLog;
use App\DTOs\AuditLog\AuditLogData;
use App\Enums\AuditLog\AuditAction;
use App\Enums\AuditLog\AuditModule;
use App\Support\AuditLog\ResolveAuditUserType;
use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Model;

class RecordSuccessfulLogout
{
    public function __construct(private RecordAuditLog $recordAuditLog, private ResolveAuditUserType $userTypeResolver) {}

    public function handle(Logout $event): void
    {
        $user = $event->user instanceof Model ? $event->user : null;

        $this->recordAuditLog->execute(new AuditLogData(actor: $user, userType: $this->userTypeResolver->resolve($user, $event->guard), action: AuditAction::LOGOUT, module: AuditModule::AUTHENTICATION, description: 'Successfully logged out.'));
    }
}
