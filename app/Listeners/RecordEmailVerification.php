<?php

namespace App\Listeners;

use App\Actions\AuditLog\RecordAuditLog;
use App\DTOs\AuditLog\AuditLogData;
use App\Enums\AuditLog\AuditAction;
use App\Enums\AuditLog\AuditModule;
use Illuminate\Auth\Events\Verified;
use Illuminate\Database\Eloquent\Model;

class RecordEmailVerification
{
    public function __construct(private RecordAuditLog $recordAuditLog) {}

    public function handle(Verified $event): void
    {
        $user = $event->user instanceof Model ? $event->user : null;

        $this->recordAuditLog->execute(new AuditLogData(actor: $user, userType: 'customer', action: AuditAction::VERIFIED, module: AuditModule::AUTHENTICATION, description: 'Verified customer email address.', subject: $user));
    }
}
