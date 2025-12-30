<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\ReportsExport;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $report = Report::with('user')->get();
        $report = Report::where('province', 'LIKE', '%' . $request->province . '%')->orderBy('created_at', 'desc')->simplePaginate(2);

        // Kirim  laporan ke view
        return view('report.index', compact('report'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {


        return view('report.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    // Validasi input
    $validated = $request->validate([
        'description' => 'required|string',
        'type' => 'required|string',
        'province' => 'required|string',
        'regency' => 'required|string',
        'subdistrict' => 'required|string',
        'village' => 'required|string',
        'statement' => 'required|boolean',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    // Proses penyimpanan data
    $report = new Report();
    $report->user_id = Auth::id(); // Pastikan user sedang login
    $report->description = $validated['description'];
    $report->type = $validated['type'];
    $report->province = $validated['province'];
    $report->regency = $validated['regency'];
    $report->subdistrict = $validated['subdistrict'];
    $report->village = $validated['village'];
    $report->statement = $validated['statement'];
    $report->voting = 0; // Default nilai voting
    $report->viewers = 0; // Default nilai viewers

    // Simpan file gambar jika ada
    if ($request->hasFile('image')) {
        $report->image = $request->file('image')->store('reports', 'public');
    }

    // Simpan laporan ke database
    $report->save();

    // Redirect dengan pesan sukses
    return redirect()->back()->with('success', 'Laporan berhasil dikirim.');
    }



    public function show($id)
    {
        $report = Report::find($id);

        if (!$report) {
            return redirect()->route('report.article')->with('error', 'Laporan tidak ditemukan.');
        }

        // Ambil data komentar
        $comments = $report->comments; // Mengambil komentar terkait

        // Tambahkan jumlah viewers
        $report->viewers += 1;
        $report->save();

        return view('report.show', compact('report', 'comments'));
    }


     public function storeComment(Request $request, $id)
     {
         $request->validate([
             'comment' => 'required|string|max:500',
         ]);

         $report = Report::findOrFail($id);

         Comment::create([
             'report_id' => $report->id,
             'user_id' => auth()->id(),
             'comment' => $request->comment,
         ]);

         return redirect()->route('report.show', $id)->with('success', 'Komentar berhasil ditambahkan.');
     }



     public function vote($id) {
        $report = Report::findOrFail($id);

        $votedByUser = session('voted_reports', []);

        if (in_array($report->id, $votedByUser)) {
            $report->voting -= 1;
            $report->save();
            $votedByUser = array_diff($votedByUser, [$report->id]);
            session(['voted_reports' => $votedByUser]);

            $message = 'Vote berhasil dihapus';
        } else {
            $report->voting += 1;
            $report->save();
            $votedByUser[] = $report->id;
            session(['voted_reports'=> $votedByUser]);

            $message = 'Vote berhasil ditambahkan';
        }

        return redirect()->route('report.article')->with('success', $message);
    }
    /**
     * Update the specified resource in storage.
     */
    public function myReport()
    {
        $user = auth()->user();
        $reports = Report::where('user_id', $user->id)->with('responses')->get();

        return view('report.monitoring', compact('reports'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $report = Report::findOrFail($id);
        $report->delete();

        return redirect()->route('report.myReport')->with('success', 'Laporan berhasil dihapus.');
    }
}
