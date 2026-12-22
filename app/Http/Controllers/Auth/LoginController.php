<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Enums\Admin\User\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Therapists;

class LoginController extends Controller
{
    /**
     * Show login form.
     */
    public function showForm()
    {
        // Therapist
        if (Auth::guard('therapist')->check()) {
            return redirect()->route('therapist.ai.index');
        }

        // User / Admin / Staff
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            if ($user->isStaff()) {
                return redirect()->route('staff.dashboard');
            }

            if (!$user->hasVerifiedEmail() || !$user->isActive()) {
                return redirect()->route('verification.notice');
            }

            return redirect()->route('user.dashboard');
        }

        return response()->view('auth.login')->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')->header('Pragma', 'no-cache')->header('Expires', '0');
    }

    /**
     * Handle login.
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        $identifier = trim($credentials['login_identifier']);
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        /*
        |--------------------------------------------------------------------------
        | STEP 1: IDENTIFY ACCOUNT TYPE
        |--------------------------------------------------------------------------
        */

        $isTherapist = ctype_digit($identifier) && Therapists::whereKey($identifier)->exists();

        /*
        |--------------------------------------------------------------------------
        | STEP 2: THERAPIST LOGIN USING ID
        |--------------------------------------------------------------------------
        */

        if ($isTherapist) {
            if (
                !Auth::guard('therapist')->attempt(
                    [
                        'id' => $identifier,
                        'password' => $password,
                    ],
                    $remember,
                )
            ) {
                return back()
                    ->withErrors([
                        'login_identifier' => 'Invalid Therapist ID or password.',
                    ])
                    ->onlyInput('login_identifier');
            }

            $request->session()->regenerate();

            $therapist = Auth::guard('therapist')->user();

            if (method_exists($therapist, 'markOnline')) {
                $therapist->markOnline();
            }

            return redirect()->intended(route('therapist.ai.index'));
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 3: CHECK ARCHIVED CUSTOMER
        |--------------------------------------------------------------------------
        */

        $archivedUser = User::onlyTrashed()->where('email', $identifier)->where('role', UserRole::USER->value)->first();

        if ($archivedUser && Hash::check($password, $archivedUser->password)) {
            return back()
                ->withErrors([
                    'login_identifier' => 'Your account is currently archived. Please contact Padayon Massage Center for assistance in restoring your account.',
                ])
                ->onlyInput('login_identifier');
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 4: USER / ADMIN / STAFF LOGIN USING EMAIL
        |--------------------------------------------------------------------------
        */

        if (
            !Auth::guard('web')->attempt(
                [
                    'email' => $identifier,
                    'password' => $password,
                ],
                $remember,
            )
        ) {
            return back()
                ->withErrors([
                    'login_identifier' => 'Invalid email or password.',
                ])
                ->onlyInput('login_identifier');
        }

        $request->session()->regenerate();

        $user = Auth::guard('web')->user();

        /*
        |--------------------------------------------------------------------------
        | STEP 5: ADMIN LOGIN
        |--------------------------------------------------------------------------
        */

        if ($user->isAdmin()) {
            $user->markOnline();

            return redirect()->route('admin.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 6: STAFF LOGIN
        |--------------------------------------------------------------------------
        */

        if ($user->isStaff()) {
            $user->markOnline();

            return redirect()->route('staff.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 7: CUSTOMER EMAIL VERIFICATION
        |--------------------------------------------------------------------------
        */

        if (!$user->hasVerifiedEmail()) {
            if (!$user->email_verification_code || !$user->email_verification_code_expires_at || now()->greaterThan($user->email_verification_code_expires_at)) {
                $user->sendEmailVerificationNotification();
            }

            return redirect()->route('verification.notice')->with('info', 'A verification code has been sent to your registered email and phone number.');
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 8: CUSTOMER ACCOUNT STATUS
        |--------------------------------------------------------------------------
        */

        if (!$user->isActive()) {
            Auth::guard('web')->logout();

            return back()
                ->withErrors([
                    'login_identifier' => 'Your account is currently inactive. Please contact the administrator.',
                ])
                ->onlyInput('login_identifier');
        }

        $user->markOnline();

        return redirect()->route('user.dashboard');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | WEB USER / ADMIN / STAFF
        |--------------------------------------------------------------------------
        */

        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user && method_exists($user, 'markOffline')) {
                $user->markOffline();
            }

            Auth::guard('web')->logout();
        }

        /*
        |--------------------------------------------------------------------------
        | THERAPIST
        |--------------------------------------------------------------------------
        */

        if (Auth::guard('therapist')->check()) {
            $therapist = Auth::guard('therapist')->user();

            if ($therapist && method_exists($therapist, 'markOffline')) {
                $therapist->markOffline();
            }

            Auth::guard('therapist')->logout();
        }

        /*
        |--------------------------------------------------------------------------
        | DESTROY CURRENT SESSION
        |--------------------------------------------------------------------------
        */

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
