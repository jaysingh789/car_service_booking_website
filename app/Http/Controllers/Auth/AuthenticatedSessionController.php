<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\UserHasInvite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        if($request->inviter_user_id && $request->invitee_user_id){

            $invite = UserHasInvite::where('inviter_user_id', $request->inviter_user_id)->where('invitee_user_id', $request->invitee_user_id)->first();
            if($invite){
                $invite->status = 1;
                $invite->save();
            }
            return view('auth.login',['message' => 'invitation has been accepted']);
            
        }
        return view('admin.auth.login');
        
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {

        try {
            // Attempt authentication
            $request->authenticate();
    

              // Update the `login_at` timestamp for the authenticated user
             $user = $request->user(); // Get the authenticated user
             $user->login_at = now(); // Update the login_at field with the current timestamp
             $user->login_count = $user->login_count + 1;
             $user->save(); // Save the changes to the database
            // Regenerate the session on successful authentication
            $request->session()->regenerate();
    
            // Redirect to the intended route or home page
            if($request->redirect){

                if($request->activeModal=='undefined'){
                    return redirect()->intended(route('dashboard', absolute: false));
                }
                return redirect()->intended($request->redirect . '?' . http_build_query([
                    'activeModal' => $request->activeModal,
                    // 'paramName' => $request->paramValue
                ]));
                
            }
    
           
            return redirect()->intended(route('dashboard', absolute: false));

        } catch (ValidationException $exception) {
            // Handle failed authentication and add `activeModal` to the query parameters or flash session
            return redirect()->back()
                ->withInput($request->only('email', 'remember')) // Preserve input data
                ->withErrors($exception->errors()) // Preserve validation errors
                ->with(['activeModal' => 'loginModal']); // Flash session data for modal visibility
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}