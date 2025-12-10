<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SchedduleExport;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedule = Schedule::with('ticket')->get();
        $ticket = Ticket::all();
        return view('staff.schedule.index', compact('schedule', 'ticket'));
    }

    public function home()
    {
        $schedules = Schedule::orderBy('created_at', 'desc')->limit(4)->get();
        return view('home', compact('schedules'));
    }

    public function detail($id)
    {
        $schedule = Schedule::with('ticket')->find($id);
        if (!$schedule) {
            return redirect()->route('home')->with('error', 'Jadwal tidak ditemukan.');
        }
        return view('admin.schedule.detail', compact('schedule'));
    }

    public function markAsPaid(Payment $payment)
    {
        $payment->status = 'paid';
        $payment->save();
        return back()->with('success', 'Payment confirmed!');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $titles = Ticket::where('actived', 1)->get();
        return view('staff.schedule.create', compact('titles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'show_day'  => 'required|date',
        ]);

        Schedule::create([
            'ticket_id' => $request->ticket_id,
            'show_day'  => $request->show_day,
            'location'  => 'SMK WIKRAMA BOGOR',
        ]);

        return redirect()->route('staff.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule , $id)
    {
        $titles = Ticket::all();
        $schedule = Schedule::find($id);
        return view('staff.schedule.edit', compact('schedule', 'titles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'ticket_id' => 'required',
            'show_day' => 'required'
        ], [
            'ticket_id.required' => 'Event Harus Diisi',
            'show_day.required' => 'Tanggal Tayang Harus Diisi'
        ]);
        $updateData = Schedule::where('id', $id)->update([
            'ticket_id' => $request->ticket_id,
            'show_day' => $request->show_day
        ]);
        if ($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()->with('error', 'Data gagal diubah coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Menghapus Data');
    }

    public function trash(){
        $scheduleTrash = Schedule::onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id){
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Data Berhasil Dikembalikan');
    }

    public function deletePermanent($id){
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Data Berhasil Dihapus Permanen');
    }

    public function exportExcel(){
        $namafile = 'Data-Schedule.xlsx';
        return Excel::download(new SchedduleExport, $namafile);
    }
}
