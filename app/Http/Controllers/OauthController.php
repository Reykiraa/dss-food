<?php

namespace App\Http\Controllers;

use Auth;
use DB;

use App\Models\User;
use App\Models\UserExternalAuth;
use Laravel\Socialite\Facades\Socialite;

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
                        'password' => ""
                    ]);
    
                    return UserExternalAuth::create([
                        'provider' => $provider,
                        'provider_account_id' => $user->getId(),
                        'user_id' => $new_user['id']
                    ]);
                });
                DB::commit();
    
                Auth::login(User::first(['id' => $external_auth['user_id']]));
                return redirect()->intended('/');
            } catch (\Throwable $th) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Failed to login with external provider (cause: bad user)');
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to login with external provider (cause: failed provider login)');
        }

    }
}
