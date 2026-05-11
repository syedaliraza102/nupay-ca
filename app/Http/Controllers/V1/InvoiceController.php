<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;

class InvoiceController extends Controller
{
    //
    public function index()
    {
        return view('dashboard.invoices.V1.index');
    }
}
