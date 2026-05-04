<?php

namespace App\Filament\Resources\ApprovalRules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class ApprovalRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // Module selector (STRICT)
            Select::make('module')
                ->label('Module')
                ->options([
                    'property' => 'Property',
                    'event'    => 'Event',
                    'news'     => 'News',
                    'career'   => 'Career',
                ])
                ->required()
                ->unique(ignoreRecord: true),

            // Creator Role (Shield roles)
            Select::make('creator_role')
                ->label('Creator Role')
                ->options(
                    fn() =>
                    Role::query()->pluck('name', 'name')->toArray()
                )
                ->searchable()
                ->required(),

            // Approver Role (Shield roles)
            Select::make('approver_role')
                ->label('Approver Role')
                ->options(
                    fn() =>
                    Role::query()->pluck('name', 'name')->toArray()
                )
                ->searchable()
                ->required(),

            Toggle::make('notify_admin')
                ->label('Notify Admin')
                ->default(true),

            Toggle::make('notify_approver')
                ->label('Notify Approver')
                ->default(true),
        ]);
    }
}
