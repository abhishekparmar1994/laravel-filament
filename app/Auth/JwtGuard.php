<?php

declare(strict_types=1);

namespace App\Auth;

use App\Support\JwtService;
use Illuminate\Auth\GuardHelpers;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Throwable;

/**
 * Stateless Laravel Auth Guard authenticating API actors strictly from HttpOnly JWT cookies.
 */
class JwtGuard implements Guard
{
    use GuardHelpers;

    public function __construct(
        UserProvider $provider,
        private Request $request,
        private readonly JwtService $jwtService,
        private readonly string $audience,
    ) {
        $this->provider = $provider;
    }

    public function user(): ?Authenticatable
    {
        if ($this->user !== null) {
            return $this->user;
        }

        $cookieName = (string) config("jwt.cookies.{$this->audience}.access", '');
        $token = $cookieName !== '' ? (string) ($this->request->cookies->get($cookieName) ?? '') : '';

        if ($token === '') {
            return null;
        }

        try {
            $claims = $this->jwtService->decodeAndVerify($token, $this->audience);
        } catch (Throwable) {
            return null;
        }

        $user = $this->provider->retrieveById($claims['sub']);

        if (! $user instanceof Authenticatable || ! $this->passesActorChecks($user, $claims)) {
            return null;
        }

        return $this->user = $user;
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function validate(array $credentials = []): bool
    {
        $user = $this->provider->retrieveByCredentials($credentials);

        if (! $user instanceof Authenticatable) {
            return false;
        }

        return $this->provider->validateCredentials($user, $credentials);
    }

    public function setRequest(Request $request): static
    {
        $this->request = $request;
        $this->user = null;

        return $this;
    }

    /**
     * @param  array<string, mixed>  $claims
     */
    private function passesActorChecks(Authenticatable $user, array $claims): bool
    {
        if ($user instanceof Model) {
            $currentVersion = (int) ($user->getAttribute('token_version') ?? 1);

            if ($currentVersion !== (int) ($claims['tv'] ?? 0)) {
                return false;
            }

            if ($user->getAttribute('is_active') === false) {
                return false;
            }

            if ($user->getAttribute('status') === 'blocked') {
                return false;
            }
        }

        return true;
    }
}
