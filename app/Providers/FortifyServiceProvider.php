<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Http\Responses\AdminLogoutResponse;
use App\Http\Responses\LoginResponse;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Redirect;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Actions\AttemptToAuthenticate;
use Laravel\Fortify\Actions\EnsureLoginIsNotThrottled;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Fortify::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->singleton(LoginResponseContract::class, AdminLogoutResponse::class);

        //$this->app->singleton(LoginResponseContract::class, LoginResponse::class);
        //$this->app->singleton(RegisterResponseContract::class, RegisterResponse::class);

        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::authenticateThrough(function (Request $request) {
            return array_filter([
                config('fortify.limiters.login') ? null : EnsureLoginIsNotThrottled::class,
                Features::enabled(Features::twoFactorAuthentication()) ? RedirectIfTwoFactorAuthenticatable::class : null,
                AttemptToAuthenticate::class,
                PrepareAuthenticatedSession::class,
            ]);
        });

        Fortify::loginView(function () {
            Redirect::setIntendedUrl(url()->previous());
            if (Route::currentRouteName() === 'get.admin.login') {
                return view('auth.adminLogin');
            }
            //return view('auth.login')->layout('layouts.frontend.app');
        });

        Fortify::registerView(function () {
            return view('auth.registerUser');
        });

        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', $request->email)
                //->orWhere('number', $request->email)
                ->first();
            if ($user &&
                Hash::check($request->password, $user->password)
                && $user->is_active_user === 1
                //&& $user->user_account()->count() === 0
            ) {

                //if ()
                return $user;
            }
            return false;
        });

        ResetPassword::toMailUsing(function($user, string $token) {
            return (new MailMessage)
                ->subject('Reset Password')
                ->view('mailing.customer.resetPassword', [
                    'name' => $user->name,
                    'lang' => $user->lang,
                    //'url' => sprintf('%s/users/password_reset/%s', config('app.url'), $token)
                    'token' => $token
                ]);
        });
    }
}
