<?php

namespace App\Listeners;

use App\Actions\AuditLog\RecordAuditLog;
use App\DTOs\AuditLog\AuditLogData;
use App\Enums\AuditLog\AuditAction;
use App\Enums\AuditLog\AuditModule;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Database\Eloquent\Model;

class RecordPasswordReset
{
    public function __construct(private RecordAuditLog $recordAuditLog) {}

    public function handle(PasswordReset $event): void
    {
        $user = $event->user instanceof Model ? $event->user : null;

        $this->recordAuditLog->execute(new AuditLogData(actor: $user, userType: 'customer', action: AuditAction::UPDATED, module: AuditModule::AUTHENTICATION, description: 'Successfully reset account password.', subject: $user));
    }
}
