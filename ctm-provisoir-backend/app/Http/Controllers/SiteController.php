<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiteStoreRequest;
use App\Http\Requests\SiteUpdateRequest;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{

    // list of sites:
    public function index()
    {
        return site::all();
    }

    // Add a new customer to the database
    public function store(SiteStoreRequest $request)
    {
        return Site::create($request->validated());
    }

    // Display the specified site
    public function show(Site $site)
    {
        return $site;
    }

    // Update the specified site in storage
    public function update(SiteUpdateRequest $request, Site $site)
    {
        $site->update($request->validated());
        return $site;
    }

    // Remove the specified site from storage.
    public function destroy(Site $site)
    {
        $site->delete();
        return response()->json(['message' => 'Site deleted']);
    }
}
