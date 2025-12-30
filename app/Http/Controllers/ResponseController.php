<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Response;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;


class ResponseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $user = Auth::user();
        // $province = $user->Staff_Province->province ?? null;

        // if (!$province) {
        //     return redirect()->back()->with('error', 'Provinsi Anda tidak ditemukan.');
        // }

        // Ambil laporan sesuai provinsi staff
        // $reports = Report::with('user')
        //     ->where('province', $province)
        //     ->get();
        $report = Report::all();

        return view('response.index', compact('report'));
    }

    public function show($id)
    {
        $report = Report::with('comments', 'responses')->findOrFail($id);

        return view('response.show', compact('report'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Response $response)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Response $response)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Response $response)
    {
        //
    }
}
