<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TicketExport;

class TicketController extends Controller
{
    /**
     * Menampilkan semua tiket
     */
    public function index()
    {
        $tickets = Ticket::all();
        return view('admin.tickets.index', compact('tickets'));
    }

    /**
     * Menampilkan form tambah tiket (kalau nanti mau dibuat terpisah)
     */
    public function create()
    {
        return view('admin.tickets.create');
    }

    /**
     * Menyimpan tiket baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|min:5',
        ]);

        Ticket::create($request->all());
        return redirect()->route('admin.tickets.index')->with('success', 'Tiket berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit tiket
     */
    public function edit(string $id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('admin.tickets.edit', compact('ticket'));
    }

    /**
     * Memperbarui data tiket
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|min:5',
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->update($request->all());

        return redirect()->route('admin.tickets.index')->with('success', 'Tiket berhasil diperbarui!');
    }

    /**
     * Menghapus tiket
     */
    public function destroy(string $id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();

        return redirect()->route('admin.tickets.index')->with('success', 'Tiket berhasil dihapus!');
    }

    public function exportExcel()
    {
        $fileName = 'data-ticket.xlsx';
        return Excel::download(new TicketExport, $fileName);
    }

    public function trash()
    {
        $ticketTrash = Ticket::onlyTrashed()->get();
        return view('admin.tickets.trash', compact('ticketTrash'));
    }

    public function restore($id)
    {
        $ticket = Ticket::withTrashed()->findOrFail($id);
        $ticket->restore();

        return redirect()->route('admin.tickets.trash',)
        ->with('success', 'Tiker berhasil di pulihkan!');
    }

    public function forceDelete($id)
    {
        $ticket = Ticket::withTrashed()->findOrFail($id);
        $ticket->forceDelete();

        return redirect()->route('admin.tickets.trash')
            ->with('success', 'Tiket berhasil dihapus permanent!');
    }
}
