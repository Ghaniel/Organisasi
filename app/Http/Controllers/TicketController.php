<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TicketExport;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ticket = Ticket::all();
        return view('admin.ticket.index', compact('ticket'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.ticket.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg',
            'category' => 'required',
            'price' => 'required|numeric'
        ], [
            'title.required' => 'Judul wajib diisi',
            'poster.mimes' => 'Format gambar harus jpeg, png, jpg, webp, atau svg',
            'category.required' => 'Kategori harus di isi',
            'price.required' => 'Harga harus di isi',
            'price.numeric' => 'Harga harus di isi dengan angka'
        ]);

        $path = null;
        if ($request->file('poster')) {
            $poster = $request->file('poster');
            $namaFile = rand(1, 10) . '-poster.' . $poster->getClientOriginalExtension();
            $path = $poster->storeAs("poster", $namaFile, "public");
        }

        $ticket = Ticket::create([
            'title' => $validated['title'],
            'poster' => $path,
            'category' => $validated['category'],
            'price' => $validated['price'],
            'actived' => 1
        ]);

        if ($ticket) {
            return redirect()->route('admin.tickets.index')->with('success', 'Berhasil menambah ticket');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data');
        }
    }

    public function trash()
    {
        $ticketTrash = Ticket::onlyTrashed()->get();
        return view('admin.ticket.trash', compact('ticketTrash'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ticket = Ticket::find($id);
        return view('admin.ticket.edit', compact('ticket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $request->validate([
        'title' => 'required',
        'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg',
        'category' => 'required',
        'price' => 'required|numeric'
    ], [
        'title.required' => 'Judul wajib diisi',
        'poster.mimes' => 'Format gambar harus jpeg, png, jpg, webp, atau svg',
        'category.required' => 'Kategori harus di isi',
        'price.required' => 'Harga harus di isi',
        'price.numeric' => 'Harga harus di isi dengan angka'
    ]);
    $ticket = Ticket::find($id);
    $path = $ticket->poster;
    if ($request->file('poster')) {

        $posterSebelumnya = storage_path('app/public/' . $ticket->poster);
        if (file_exists($posterSebelumnya)) {
            unlink($posterSebelumnya);
        }

        $poster = $request->file('poster');
        $namaFile = rand(1,10) . '-poster.' . $poster->getClientOriginalExtension();
        $path = $poster->storeAs("poster", $namaFile, "public");
    }
    $ticket->update([
        'title' => $request->title,
        'poster' => $path,
        'category' => $request->category,
        'price' => $request->price,

    ]);
        if($ticket) {
            return redirect()->route('admin.tickets.index')->with('success', 'Berhasil merubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data');
        }
    }

    public function nonaktif(string $id)
    {
        Ticket::where('id', $id)->update([
            'actived' => 0
        ]);
        return redirect()->route('admin.tickets.index')->with('success', 'Berhasil MeNon-aktifkan Ticket!');
    }

    public function aktif(string $id)
    {
        Ticket::where('id', $id)->update([
            'actived' => 1
        ]);
        return redirect()->route('admin.tickets.index')->with('success', 'Berhasil Mengaktifkan kembali Ticket!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Ticket::where('id', $id)->delete();
        return redirect()->route('admin.tickets.index')->with('success', 'Data Berhasil di Hapus');
    }

    public function restore(string $id)
    {
        Ticket::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route('admin.tickets.trash')->with('success', 'Data Berhasil di Restore');
    }

    public function deletePermanent(string $id)
    {
        $ticket = Ticket::onlyTrashed()->find($id);
        $posterSebelumnya = storage_path('app/public/' . $ticket->poster);
        if (file_exists($posterSebelumnya)) {
            unlink($posterSebelumnya);
        }
        $ticket->forceDelete();
        return redirect()->route('admin.tickets.trash')->with('success', 'Data Berhasil Dihapus Permanen');
    }

    public function exportExcel()
    {
        $namafile = 'Data-Ticket.xlsx';
        return Excel::download(new TicketExport, $namafile);
    }
}
