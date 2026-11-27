<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $email = $request->string('email')->toString();
        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'No account was found for that email address.']);
        }

        $token = substr(md5($email.'|'.date('Y-m-d')), 0, 8);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => $token, 'created_at' => now()]
        );

        Mail::raw("Reset your password with this token: {$token}", function ($message) use ($email) {
            $message->to($email)->subject('Reset password');
        });

        return back()->with('status', 'Password reset link sent.');
    }
}
