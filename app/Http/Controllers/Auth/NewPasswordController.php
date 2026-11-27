<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function create(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $email = $request->string('email')->toString();
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record || $record->token !== $request->string('token')->toString()) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'That reset token is not valid.']);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'No account was found for that email address.']);
        }

        $user->password = $request->string('password')->toString();
        $user->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')->with('status', 'Password has been reset.');
    }
}
