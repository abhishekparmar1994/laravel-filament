<?php

declare(strict_types=1);

namespace App\Filament\Pages\Auth;

use App\Http\Middleware\ApplyUserLocale;
use App\Models\User;
use Filament\Auth\MultiFactor\Contracts\MultiFactorAuthenticationProvider;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;

class EditProfile extends BaseEditProfile
{
    protected string $view = 'filament.pages.edit-profile';

    public function getTitle(): string|Htmlable
    {
        return __('My Profile');
    }

    public static function getLabel(): string
    {
        return __('My Profile');
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->inlineLabel(false)
            ->model($this->getUser())
            ->operation('edit')
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Personal Information'))
                    ->description(__('Update your display name and sign-in email address.'))
                    ->columns(2)
                    ->schema([
                        FileUpload::make('avatar_url')
                            ->label(__('Profile Photo'))
                            ->disk('public')
                            ->directory('avatars')
                            ->image()
                            ->avatar()
                            ->openable()
                            ->maxSize(2048)
                            ->columnSpanFull(),
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                    ]),
                Section::make(__('Security & Password'))
                    ->description(__('Leave password fields blank if you do not want to change your password.'))
                    ->columns(2)
                    ->schema([
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        $this->getCurrentPasswordFormComponent()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
                // Disabled for now per user request: Two-factor authentication (2FA) management UI on Profile.
                // ...Arr::wrap($this->getMultiFactorAuthenticationContentComponent()),
            ]);
    }

    /**
     * @return array{
     *     user: User|null,
     *     initials: string,
     *     roles: array<int, string>,
     *     mfaEnabledCount: int,
     *     localeLabel: string
     * }
     */
    public function getProfileSummary(): array
    {
        $user = Filament::auth()->user();

        if (! $user instanceof User) {
            return [
                'user' => null,
                'initials' => 'AD',
                'roles' => [],
                'mfaEnabledCount' => 0,
                'localeLabel' => 'English',
            ];
        }

        $user->loadMissing('roles');

        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
            ->implode('') ?: 'AD';

        $mfaEnabledCount = 0;

        if (Filament::hasMultiFactorAuthentication()) {
            $mfaEnabledCount = collect(Filament::getMultiFactorAuthenticationProviders())
                ->filter(fn (MultiFactorAuthenticationProvider $provider): bool => $provider->isEnabled($user))
                ->count();
        }

        $locale = is_string($user->locale) ? $user->locale : app()->getLocale();
        $localeLabel = ApplyUserLocale::PRIMARY_LOCALES[$locale] ?? strtoupper($locale);

        return [
            'user' => $user,
            'initials' => $initials,
            'roles' => $user->roles->pluck('name')->all(),
            'mfaEnabledCount' => $mfaEnabledCount,
            'localeLabel' => $localeLabel,
        ];
    }
}
