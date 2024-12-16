<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Category;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::paginate(10);
        return view('admin.service.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get all Categories
        $categories = Category::all();
        return view('admin.service.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request)
    {
        $data = $request->validated();
        Service::create($data);
        return to_route('admin.service.index')->with('success', __('keywords.services.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view('admin.service.show', get_defined_vars());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $categories = Category::all();
        return view('admin.service.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     * Store Request Used here cause it's not required Another Request
     */
    public function update(StoreServiceRequest $request, Service $service)
    {
        $data = $request->validated();
        $service->update($data);
        return to_route('admin.service.index')->with('success', __('keywords.services.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        try {
            $service->delete();
            return to_route('admin.service.index')->with('success', __('keywords.services.deleted'));
        } catch (\Throwable $th) {
            $service->delete();
            return to_route('admin.service.index')->with('error', __('keywords=.not_deleted'));
        }
    }
}
