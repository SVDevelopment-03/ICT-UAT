<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use BackedEnum;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Hash;
use UnitEnum;

class MyProfile extends Page
{
    use InteractsWithForms;
    protected static string | UnitEnum | null $navigationGroup = 'Profile';
    protected static ?string $navigationLabel = 'My Profile';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::UserCircle;
    protected static ?int $navigationSort = 1;
    protected string $view = 'filament.pages.my-profile';
    // protected static ?string $title = 'My Profile';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                ComponentsSection::make('Profile Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->disabled()
                            ->dehydrated(false)
                            ->rule(
                                Rule::unique('users', 'email')
                                    ->ignore(Auth::id())
                            ),

                        TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->required()
                            // Standard E.164 format: Optional +, then 7-15 digits
                            ->regex('/^\+?[1-9]\d{6,14}$/')
                            ->validationMessages([
                                'regex' => 'Please enter a valid international phone number (e.g., +971 5X XXX XXXX).',
                            ])
                            ->placeholder('+1234567890')
                            ->maxLength(16),
                    ]),

                ComponentsSection::make('Change Password')
                    ->schema([
                        ComponentsGrid::make(2)->schema([
                            TextInput::make('password')
                                ->password()
                                ->required()
                                ->revealable()
                                ->label('New Password')
                                ->minLength(8)
                                ->dehydrated(fn($state) => filled($state)),

                            TextInput::make('password_confirmation')
                                ->password()
                                ->revealable()
                                ->label('Confirm Password')
                                ->same('password')
                                ->requiredWith('password')
                                ->dehydrateStateUsing(fn() => null),

                        ]),
                    ]),
            ])
            ->statePath('data');
    }








    public function save(): void
    {
        $user = Auth::user();

        $data = $this->form->getState();

        // Update profile fields
        $user->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
        ]);

        // Update password only if provided
        if (!empty($data['password'])) {
            $user->update([
                'password' => $data['password'], // auto hashed (cast in model)
            ]);
        }

        Notification::make()
            ->title('Profile Updated Successfully')
            ->success()
            ->send();
    }
}
