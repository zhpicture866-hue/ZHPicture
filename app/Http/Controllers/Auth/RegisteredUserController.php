<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Role;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'fullname' => [
                'required', 'string', 'min:3', 'max:100',
                // tolak URL, domain, dan karakter aneh
                'not_regex:/https?:\/\/|www\.|[a-z0-9-]+\.(cc|ru|xyz|top|click|link)\b|[*<>@#\/\\\\]/i',
            ],
            'email' => [
                'required', 'string', 'lowercase', 'max:255',
                'email:rfc,dns',
                'regex:/^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/i', // tolak '~' dan karakter nyeleneh
                'unique:'.User::class,
                function ($attr, $value, $fail) {
                    $domain = strtolower(substr(strrchr($value, '@'), 1));
                    if (in_array($domain, ['merepost.com'], true)) {
                        $fail('Domain email tidak diizinkan.');
                    }
                },
            ],
            'phone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
            $ok = Http::asForm()->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret'   => config('services.turnstile.secret_key'),
                    'response' => $request->input('cf-turnstile-response'),
                    'remoteip' => $request->ip(),
                ])->json('success');

            if (! $ok) {
                throw ValidationException::withMessages([
                    'captcha' => 'Verifikasi captcha gagal, silakan coba lagi.',
                ]);
            }
        $user = DB::transaction(function () use ($request) {

            $user = User::create([
                'fullname' => $request->fullname,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
            ]);

            // perlu disesuaikan dengan brand guidelines
            $memberRole = Role::findByName('Customer');
            $user->assignRole($memberRole);

            Customer::create([
                'user_id' => $user->id,
                ...Customer::getDefaultAttributes($user),
            ]);

            $user->active_role = $memberRole->id;
            $user->save();

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('dashboard'));
    }
}
