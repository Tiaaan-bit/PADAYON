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

        $email = $credentials['email'];
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        /*
    |--------------------------------------------------------------------------
    | STEP 1: CHECK ARCHIVED CUSTOMER
    |--------------------------------------------------------------------------
    */

        $archivedUser = User::onlyTrashed()->where('email', $email)->where('role', UserRole::USER->value)->first();

        if ($archivedUser && Hash::check($password, $archivedUser->password)) {
            return back()
                ->withErrors([
                    'email' => 'Your account is currently archived. Please contact Padayon Massage Center for assistance in restoring your account.',
                ])
                ->onlyInput('email');
        }

        /*
    |--------------------------------------------------------------------------
    | STEP 2: IDENTIFY ACCOUNT TYPE
    |--------------------------------------------------------------------------
    */

        $isTherapist = Therapists::where('email', $email)->exists();

        /*
    |--------------------------------------------------------------------------
    | STEP 3: THERAPIST LOGIN
    |--------------------------------------------------------------------------
    */

        if ($isTherapist) {
            if (
                !Auth::guard('therapist')->attempt(
                    [
                        'email' => $email,
                        'password' => $password,
                    ],
                    true,
                )
            ) {
                return back()
                    ->withErrors([
                        'email' => 'Invalid email or password.',
                    ])
                    ->onlyInput('email');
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
    | STEP 4: USER / ADMIN / STAFF LOGIN
    |--------------------------------------------------------------------------
    */

        if (
            !Auth::guard('web')->attempt(
                [
                    'email' => $email,
                    'password' => $password,
                ],
                $remember,
            )
        ) {
            return back()
                ->withErrors([
                    'email' => 'Invalid email or password.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::guard('web')->user();

        if ($user->isAdmin()) {
            $user->markOnline();

            return redirect()->route('admin.dashboard');
        }

        if ($user->isStaff()) {
            $user->markOnline();

            return redirect()->route('staff.dashboard');
        }

        /*
    |--------------------------------------------------------------------------
    | STEP 5: CUSTOMER EMAIL VERIFICATION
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
    | STEP 6: CUSTOMER ACCOUNT STATUS
    |--------------------------------------------------------------------------
    */

        if (!$user->isActive()) {
            Auth::guard('web')->logout();

            return back()
                ->withErrors([
                    'email' => 'Your account is currently inactive. Please contact the administrator.',
                ])
                ->onlyInput('email');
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
