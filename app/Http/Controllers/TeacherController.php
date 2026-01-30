<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lehrer = [
        ["name" => "Fallier", "kuerzel" => "FAL" , "id" => "1"],
        ["name" => "Eken", "kuerzel" => "EKE" , "id" => "2"],
        ["name" => "Ahmed", "kuerzel" => "AHM" , "id" => "3"]
    ];

    return view('teachers.index', compact('lehrer'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teachers/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Temporäre Daten (wie in index)
               $lehrer = [
        ["name" => "Fallier", "kuerzel" => "FAL" , "id" => "1"],
        ["name" => "Eken", "kuerzel" => "EKE" , "id" => "2"],
        ["name" => "Ahmed", "kuerzel" => "AHM" , "id" => "3"]
    ];

        return view('teachers/show', ["id" => $id]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
