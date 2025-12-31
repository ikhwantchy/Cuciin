<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return view('admin.placeholder', [
            'title' => 'Stok & Bahan',
            'message' => 'Halaman manajemen inventory dan stok bahan sedang dalam pengembangan.',
            'icon' => 'fa-boxes-stacked'
        ]);
    }
    
    public function create()
    {
        return back();
    }
    
    public function store(Request $request)
    {
        return back();
    }
    
    public function edit($id)
    {
        return back();
    }
    
    public function update(Request $request, $id)
    {
        return back();
    }
    
    public function destroy($id)
    {
        return back();
    }
}
