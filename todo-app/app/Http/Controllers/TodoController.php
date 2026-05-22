<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TodoController extends Controller
{
    // 1. DASHBOARD UTAMA
    public function dashboard() {
        $todos = DB::table('todos')->get();
        $totalTask = $todos->count();
        $completedTask = $todos->where('is_completed', 1)->count();
        $activeTask = $totalTask - $completedTask;
        $progressPercent = $totalTask > 0 ? round(($completedTask / $totalTask) * 100) : 0;

        $totalMinus = DB::table('jam_minus')->sum('jumlah_jam') ?? 0;
        $totalPlus = DB::table('jam_plus')->sum('jumlah_jam') ?? 0;
        $saldoJam = $totalPlus + $totalMinus; // Penjumlahan langsung karena minus sudah negatif

        return view('utama', compact('progressPercent', 'totalTask', 'completedTask', 'activeTask', 'totalMinus', 'totalPlus', 'saldoJam'));
    }

    // 2. MODUL TO-DO APP (MANAJEMEN TUGAS)
    public function tugas() {
        $todos = DB::table('todos')->orderBy('id', 'desc')->get();
        $totalTask = $todos->count();
        $completedTask = $todos->where('is_completed', 1)->count();
        $activeTask = $totalTask - $completedTask;
        $progressPercent = $totalTask > 0 ? round(($completedTask / $totalTask) * 100) : 0;

        $academicCount = $todos->where('category', 'academic')->count();
        $workshopCount = $todos->where('category', 'workshop')->count();
        $aiCount = $todos->where('category', 'ai_project')->count();

        $recentActivities = DB::table('todos')->orderBy('updated_at', 'desc')->take(3)->get();

        return view('tugas', compact('todos', 'totalTask', 'completedTask', 'activeTask', 'progressPercent', 'academicCount', 'workshopCount', 'aiCount', 'recentActivities'));
    }

    public function storeTugas(Request $request) {
        $request->validate(['task_name' => 'required|string|max:255', 'category' => 'required|string', 'due_date' => 'required|date']);
        DB::table('todos')->insert(['task_name' => $request->task_name, 'category' => $request->category, 'due_date' => $request->due_date, 'is_completed' => 0, 'created_at' => now(), 'updated_at' => now()]);
        return redirect()->back();
    }

    public function updateTugas($id) {
        $todo = DB::table('todos')->where('id', $id)->first();
        if ($todo) { DB::table('todos')->where('id', $id)->update(['is_completed' => !$todo->is_completed, 'updated_at' => now()]); }
        return redirect()->back();
    }

    public function destroyTugas($id) {
        DB::table('todos')->where('id', $id)->delete();
        return redirect()->back();
    }

    // 3. MODUL NERACA JAM KERJA (DENGAN PROTEKSI INPUT NEGATIF & POSITIF)
    public function jamKerja() {
        $dataMinus = DB::table('jam_minus')->orderBy('id', 'desc')->get();
        $dataPlus  = DB::table('jam_plus')->orderBy('id', 'desc')->get();
        
        $totalMinus = $dataMinus->sum('jumlah_jam') ?? 0; // Menghasilkan nilai negatif (ex: -15)
        $totalPlus  = $dataPlus->sum('jumlah_jam') ?? 0;  // Menghasilkan nilai positif (ex: 5)
        $saldoJam   = $totalPlus + $totalMinus;           // Rumus matematika: 5 + (-15) = -10

        return view('jam_kerja', compact('dataMinus', 'dataPlus', 'totalMinus', 'totalPlus', 'saldoJam'));
    }

    public function storeMinus(Request $request) {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah_jam' => 'required|numeric',
            'tanggal'    => 'required|date'
        ]);

        $jamInput = $request->jumlah_jam;
        // PROTEKSI OTOMATIS: Jika diinput angka positif, paksa kalikan -1 agar menjadi negatif
        if ($jamInput > 0) {
            $jamInput = $jamInput * -1;
        }

        DB::table('jam_minus')->insert([
            'keterangan' => $request->keterangan,
            'jumlah_jam' => $jamInput,
            'tanggal'    => $request->tanggal,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back();
    }

    public function storePlus(Request $request) {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah_jam' => 'required|numeric|min:1', // Wajib positif minimal 1 jam
            'tanggal'    => 'required|date'
        ]);

        DB::table('jam_plus')->insert([
            'keterangan' => $request->keterangan,
            'jumlah_jam' => $request->jumlah_jam,
            'tanggal'    => $request->tanggal,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back();
    }

    public function destroyMinus($id) {
        DB::table('jam_minus')->where('id', $id)->delete();
        return redirect()->back();
    }

    public function destroyPlus($id) {
        DB::table('jam_plus')->where('id', $id)->delete();
        return redirect()->back();
    }

    // 4. MODUL PAPAN PESAN & BROADCAST
    public function kontak() {
        $contacts = DB::table('contacts')->orderBy('is_done', 'asc')->orderBy('id', 'desc')->get();
        return view('kontak', compact('contacts'));
    }

    public function storeKontak(Request $request) {
        $request->validate(['nama' => 'required|string|max:255', 'pesan' => 'required|string']);
        DB::table('contacts')->insert(['nama' => $request->nama, 'pesan' => $request->pesan, 'keterangan' => $request->keterangan, 'is_done' => 0, 'created_at' => now(), 'updated_at' => now()]);
        return redirect()->back();
    }

    public function updateKontak($id) {
        $msg = DB::table('contacts')->where('id', $id)->first();
        if ($msg) { DB::table('contacts')->where('id', $id)->update(['is_done' => !$msg->is_done, 'updated_at' => now()]); }
        return redirect()->back();
    }

    public function destroyKontak($id) {
        DB::table('contacts')->where('id', $id)->delete();
        return redirect()->back();
    }
}