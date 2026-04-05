<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DashboardData; 
use Illuminate\Support\Arr; 

class DashboardController extends Controller
{
    public function index() 
    {
        $rekapData = DashboardData::all(); 
        return view('dashboard', ['rekapData' => $rekapData, 'path' => '']);
    }

    public function show($path) 
    {
        $segments = explode('/', $path);
        $rootName = $segments[0]; 
        $remainingSegments = array_slice($segments, 1);
        
        $internalPath = implode('.', $remainingSegments);

        $data = DashboardData::where('nama_data', $rootName)->firstOrFail(); 
        
        $detailArray = $data->detail ?? [];

        if (is_string($detailArray)) {
            $detailArray = json_decode($detailArray, true) ?? [];
        }
        if (is_object($detailArray)) {
            $detailArray = (array) $detailArray;
        }

        $currentData = $internalPath 
            ? data_get($detailArray, $internalPath) 
            : $detailArray;

        return view('detail_halaman', [
            'data'        => $data,
            'rootName'    => $rootName,
            'path'        => $path, 
            'segments'    => $segments,
            'currentData' => $currentData
        ]); 
    }

    public function store(Request $request) 
    {
        $request->validate([
            'nama_data' => 'required',
            'tipe_data' => 'required'
        ]);

        $currentPath = $request->input('current_path'); 

        if ($currentPath) {
            $segments = explode('/', $currentPath);
            $rootName = $segments[0];
            
            $remainingSegments = array_slice($segments, 1);
            $internalPath = implode('.', $remainingSegments);

            $data = DashboardData::where('nama_data', $rootName)->firstOrFail();
            
            // Ambil salinan data sebagai array murni
           $tempDetail = $data->detail ?? [];

            if (is_string($tempDetail)) {
                $decoded = json_decode($tempDetail, true);
                $tempDetail = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : []; // kalau string biasa (bukan JSON), init jadi array kosong
            }
            if (is_object($tempDetail)) {
                $tempDetail = (array) $tempDetail;
            }
            $newKey = $request->nama_data;
            if ($request->tipe_data == 'Objek') {
                $newValue = [];
            } elseif ($request->tipe_data == 'Integer (Int)') {
                $newValue = (int) $request->input('value', 0);
            } else {
                $newValue = $request->input('value', '');
            }
            
            $fullInternalPath = $internalPath ? $internalPath . '.' . $newKey : $newKey;

            // Update array sementara
            Arr::set($tempDetail, $fullInternalPath, $newValue);

            /**
             * SOLUSI UNTUK ERROR PHP2436 (Readonly):
             * Kita gunakan update() atau fill(). Ini akan membungkus data array 
             * dan menyimpannya secara atomik ke MongoDB tanpa menyentuh property secara langsung.
             */
            $data->update([
                'detail' => $tempDetail
            ]);

            return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
        } else {
            DashboardData::create([
                'nama_data' => $request->nama_data,
                'tipe_data' => $request->tipe_data,
                'detail'    => ($request->tipe_data == 'Objek') ? [] : $request->input('value', '') 
            ]);

            return redirect()->route('dashboard')->with('success', 'Dokumen utama dibuat!');
        }
    }

    public function getContent($nama)
    {
        $data = DashboardData::where('nama_data', $nama)->firstOrFail();
        return view('partials.detail_content', compact('data'));
    }

    public function update(Request $request, $id) 
    {
        $data = DashboardData::findOrFail($id);
        $data->update([
            'nama_data' => $request->nama_data,
            'tipe_data' => $request->tipe_data,
        ]);

        return redirect()->back()->with('success', 'Update berhasil!');
    }

    public function destroy($id) 
    {
        $data = DashboardData::findOrFail($id);
        $data->delete();
        return redirect()->route('dashboard')->with('success', 'Data dihapus!');
    }
}