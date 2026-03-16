<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'type'       => 'required|string|max:255',
            'score'      => 'required|numeric|min:0|max:100',
            'date'       => 'required|date',
            'notes'      => 'nullable|string',
        ]);

        Activity::create($validatedData);
        return back()->with('success', 'Actividad evaluable añadida correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activity $activity)
    {
        $validatedData = $request->validate([
            'type'  => 'required|string|max:255',
            'score' => 'required|numeric|min:0|max:100',
            'date'  => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // Actualizar el registro en la base de datos
        $activity->update($validatedData);

        // Redirigir de vuelta a la materia específica
        return redirect()->route('subjects.show', $activity->subject_id)->with('success', 'Actividad actualizada con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activity $activity)
    {
        $subjectId = $activity->subject_id;
        
        $activity->delete();

        return redirect()->route('subjects.show', $subjectId)->with('success', 'Actividad eliminada correctamente.');
    }
}
