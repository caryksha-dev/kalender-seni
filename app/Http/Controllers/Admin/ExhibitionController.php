<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    public function index()
    {
        $data = Exhibition::all();
        return view('admin.exhibitions.index', compact('data'));
    }

    public function create()
    {
        return view('admin.exhibitions.create');
    }

    public function store(Request $request)
    {
        Exhibition::create($request->all());
        return redirect()->route('exhibitions.index');
    }

    public function edit(Exhibition $exhibition)
    {
        return view('admin.exhibitions.edit', compact('exhibition'));
    }

    public function update(Request $request, Exhibition $exhibition)
    {
        $exhibition->update($request->all());
        return redirect()->route('exhibitions.index');
    }

    public function destroy(Exhibition $exhibition)
    {
        $exhibition->delete();
        return back();
    }
}
