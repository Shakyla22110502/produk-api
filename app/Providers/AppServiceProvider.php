<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Dedoc\Scramble\Scramble;
use Illuminate\Routing\Route;
use Laravel\Passport\Passport;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;
use Laravel\Passport\AuthCode;
use Laravel\Passport\Client;
use Laravel\Passport\DeviceCode;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;



class AppServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Passport::useTokenModel(tokenModel: Token::Class);
        Passport::useRefreshTokenModel(refreshTokenModel: RefreshToken::Class);
        Passport::useAuthCodeModel(authCodeModel: AuthCode::Class);
        Passport::useClientModel(clientModel: Client::Class);
        Passport::useDeviceCodeModel(deviceCodeModel: DeviceCode::Class);


        Scramble::configure()
            ->withDocumentTransformers(cb: function (OpenApi $openApi): void {
                $openApi->secure(
                    securityScheme: SecurityScheme::http(scheme: 'bearer')
                );
            });

    }
}
