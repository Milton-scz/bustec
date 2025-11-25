<?php

namespace App\Http\Controllers;

use App\Models\PageViews;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PageViewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $pageviews = PageViews::all();

        return Inertia::render('GestionarReportesEstadisticas/Views/index', [
            'views' => $pageviews,
        ]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PageViews $pageViews)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PageViews $pageViews)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PageViews $pageViews)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PageViews $pageViews)
    {
        //
    }
}
