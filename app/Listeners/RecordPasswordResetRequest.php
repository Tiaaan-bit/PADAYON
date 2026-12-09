<?php

namespace App\Listeners;

use App\Actions\AuditLog\RecordAuditLog;
use App\DTOs\AuditLog\AuditLogData;
use App\Enums\AuditLog\AuditAction;
use App\Enums\AuditLog\AuditModule;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Database\Eloquent\Model;

class RecordPasswordResetRequest
{
    public function __construct(private RecordAuditLog $recordAuditLog) {}

    public function handle(PasswordResetLinkSent $event): void
    {
        $user = $event->user instanceof Model ? $event->user : null;

        $this->recordAuditLog->execute(new AuditLogData(actor: null, userType: 'guest', action: AuditAction::PASSWORD_RESET_REQUESTED, module: AuditModule::AUTHENTICATION, description: 'Requested a password reset.', subject: $user));
    }
}
