<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:warga,mitra'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:15'],
            'rw_name' => ['nullable', 'string', 'max:20', 'required_if:role,warga'],
        ]);
        
        if ($request->role == 'mitra') {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'address' => $request->address,
                'phone' => $request->phone,
                'is_approved' => false,
                'rw_name' => $request->role == 'warga' ? $request->rw_name : null,
            ]);
           
            Bank::create([
                'name'     => $request->name,
                'address' => $request->address,
                'contact' => $request->phone,
            ]);
            
            return redirect()->route('register')->with('status', 'Pendaftaran bank sampah berhasil, menunggu persetujuan admin.');
        } else {

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'address' => $request->address,
                'phone' => $request->phone,
                'rw_name' => $request->role == 'warga' ? $request->rw_name : null,
            ]);
            event(new Registered($user));

            Auth::login($user);
            return redirect($user->getRedirectRoute());
        }
        //return redirect(RouteServiceProvider::HOME);
    }
}