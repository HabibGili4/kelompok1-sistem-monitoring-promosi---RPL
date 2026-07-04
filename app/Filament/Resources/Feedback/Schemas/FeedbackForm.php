<?php

namespace App\Filament\Resources\Feedback\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeedbackForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Feedback')
                    ->schema([
                        Select::make('campaign_id')
                            ->label('Campaign')
                            ->relationship('campaign', 'nama_campaign')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(fn ($operation) => $operation === 'edit'),
                        Select::make('user_id')
                            ->label('Penulis')
                            ->relationship('user', 'nama_lengkap')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(fn ($operation) => $operation === 'edit'),
                    ]),
                Section::make('Isi Feedback')
                    ->schema([
                        Textarea::make('isi_feedback')
                            ->label('Isi Feedback / Evaluasi')
                            ->rows(5)
                            ->required()
                            ->disabled(fn ($record) => $record?->is_locked),
                        Checkbox::make('is_locked')
                            ->label('Kunci Feedback (Read-Only Permanen)')
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $set('tanggal_feedback', now());
                                    Notification::make()
                                        ->title('Feedback Terkunci')
                                        ->body('Feedback ini tidak dapat diubah atau dihapus secara permanen.')
                                        ->success()
                                        ->send();
                                }
                            })
                            ->disabled(fn ($record) => $record?->is_locked),
                    ]),
            ]);
    }
}
