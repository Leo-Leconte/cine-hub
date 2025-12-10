<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;

// 1. Importez les interfaces de Fortify nécessaires pour les vues de réinitialisation
use Laravel\Fortify\Contracts\RequestPasswordResetLinkViewResponse;
use Laravel\Fortify\Contracts\ResetPasswordViewResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        // 2. Ajoutez les liaisons pour les vues de mot de passe (Q1.8)

        // A. Liaison pour la vue "Mot de passe oublié" (/forgot-password)
        $this->app->instance(
            RequestPasswordResetLinkViewResponse::class,
            new class implements RequestPasswordResetLinkViewResponse {
                public function toResponse($request)
                {
                    // Retourne la vue personnalisée pour le formulaire de demande
                    return view('auth.forgot-password');
                }
            }
        );

        // B. Liaison pour la vue de "Réinitialisation du mot de passe" (/reset-password/{token})
        $this->app->instance(
            ResetPasswordViewResponse::class,
            new class implements ResetPasswordViewResponse {
                public function toResponse($request)
                {
                    // Retourne la vue personnalisée pour le formulaire de réinitialisation
                    return view('auth.reset-password', ['request' => $request]);
                }
            }
        );

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::loginView(function () {
            return view('auth.login');
        });
        Fortify::registerView(function () {
            return view('auth.register');
        });

        Fortify::requestPasswordResetLinkView(function () {
            return app(PasswordResetLinkController::class)->create();
        });
        Fortify::resetPasswordView(function ($request) {
            return app(NewPasswordController::class)->create($request);
        });

        Fortify::requestPasswordResetLinkView(function () {
            return view('auth.forgot-password');
        });

        Fortify::resetPasswordView(function ($request) {
            return view('auth.reset-password', ['request' => $request]);
        });

    }
}
