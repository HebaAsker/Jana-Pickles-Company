<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\payments\StorePaymentRequest;
use App\Models\Category;
use App\Models\Client;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::paginate(10);
        $totalPrice = Payment::sum('price');

        return view('admin.payment.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.payment.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request)
    {
        $data = $request->validated();
        Payment::create($data);
        return to_route('admin.payment.index')->with('success', __('keywords.payment.added'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        return view('admin.payment.show', get_defined_vars());
    }

    public function print($payment_id)
    {
        $payment = Payment::where('id', $payment_id)->first();
        $printer_name= 'xp';
        try {
            // Connect to the default printer
            // $connector = new NetworkPrintConnector('127.0.0.1', 1234); // Empty string for default printer
            $connector = new WindowsPrintConnector($printer_name);
            $printer = new Printer($connector);
            // Print receipt
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("Receipt\n");
            $printer->text($payment->created_at->format('Y-m-d H:i:s') . "\n");
            $printer->text("-------------------------------\n");
            $printer->feed(10);
            // Payment details
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("إيصال الدفع\n");
            $printer->text("رقم الدفع: {$payment->id}\n");
            $printer->text('الخدمة: ' . $payment->service->name . "\n");
            $printer->text("المبلغ: {$payment->amount}\n");
            $printer->text("Yousef Jellyfish \n");
            $printer->text("يوسف مراد\n");
            $printer->feed(10);
            $printer->cut();
            $printer->close(); // Close printer connection
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to print receipt: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        $categories = Category::all();
        $services = Service::all();
        return view('admin.payment.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePaymentRequest $request, Payment $payment)
    {
        $data = $request->validated();
        $payment->update($data);
        return to_route('admin.payment.index')->with('success', __('keywords.payment.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        try {
            $payment->delete();
            return redirect()->route('admin.payment.index')->with('success', __('keywords.payment.deleted'));
        } catch (\Throwable $th) {
            return redirect()->route('admin.absences.index')->with('error', __('keywords.not_deleted'));
        }
    }
}
