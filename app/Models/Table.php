<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Table extends Model
{
    protected $fillable = [
        'table_number',
        'capacity',
        'location',
        'status',
        'qr_code_data',
    ];

    /**
     * Generate QR Code untuk meja ini
     */
    public function generateQrCode()
    {
        $url = route('customer-order.index') . '?table=' . urlencode($this->table_number);
        return QrCode::size(300)
            ->format('svg')
            ->generate($url);
    }

    /**
     * Get QR Code URL
     */
    public function getQrCodeUrl()
    {
        $url = route('customer-order.index') . '?table=' . urlencode($this->table_number);
        return $url;
    }
}

