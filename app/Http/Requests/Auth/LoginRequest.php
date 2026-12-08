<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    private const ACCOUNT_LOCKOUT_ATTEMPTS = 5;
    private const ACCOUNT_LOCKOUT_SECONDS = 900; // 15 minutes
    private const IP_LIMIT_ATTEMPTS = 10;
    private const IP_LIMIT_SECONDS = 60;

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->accountThrottleKey(), self::ACCOUNT_LOCKOUT_SECONDS);
            RateLimiter::hit($this->ipThrottleKey(), self::IP_LIMIT_SECONDS);

            Log::warning('Failed login attempt.', [
                'email' => Str::lower($this->string('email')->toString()),
                'ip' => $this->ip(),
                'user_agent' => (string) $this->userAgent(),
            ]);

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->accountThrottleKey());
        RateLimiter::clear($this->ipThrottleKey());
    }

    /**
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (RateLimiter::tooManyAttempts($this->accountThrottleKey(), self::ACCOUNT_LOCKOUT_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($this->accountThrottleKey());

            throw ValidationException::withMessages([
                'email' => 'This account is temporarily locked after too many failed sign-in attempts. Try again in '.ceil($seconds / 60).' minute(s).',
            ]);
        }

        if (RateLimiter::tooManyAttempts($this->ipThrottleKey(), self::IP_LIMIT_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($this->ipThrottleKey());

            throw ValidationException::withMessages([
                'email' => 'Too many sign-in attempts from this IP address. Try again in '.$seconds.' second(s).',
            ]);
        }
    }

    protected function accountThrottleKey(): string
    {
        return 'login:account:'.Str::transliterate(Str::lower($this->string('email')));
    }

    protected function ipThrottleKey(): string
    {
        return 'login:ip:'.$this->ip();
    }
}
