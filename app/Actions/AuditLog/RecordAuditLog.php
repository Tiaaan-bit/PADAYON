<?php

namespace App\Actions\AuditLog;

use App\DTOs\AuditLog\AuditLogData;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class RecordAuditLog
{
    /**
     * Record an application activity.
     */
    public function execute(AuditLogData $data): AuditLog
    {
        return AuditLog::create([
            'actor_type' => $data->actor?->getMorphClass(),
            'actor_id' => $data->actor?->getKey(),

            'subject_type' => $data->subject?->getMorphClass(),
            'subject_id' => $data->subject?->getKey(),

            'user_type' => $data->userType,

            'action' => $data->action->value,
            'module' => $data->module->value,

            'description' => $data->description,

            'old_values' => $this->sanitizeValues($data->oldValues),
            'new_values' => $this->sanitizeValues($data->newValues),

            'ip_address' => $data->ipAddress ?? Request::ip(),
            'user_agent' => $data->userAgent ?? Request::userAgent(),
        ]);
    }

    /**
     * Remove sensitive information before storing audit data.
     */
    private function sanitizeValues(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $sensitiveKeys = [
            'password',
            'password_confirmation',
            'current_password',
            'token',
            'access_token',
            'refresh_token',
            'api_key',
            'client_secret',
            'secret',
            'authorization',
            'signature',
            'verification_code',
            'otp',
            'card_number',
            'cvv',
        ];

        foreach ($values as $key => $value) {
            if (in_array(strtolower((string) $key), $sensitiveKeys, true)) {
                unset($values[$key]);
                continue;
            }

            if (is_array($value)) {
                $values[$key] = $this->sanitizeValues($value);
            }
        }

        return $values;
    }
}
