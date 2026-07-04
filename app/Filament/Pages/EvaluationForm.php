<?php

namespace App\Filament\Pages;

use App\Models\Campaign;
use App\Models\Feedback;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class EvaluationForm extends Page
{
    protected string $view = 'filament-panels::pages.page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    protected static ?string $navigationLabel = 'Evaluasi Kinerja';

    protected static string|UnitEnum|null $navigationGroup = 'Evaluasi';

    protected static ?int $navigationSort = 2;

    public ?array $data = [];

    public function getTitle(): string
    {
        return 'Evaluasi Kinerja Campaign';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['direktur', 'wakil_direktur']);
    }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['direktur', 'wakil_direktur']);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('campaign_id')
                    ->label('Campaign')
                    ->options(fn () => Campaign::where('status', 'Aktif')
                        ->orderBy('nama_campaign')
                        ->pluck('nama_campaign', 'id'))
                    ->searchable()
                    ->required(),

                Textarea::make('isi_feedback')
                    ->label('Catatan Evaluasi')
                    ->rows(6)
                    ->placeholder('Tuliskan catatan evaluasi Anda terhadap campaign ini...')
                    ->required()
                    ->minLength(10),

                Html::make(
                    '<div class="bg-warning-50 dark:bg-warning-900/20 border border-warning-200 dark:border-warning-800 rounded-lg p-4">'
                    .'<div class="flex items-start gap-3">'
                    .'<x-filament::icon icon="heroicon-o-exclamation-triangle" class="w-5 h-5 text-warning-500 mt-0.5" />'
                    .'<div class="text-sm text-warning-700 dark:text-warning-400">'
                    .'<p class="font-medium">Perhatian:</p>'
                    .'<p>Catatan evaluasi yang dikirim akan <strong>terkunci permanen</strong> dan tidak dapat diubah atau dihapus. Pastikan catatan Anda sudah benar sebelum mengirim.</p>'
                    .'</div></div></div>'
                ),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('evaluation-form')
                ->footer([
                    Actions::make([
                        Action::make('submit')
                            ->label('Kirim Evaluasi')
                            ->icon('heroicon-o-paper-airplane')
                            ->submit('submit')
                            ->color('primary')
                            ->size('lg'),
                    ])->fullWidth(true),
                ]),
        ]);
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        Feedback::create([
            'campaign_id' => $data['campaign_id'],
            'user_id' => auth()->id(),
            'isi_feedback' => $data['isi_feedback'],
            'is_locked' => true,
            'tanggal_feedback' => now(),
        ]);

        Notification::make()
            ->title('Evaluasi berhasil dikirim')
            ->body('Catatan evaluasi Anda telah terkunci permanen dan tidak dapat diubah.')
            ->success()
            ->send();

        $this->form->fill([]);
    }
}
