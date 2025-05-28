<?php

namespace App\Http\Controllers;

use Auth;
use Carbon\Carbon;
use DB;

use App\Models\User;
use App\Models\UserExternalAuth;
use Hash;
use Illuminate\Support\Facades\Password;
use Laravel\Socialite\Facades\Socialite;
use Log;
use Session;

class OauthController extends Controller
{
    public function redirectToProvider(string $provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function providerCallback(string $provider)
    {
        try {
            $user = Socialite::driver($provider)->user();
            try {
                DB::beginTransaction();
                $external_auth = UserExternalAuth::where(['provider' => $provider, 'provider_account_id' => $user->getId()])->firstOr(function () use ($provider, $user): UserExternalAuth {
                    $new_user = User::create([
                        'name' => $user->getName(),
                        'email' => $user->getEmail(),
                        'password' => $user->getId()
                    ]);
    
                    return UserExternalAuth::create([
                        'provider' => $provider,
                        'provider_account_id' => $user->getId(),
                        'user_id' => $new_user['id']
                    ]);
                });
                DB::commit();
    
                // Corrected: Use User::find() to retrieve the user by ID
                $authenticatedUser = User::find($external_auth->user_id);

                if ($authenticatedUser instanceof User) {
                    if (Hash::check($user->getId(), $authenticatedUser->password)) {
                        $token = Password::getRepository()->create($authenticatedUser);

                        return redirect()->route('password.reset', [
                            'token' => $token,
                            'email' => $user->email
                        ]);
                    }

                    Auth::login($authenticatedUser);
                    Session::regenerate();

                    return redirect()->route('dashboard');
                } else {
                    // This case should ideally not happen if the above logic is sound
                    Log::error("User not found after external authentication for user_id: {$external_auth->user_id}");
                    return redirect()->route('login')->with('error', 'Failed to login with external provider (cause: user not found after linking)');
                }
            } catch (\Throwable $th) {
                DB::rollBack();
                dd($th);
                return redirect()->route('login')->with('status', 'Failed to login with external provider (cause: bad user)');
            }
        } catch (\Throwable $th) {
            return redirect()->route('login')->with('status', 'Failed to login with external provider (cause: invalid login)');
        }

    }
}
