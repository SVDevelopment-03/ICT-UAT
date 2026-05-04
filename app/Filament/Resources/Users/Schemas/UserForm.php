<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Actions\Action as ActionsAction;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Filament\Forms\Components\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make("Personal Information")
                    ->columns(2)
                    ->schema([

                        TextInput::make('name')
                            ->required(),

                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->rules([
                                function (string $context, ?Model $record) {
                                    return function ($attribute, $value, $fail) use ($context, $record) {

                                        $query = User::withTrashed()->where('email', $value);

                                        // Ignore current record when editing
                                        if ($context === 'edit' && $record) {
                                            $query->where('id', '!=', $record->id);
                                        }

                                        $user = $query->first();

                                        if ($user) {
                                            if ($user->trashed()) {
                                                $fail('This user was deleted. Please restore from trash.');
                                            } else {
                                                $fail('Email already exists.');
                                            }
                                        }
                                    };
                                },
                            ])
                            ->required(),

                        // Password only visible while creating user
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->label(
                                fn(string $context) =>
                                $context === 'create'
                                    ? 'Password'
                                    : 'New Password (leave blank to keep current)'
                            )
                            ->rule(
                                Password::min(8)
                                    ->mixedCase()
                                    ->numbers()
                                    ->symbols()
                            )
                            ->dehydrateStateUsing(
                                fn($state) =>
                                filled($state) ? Hash::make($state) : null
                            )
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $context) => $context === 'create')
                            ->visible(true),

                        TextInput::make('phone')
                            ->tel()
                            ->default(null),

                        Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),

                        // 🔥 SEND PASSWORD RESET LINK BUTTON
                        ActionsAction::make('sendResetLink')
                            ->label('Send Password Reset Link')
                            ->icon('heroicon-o-key')
                            ->visible(
                                fn(Get $get, string $context) =>
                                $context === 'edit' && filled($get('email'))
                            )
                            ->action(function (Get $get) {

                                $status = PasswordBroker::sendResetLink([
                                    'email' => $get('email'),
                                ]);

                                if ($status === PasswordBroker::RESET_LINK_SENT) {
                                    Notification::make()
                                        ->title('Password reset link sent successfully.')
                                        ->success()
                                        ->send();
                                } else {
                                    Notification::make()
                                        ->title('Failed to send reset link.')
                                        ->danger()
                                        ->send();
                                }
                            }),

                    ]),

                Section::make('Employment Details')
                    ->columns(2)
                    ->schema([

                        Select::make('department_id')
                            ->relationship('department', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live(),

                        Select::make('status')
                            ->options([
                                'active' => 'Active User',
                                'inactive' => 'Deactivate User',
                            ])
                            ->default('active')
                            ->required(),

                    ]),
            ]);
    }
}
