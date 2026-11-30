<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AggregateDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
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
        // $validated = $request->validate([
        //     'data.*.aggregate_date' => 'required|date_format:Y-m-d',
        //     'data.*.items.*.provider'       => 'required|string|max:255',
        //     'data.*.items.*.sample_count'   => 'required|integer',
        //     'data.*.items.*.technology'   => 'required|string|max:255',
        //     'data.*.items.*.consistency'   => 'required|decimal:0,2',
        //     'data.*.items.*.good_sample'   => 'required|decimal:0,2',
        //     'data.*.items.*.bad_sample'   => 'required|decimal:0,2',
        // ]);

        // echo `${$validated}`;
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
