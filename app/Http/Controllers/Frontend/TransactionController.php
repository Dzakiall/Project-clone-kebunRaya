<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'quantity' => 'required|integer|min:1|max:10',
            'visit_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:500'
        ]);

        $ticket = Ticket::findOrFail($request->ticket_id);

        // Cek ketersediaan tiket
        if (!$ticket->isAvailable($request->visit_date, $request->quantity)) {
            return back()->with('error', 'Tiket tidak tersedia untuk tanggal tersebut.');
        }

        // Buat transaksi
        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'ticket_id' => $ticket->id,
            'quantity' => $request->quantity,
            'total_price' => $ticket->price * $request->quantity,
            'visit_date' => $request->visit_date,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        return redirect()->route('transactions.invoice', $transaction->id)
            ->with('success', 'Tiket berhasil dipesan! Silakan lakukan pembayaran.');
    }

    public function history()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with('ticket')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('frontend.transactions.history', compact('transactions'));
    }

    public function invoice($id)
    {
        $transaction = Transaction::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('ticket')
            ->firstOrFail();

        return view('frontend.transactions.invoice', compact('transaction'));
    }

    public function uploadPayment(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'payment_method' => 'required|in:transfer,bank,cash'
        ]);

        $transaction = Transaction::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        // Upload bukti pembayaran
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('payment-proofs', $filename, 'public');

            $transaction->update([
                'payment_proof' => $filename,
                'payment_method' => $request->payment_method,
                'status' => 'waiting_verification'
            ]);
        }

        return redirect()->route('transactions.history')
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }

    public function cancel($id)
    {
        $transaction = Transaction::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        $transaction->update(['status' => 'cancelled']);

        return redirect()->route('transactions.history')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
