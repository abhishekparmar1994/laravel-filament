<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Mail\TestMail;
use App\Models\Setting;
use App\Models\User;
use App\Support\RoleHierarchy;
use App\Support\SystemNotifier;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Settings';

    protected static ?int $navigationSort = 11;

    protected static ?string $title = 'Application Settings';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('System');
    }

    public static function getNavigationLabel(): string
    {
        return __('Settings');
    }

    public function getTitle(): string
    {
        return __('Application Settings');
    }

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('settings.manage') ?? false;
    }

    public function mount(): void
    {
        $logo = (string) Setting::getValue('business_logo', '');

        $this->form->fill([
            'site_name' => (string) Setting::getValue('site_name', config('app.name')),
            'site_tagline' => (string) Setting::getValue('site_tagline', 'Fresh Vegetables Delivered Every Morning'),
            'support_email' => (string) Setting::getValue('support_email', 'support@example.com'),
            'support_phone' => (string) Setting::getValue('support_phone', '9876543210'),
            'whatsapp_number' => (string) Setting::getValue('whatsapp_number', '9876543210'),
            'business_logo' => $logo !== '' ? $logo : null,
            'maintenance_banner' => (string) Setting::getValue('maintenance_banner', ''),
            'registration_enabled' => Setting::getValue('registration_enabled', '0') === '1',
            'order_cutoff_time' => (string) Setting::getValue('order_cutoff_time', '07:00 AM'),
            'default_delivery_slot' => (string) Setting::getValue('default_delivery_slot', '8:00 AM - 12:00 PM'),
            'default_delivery_fee' => (string) Setting::getValue('default_delivery_fee', '0'),
            'free_delivery_above' => (string) Setting::getValue('free_delivery_above', '0'),
            'enable_self_pickup' => Setting::getValue('enable_self_pickup', '0') === '1',
            'cod_enabled' => Setting::getValue('cod_enabled', '1') === '1',
            'online_payment_enabled' => Setting::getValue('online_payment_enabled', '1') === '1',
            'auto_confirm_cod' => Setting::getValue('auto_confirm_cod', '1') === '1',
            'auto_confirm_online' => Setting::getValue('auto_confirm_online', '1') === '1',
        ]);
    }

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendTestNotification')
                ->label(__('Send Test Notification'))
                ->icon(Heroicon::OutlinedBell)
                ->color('gray')
                ->visible(fn (): bool => auth()->user()?->hasRole(RoleHierarchy::ROLE_SUPER_ADMIN) ?? false)
                ->action(function (): void {
                    abort_unless(auth()->user()?->hasRole(RoleHierarchy::ROLE_SUPER_ADMIN) ?? false, 403);

                    $user = auth()->user();

                    if ($user instanceof User) {
                        SystemNotifier::notifyUser(
                            $user,
                            __('Test Database Notification'),
                            __('Your database notifications drawer is configured and working.'),
                            'success',
                        );

                        $this->dispatch('databaseNotificationsSent');
                    }

                    Notification::make()
                        ->title(__('Test notification sent to your Notifications drawer'))
                        ->success()
                        ->send();
                }),
            Action::make('sendTestEmail')
                ->label(__('Send Test Email'))
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('gray')
                ->schema([
                    TextInput::make('recipient')
                        ->label(__('Recipient Email'))
                        ->email()
                        ->required()
                        ->default(fn (): string => (string) (auth()->user()?->email ?? '')),
                ])
                ->action(function (array $data): void {
                    $siteName = (string) Setting::getValue('site_name', config('app.name'));
                    Mail::to((string) $data['recipient'])->send(new TestMail($siteName));

                    Notification::make()
                        ->title(__('Test email dispatched to :email', ['email' => $data['recipient']]))
                        ->success()
                        ->send();
                }),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make(__('Business Branding & Contact'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('site_name')
                            ->label(__('Application / Business Name'))
                            ->required()
                            ->maxLength(100),
                        TextInput::make('support_email')
                            ->label(__('Support Email'))
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('support_phone')
                            ->label(__('Support Phone'))
                            ->maxLength(20),
                        TextInput::make('whatsapp_number')
                            ->label(__('WhatsApp Order Update Number'))
                            ->maxLength(20),
                        TextInput::make('site_tagline')
                            ->label(__('Tagline'))
                            ->maxLength(255)
                            ->columnSpanFull(),
                        FileUpload::make('business_logo')
                            ->label(__('Business Logo'))
                            ->disk('public')
                            ->directory('branding')
                            ->image()
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ]),
                Section::make(__('Delivery & Slot Rules'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('order_cutoff_time')
                            ->label(__('Morning Order Cutoff Time'))
                            ->placeholder('07:00 AM')
                            ->maxLength(30),
                        TextInput::make('default_delivery_slot')
                            ->label(__('Default Delivery Window'))
                            ->placeholder('8:00 AM - 12:00 PM')
                            ->maxLength(100),
                        TextInput::make('default_delivery_fee')
                            ->label(__('Default Delivery Fee (₹)'))
                            ->numeric()
                            ->prefix('₹')
                            ->default(0),
                        TextInput::make('free_delivery_above')
                            ->label(__('Free Delivery Above (₹)'))
                            ->numeric()
                            ->prefix('₹')
                            ->default(0)
                            ->helperText(__('Set 0 to disable threshold override.')),
                        Toggle::make('enable_self_pickup')
                            ->label(__('Allow Customer Self-Pickup')),
                    ]),
                Section::make(__('Payments, Orders & System Access'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Toggle::make('cod_enabled')->label(__('Enable Cash on Delivery (COD)')),
                        Toggle::make('online_payment_enabled')->label(__('Enable Online Payment (Razorpay)')),
                        Toggle::make('auto_confirm_cod')->label(__('Auto-Confirm COD Orders')),
                        Toggle::make('auto_confirm_online')->label(__('Auto-Confirm Paid Online Orders')),
                        TextInput::make('maintenance_banner')
                            ->label(__('Notice Banner'))
                            ->placeholder(__('Optional announcement shown to admins'))
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Toggle::make('registration_enabled')
                            ->label(__('Allow Self-Registration')),
                    ]),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('settings-form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    Action::make('save')
                        ->label(__('Save Settings'))
                        ->submit('save')
                        ->keyBindings(['mod+s']),
                ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        Setting::setValue('site_name', $state['site_name'], 'general', 'string');
        Setting::setValue('site_tagline', $state['site_tagline'] ?? '', 'general', 'string');
        Setting::setValue('support_email', $state['support_email'], 'general', 'string');
        Setting::setValue('support_phone', $state['support_phone'] ?? '', 'general', 'string');
        Setting::setValue('whatsapp_number', $state['whatsapp_number'] ?? '', 'general', 'string');
        Setting::setValue('business_logo', $state['business_logo'] ?? '', 'general', 'string');
        Setting::setValue('maintenance_banner', $state['maintenance_banner'] ?? '', 'system', 'string');
        Setting::setValue('registration_enabled', (bool) ($state['registration_enabled'] ?? false), 'auth', 'boolean');
        Setting::setValue('order_cutoff_time', $state['order_cutoff_time'] ?? '07:00 AM', 'delivery', 'string');
        Setting::setValue('default_delivery_slot', $state['default_delivery_slot'] ?? '8:00 AM - 12:00 PM', 'delivery', 'string');
        Setting::setValue('default_delivery_fee', $state['default_delivery_fee'] ?? '0', 'delivery', 'decimal');
        Setting::setValue('free_delivery_above', $state['free_delivery_above'] ?? '0', 'delivery', 'decimal');
        Setting::setValue('enable_self_pickup', (bool) ($state['enable_self_pickup'] ?? false), 'delivery', 'boolean');
        Setting::setValue('cod_enabled', (bool) ($state['cod_enabled'] ?? true), 'payment', 'boolean');
        Setting::setValue('online_payment_enabled', (bool) ($state['online_payment_enabled'] ?? true), 'payment', 'boolean');
        Setting::setValue('auto_confirm_cod', (bool) ($state['auto_confirm_cod'] ?? true), 'orders', 'boolean');
        Setting::setValue('auto_confirm_online', (bool) ($state['auto_confirm_online'] ?? true), 'orders', 'boolean');

        $actor = auth()->user();

        SystemNotifier::notifyAdmins(
            __('Application Settings Updated'),
            __('System configuration was updated.'),
            'info',
            $actor instanceof User ? $actor : null,
        );

        Notification::make()
            ->title(__('Settings saved'))
            ->success()
            ->send();
    }
}
