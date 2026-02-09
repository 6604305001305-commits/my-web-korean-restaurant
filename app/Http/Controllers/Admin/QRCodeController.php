<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRCodeController extends Controller
{
    public function index()
    {
        $tables = Table::where('is_active', true)
            ->orderBy('table_number')
            ->get();
        
        return view('admin.qrcodes.index', compact('tables'));
    }

    public function generate($tableId)
    {
        $table = Table::findOrFail($tableId);
        
        // Generate QR Code URL
        $url = route('qr.scan', $table->qr_code);
        
        // Generate QR Code as PNG
        $qrCode = QrCode::format('png')
            ->size(300)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($url);
        
        return response($qrCode)
            ->header('Content-Type', 'image/png');
    }

    public function download($tableId)
    {
        $table = Table::findOrFail($tableId);
        
        $url = route('qr.scan', $table->qr_code);
        
        $qrCode = QrCode::format('png')
            ->size(500)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($url);
        
        return response($qrCode)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="table-' . $table->table_number . '-qrcode.png"');
    }

    public function print()
    {
        $tables = Table::where('is_active', true)
            ->orderBy('table_number')
            ->get();
        
        return view('admin.qrcodes.print', compact('tables'));
    }
}