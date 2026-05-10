<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Mail\WelcomeUserMail;
use Illuminate\Support\Facades\Mail;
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
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name'                  => ['required', 'string', 'max:255'],
        'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password'              => ['required', 'confirmed', Rules\Password::defaults()],
        'phone'                 => ['nullable', 'string', 'max:20'],
        'role'                  => ['required', 'in:student,owner'],
        'cin_recto'             => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        'cin_verso'             => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        'document'              => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
    ]);

    $cinRectoPath  = $request->file('cin_recto')->store('cin', 'public');
    $cinVersoPath  = $request->file('cin_verso')->store('cin', 'public');
    $documentPath  = $request->file('document')?->store('documents', 'public');

    $user = User::create([
        'name'          => $request->name,
        'email'         => $request->email,
        'password'      => Hash::make($request->password),
        'role'          => $request->role,
        'phone'         => $request->phone,
        'cin_recto'     => $cinRectoPath,
        'cin_verso'     => $cinVersoPath,
        'document_path' => $documentPath,
    ]);

    event(new Registered($user));
    Auth::login($user);

    return redirect(RouteServiceProvider::HOME);
}
}
