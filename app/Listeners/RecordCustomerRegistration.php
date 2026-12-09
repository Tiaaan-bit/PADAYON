<?php

namespace App\Listeners;

use App\Actions\AuditLog\RecordAuditLog;
use App\DTOs\AuditLog\AuditLogData;
use App\Enums\AuditLog\AuditAction;
use App\Enums\AuditLog\AuditModule;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\Model;

class RecordCustomerRegistration
{
    public function __construct(private RecordAuditLog $recordAuditLog) {}

    public function handle(Registered $event): void
    {
        $user = $event->user instanceof Model ? $event->user : null;

        $this->recordAuditLog->execute(new AuditLogData(actor: $user, userType: 'customer', action: AuditAction::CREATED, module: AuditModule::AUTHENTICATION, description: 'Registered a new customer account.', subject: $user));
    }
}
