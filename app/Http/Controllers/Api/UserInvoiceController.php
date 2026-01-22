<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserInvoiceController extends Controller
{
    // public function downloadInvoice($order_id)
    // {
    //     $filePath = 'invoices/invoice_' . $order_id . '.pdf';
    //     if (!Storage::exists($filePath)) {
    //         abort(404);
    //     }
    //     return Storage::download($filePath);
    // }

}
