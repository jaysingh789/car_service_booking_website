<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;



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

        if($request->type == "tutor") {
            $request->validate([
                'firstName' => ['required', 'string', 'min:2', 'max:255'],
                'lastName' => ['nullable', 'string', 'min:2', 'max:255'],
                'userName' => ['nullable', 'string', 'min:6', 'max:20'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8) // Minimum length of 8 characters
                        ->letters() // At least one letter
                        ->mixedCase() // At least one uppercase and one lowercase letter
                        ->numbers(), // At least one number
                    //  ->symbols(),    
                ],
            ], [
                'phrase.in' => 'The :attribute field is required.',
            ]);


            $user = User::create([
                'userName' => trim($request->firstName),
                'firstName' => trim($request->firstName),
                'lastName' => trim($request->lastName),
                'email' => trim($request->email),
                'password' => Hash::make($request->password),
                'role' => 'tutor'
            ]);

            event(new Registered($user));

            Auth::login($user);

            return redirect(route('dashboard.tutor.request.all'));
        }
        else{

               $request->validate([
                'name' => ['required', 'string', 'min:2', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
                'password' => ['required','min:3'],
            ]);

            //generate unique username and check if it exists
            $username = $request->name;

            $user = User::create([
                'userName' => trim($username),
                'firstName' => trim($request->name),
                'lastName' => null,
                'email' => trim($request->email),
                'password' => Hash::make($request->password),
                'role' => 'parent'
            ]);

            event(new Registered($user));

            Auth::login($user);

            return redirect(route('dashboard.tutor.request.create'));

        }
    }
}
