<?php

namespace App\Http\Controllers;

use App\Models\PaymentDetail;
use Illuminate\Http\Request;

class PaymentDetailController extends Controller
{
    public function index()
    {
        $payments = PaymentDetail::with('donation')->latest()->get();
        return view('payment-details.index', compact('payments'));
    }
}