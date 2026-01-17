<?php

namespace App\Http\Controllers;

use App\Models\SetTimer;
use Illuminate\Http\Request;

class SetTimerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = SetTimer::select('id', 'minutes', 'status')->get();
        return view('settimers.index', compact('datas'));        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = SetTimer::find($id);
        return view('settimers.edit', compact('data'));        
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'minutes' => 'required|integer|min:1|max:999',
            'status'  => 'required|in:0,1', // ONLY 0 or 1 allowed
        ]);
        $setTimerData = SetTimer::findOrFail($id);
        $setTimerData->update($validated);
        return redirect()->route('times.index')->with('success', 'Updated successfully');
    }
}
