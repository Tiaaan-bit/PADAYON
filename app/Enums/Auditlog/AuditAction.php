<?php

namespace App\Enums\AuditLog;

enum AuditAction: string
{
    case LOGIN = 'login';
    case LOGOUT = 'logout';
    case FAILED_LOGIN = 'failed_login';

        // Registration
    case CREATED = 'created';

        // Account verification
    case VERIFIED = 'verified';

    case UPDATED = 'updated';


        // Password recovery
    case PASSWORD_RESET_REQUESTED = 'password_reset_requested';
}
