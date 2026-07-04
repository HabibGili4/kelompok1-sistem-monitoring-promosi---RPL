<?php

namespace App\Filament\Pages;

use App\Concerns\Exportable;
use App\Filament\Exports\ExecutiveSummaryExporter;
use App\Models\Campaign;
use App\Services\ReportingService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ExportAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;
use UnitEnum;

class ReportingCenter extends Page
{
    use Exportable;

    protected string $view = 'filament-panels::pages.page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowDown;

    protected static ?string $navigationLabel = 'Pusat Laporan';

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 2;

    public bool $isGeneratingPdf = false;

    public static function canAccess(): bool
    {
        return auth()->check();
    }

    public ?array $data = [];

    public function getTitle(): string
    {
        return 'Pusat Laporan & Ekspor';
    }

    public function mount(): void
    {
        $this->form->fill([
            'tipe_laporan' => 'executive',
        ]);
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
                Html::make(
                    '<div class="mb-1">'
                    .'<h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Ekspor Laporan PDF</h3>'
                    .'<p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Unduh laporan resmi dalam format PDF untuk keperluan rapat atau audit.</p>'
                    .'</div>'
                ),

                Radio::make('tipe_laporan')
                    ->label('Tipe Laporan')
                    ->options([
                        'executive' => 'Executive Summary — Ringkasan seluruh kampanye aktif',
                        'campaign' => 'Per Campaign — Laporan detail satu campaign',
                    ])
                    ->live()
                    ->required(),

                Radio::make('format_export')
                    ->label('Format Export')
                    ->options([
                        'pdf' => 'PDF — Dokumen resmi untuk rapat/audit',
                        'excel' => 'Excel — Data mentah untuk analisis pivot',
                    ])
                    ->default('pdf')
                    ->live()
                    ->required(),

                Select::make('campaign_id')
                    ->label('Campaign')
                    ->options(fn () => Campaign::where('status', 'Aktif')
                        ->orderBy('nama_campaign')
                        ->pluck('nama_campaign', 'id'))
                    ->searchable()
                    ->visible(fn ($get) => $get('tipe_laporan') === 'campaign')
                    ->required(fn ($get) => $get('tipe_laporan') === 'campaign'),

                Grid::make(2)->schema([
                    DatePicker::make('periode_mulai')
                        ->label('Periode Mulai')
                        ->displayFormat('d/m/Y'),

                    DatePicker::make('periode_selesai')
                        ->label('Periode Selesai')
                        ->displayFormat('d/m/Y')
                        ->afterOrEqual('periode_mulai'),
                ]),

                Html::make(
                    '<div class="bg-info-50 dark:bg-info-900/20 border border-info-200 dark:border-info-800 rounded-lg p-4 mt-2">'
                    .'<div class="flex items-start gap-3">'
                    .'<x-filament::icon icon="heroicon-o-information-circle" class="w-5 h-5 text-info-500 mt-0.5" />'
                    .'<div class="text-sm text-info-700 dark:text-info-400">'
                    .'<p>Batas maksimal ekspor data adalah <strong>12 bulan (1 tahun)</strong> per satu kali proses ekspor.</p>'
                    .'</div></div></div>'
                ),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('reporting-form')
                ->footer([
                    Actions::make([
                        Action::make('generatePdf')
                            ->label('Unduh PDF')
                            ->icon('heroicon-o-document-arrow-down')
                            ->submit('generatePdf')
                            ->color('primary')
                            ->size('lg')
                            ->visible(fn ($get) => ($get('format_export') ?? 'pdf') === 'pdf')
                            ->extraAttributes(fn () => $this->isGeneratingPdf
                                ? ['disabled' => 'disabled', 'class' => 'opacity-50 cursor-not-allowed']
                                : []
                            ),

                        ExportAction::make()
                            ->label('Unduh Excel')
                            ->icon('heroicon-o-table-cells')
                            ->exporter(ExecutiveSummaryExporter::class)
                            ->color('success')
                            ->size('lg')
                            ->visible(fn ($get) => ($get('format_export') ?? 'pdf') === 'excel'),
                    ])->fullWidth(true),
                ]),
        ]);
    }

    public function generatePdf(ReportingService $reportingService): void
    {
        $data = $this->form->getState();

        try {
            $this->validateDateRange($data['periode_mulai'] ?? null, $data['periode_selesai'] ?? null);
        } catch (ValidationException $e) {
            Notification::make()
                ->title('Validasi Gagal')
                ->body($e->getMessage())
                ->danger()
                ->send();

            return;
        }

        $this->isGeneratingPdf = true;

        try {
            if (($data['tipe_laporan'] ?? '') === 'executive') {
                $pdf = $reportingService->generateExecutiveSummaryPdf(
                    $data['periode_mulai'] ?? null,
                    $data['periode_selesai'] ?? null
                );

                $reportingService->logExport('pdf', 'executive_summary', $data['periode_mulai'] ?? null, $data['periode_selesai'] ?? null);

                $this->response()->streamDownload(
                    fn () => $pdf->output(),
                    'Laporan_Executive_Summary_'.now()->format('Y-m-d_His').'.pdf',
                    ['Content-Type' => 'application/pdf']
                );

                return;
            }

            if (($data['tipe_laporan'] ?? '') === 'campaign' && ($data['campaign_id'] ?? null)) {
                $pdf = $reportingService->generateCampaignReportPdf(
                    $data['campaign_id'],
                    $data['periode_mulai'] ?? null,
                    $data['periode_selesai'] ?? null
                );

                $reportingService->logExport('pdf', 'campaign_report', $data['periode_mulai'] ?? null, $data['periode_selesai'] ?? null);

                $this->response()->streamDownload(
                    fn () => $pdf->output(),
                    'Laporan_Campaign_'.now()->format('Y-m-d_His').'.pdf',
                    ['Content-Type' => 'application/pdf']
                );

                return;
            }

            Notification::make()
                ->title('Gagal')
                ->body('Pilih tipe laporan yang valid.')
                ->danger()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal Generate PDF')
                ->body('Terjadi kesalahan: '.$e->getMessage())
                ->danger()
                ->send();
        } finally {
            $this->isGeneratingPdf = false;
        }
    }
}
