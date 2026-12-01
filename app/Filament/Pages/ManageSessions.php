<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Support\RoleHierarchy;
use App\Support\SystemNotifier;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use UnitEnum;

class ManageSessions extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedComputerDesktop;

    protected static string|UnitEnum|null $navigationGroup = 'Preferences';

    protected static ?string $navigationLabel = 'Active Sessions';

    protected static ?int $navigationSort = 21;

    protected static ?string $title = 'Active Browser Sessions';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Preferences');
    }

    public static function getNavigationLabel(): string
    {
        return __('Active Sessions');
    }

    public function getTitle(): string
    {
        return __('Active Browser Sessions');
    }

    protected string $view = 'filament.pages.manage-sessions';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole(RoleHierarchy::ROLE_SUPER_ADMIN) ?? false;
    }

    /**
     * @return Collection<int, array{id: string, ip_address: string, user_agent: string, last_active: string, is_current: bool}>
     */
    public function getSessions(): Collection
    {
        if (! Schema::hasTable('sessions')) {
            return collect();
        }

        $currentId = session()->getId();

        return DB::table('sessions')
            ->where('user_id', auth()->id())
            ->orderByDesc('last_activity')
            ->get()
            ->map(fn (object $session): array => [
                'id' => (string) $session->id,
                'ip_address' => (string) ($session->ip_address ?: 'Unknown'),
                'user_agent' => (string) ($session->user_agent ?: 'Unknown browser'),
                'last_active' => Carbon::createFromTimestamp((int) $session->last_activity)->diffForHumans(),
                'is_current' => (string) $session->id === $currentId,
            ]);
    }

    public function revokeSession(string $sessionId): void
    {
        if ($sessionId === session()->getId()) {
            return;
        }

        DB::table('sessions')
            ->where('user_id', auth()->id())
            ->where('id', $sessionId)
            ->delete();

        $user = auth()->user();

        if ($user instanceof User) {
            SystemNotifier::notifyUser($user, 'Browser Session Revoked', 'A signed-in device session was revoked.', 'warning');
            $this->dispatch('databaseNotificationsSent');
        }

        Notification::make()
            ->title('Session revoked')
            ->success()
            ->send();
    }

    public function revokeOtherSessions(): void
    {
        DB::table('sessions')
            ->where('user_id', auth()->id())
            ->where('id', '!=', session()->getId())
            ->delete();

        $user = auth()->user();

        if ($user instanceof User) {
            SystemNotifier::notifyUser($user, 'Other Sessions Logged Out', 'All other browser sessions were revoked.', 'warning');
            $this->dispatch('databaseNotificationsSent');
        }

        Notification::make()
            ->title('All other browser sessions revoked')
            ->success()
            ->send();
    }
}
