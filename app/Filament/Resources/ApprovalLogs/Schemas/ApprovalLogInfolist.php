<?php

namespace App\Filament\Resources\ApprovalLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\BadgeEntry;
use Filament\Schemas\Schema;

class ApprovalLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('approval.approvable_type')
                    ->label('Module')
                    ->formatStateUsing(fn($state) => class_basename($state)),

                TextEntry::make('approval.approvable_id')
                    ->label('Record ID'),

                TextEntry::make('action')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'submitted' => 'warning',
                        'approved'  => 'success',
                        'rejected'  => 'danger',
                        default     => 'gray',
                    }),

                TextEntry::make('performer.name')
                    ->label('Performed By'),

                TextEntry::make('remarks')
                    ->columnSpanFull(),

                TextEntry::make('created_at')
                    ->label('Date')
                    ->dateTime(),
            ]);
    }
}
