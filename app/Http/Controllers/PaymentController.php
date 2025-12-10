<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, $id)
    {
        $schedule = Schedule::with('ticket')->find($id);
        return view('transaksi.create', compact('schedule'));
    }

    public function checkout(Request $request, $id)
    {
        $schedule = Schedule::with('ticket')->find($id);

        $qty = $request->qty;
        $price = $schedule->ticket->price;
        $total = $qty * $price;
        session([
            'qty' => $qty,
            'total' => $total,
        ]);

        if($request->has('payment_status') && $request->payment_status == 'success'){
        $payment = new Payment();
        $payment->schedule_id = $schedule->id;
        $payment->qty = $qty;
        $payment->total = $total;
        $payment->status = 'paid';
        $payment->save();
    }

        return view('transaksi.checkout', compact('schedule', 'qty', 'total'));
    }

    public function processPayment(Request $request, $id)
    {
        $schedule = Schedule::with('ticket')->find($id);

        $qty = $request->qty;
        $price = $schedule->ticket->price;
        $total = $qty * $price;

        $payment = new Payment();
        $payment->order_id = Str::uuid();
        $payment->schedule_id = $schedule->id;
        $payment->qty = $qty;
        $payment->total = $total;
        $payment->status = 'paid';
        $payment->save();

        return redirect()->route('payments.qrcode', $payment->id);
    }

    public function qrcode(Request $request, $id)
    {
        $schedule = Schedule::with('ticket')->find($id);
        $payment = Payment::find($id);

        $schedule = $payment->schedule;
        $ticket = $schedule->ticket;

        $qty = $request->qty ?? session('qty');
        $total = $request->total ?? session('total');

        $qrContent = "Event: {$ticket->title}\n"
                    ."Qty: $qty\n"
                    ."Total: Rp " . number_format($total, 0, ',', '.');

        return view('transaksi.qrcode', compact(
            'payment',
            'schedule',
            'qty',
            'total',
            'qrContent'
        ));
    }

    public function exportPdf(Request $request, $id)
    {
        $schedule = Schedule::with('ticket')->find($id);

        $qty = $request->qty ?? session('qty');
        $total = $request->total ?? session('total');

        $qrContent = "Event: {$schedule->ticket->title}\n"
                    ."Qty: $qty\n"
                    ."Total: Rp " . number_format($total, 0, ',', '.');

        $pdf = Pdf::loadView('transaksi.qrcode-pdf', compact(
            'schedule',
            'qty',
            'total',
            'qrContent'
        ));

        return $pdf->download('tiket-'.$schedule->id.'.pdf');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        //
    }
}
