<?php

namespace App\DTOs\AuditLog;

use App\Enums\AuditLog\AuditAction;
use App\Enums\AuditLog\AuditModule;
use Illuminate\Database\Eloquent\Model;

readonly class AuditLogData
{
    public function __construct(
        public ?Model $actor,
        public ?string $userType,
        public AuditAction $action,
        public AuditModule $module,
        public string $description,
        public ?Model $subject = null,
        public ?array $oldValues = null,
        public ?array $newValues = null,
        public ?string $ipAddress = null,
        public ?string $userAgent = null,
    ) {}
}
