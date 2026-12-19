<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function notice(): View { return view('auth.verify-email'); }

    public function send(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) return redirect()->intended(route('home'));
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'verification-link-sent');
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail() && $request->user()->markEmailAsVerified()) event(new Verified($request->user()));

        if ($request->user()->hasAnyRole(['admin', 'warehouse', 'production', 'customer_service', 'marketing'])) {
            $request->session()->forget('url.intended');

            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('home').'?verified=1');
    }
}
