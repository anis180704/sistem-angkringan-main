<?php

namespace App\Filament\Resources\TableResource\Pages;

use App\Filament\Resources\TableResource;
use App\Models\Table;
use Filament\Resources\Pages\Page;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeTable extends Page
{
    protected static string $resource = TableResource::class;
    protected string $view = 'filament.pages.qr-code-table';
    protected static ?string $title = 'QR Code Meja';

    public Table $record;

    public function mount($record): void
    {
        $this->record = Table::findOrFail($record);
    }

    public function getQrCode()
    {
        $url = route('customer-order.index') . '?table=' . urlencode($this->record->table_number);
        return QrCode::size(500)
            ->format('svg')
            ->generate($url);
    }

    public function getOrderUrl()
    {
        return route('customer-order.index') . '?table=' . urlencode($this->record->table_number);
    }
}
