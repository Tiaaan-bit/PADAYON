<?php

namespace App\Listeners;

use App\Actions\AuditLog\RecordAuditLog;
use App\DTOs\AuditLog\AuditLogData;
use App\Enums\AuditLog\AuditAction;
use App\Enums\AuditLog\AuditModule;
use App\Support\AuditLog\ResolveAuditUserType;
use Illuminate\Auth\Events\Login;
use Illuminate\Database\Eloquent\Model;

class RecordSuccessfulLogin
{
    public function __construct(private RecordAuditLog $recordAuditLog, private ResolveAuditUserType $userTypeResolver) {}

    public function handle(Login $event): void
    {
        $user = $event->user instanceof Model ? $event->user : null;

        $this->recordAuditLog->execute(new AuditLogData(actor: $user, userType: $this->userTypeResolver->resolve($user, $event->guard), action: AuditAction::LOGIN, module: AuditModule::AUTHENTICATION, description: 'Successfully logged in.'));
    }
}
