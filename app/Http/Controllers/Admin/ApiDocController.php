<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ApiDocController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:superadmin');
    }

    public function index()
    {
        $apiKey = (string) config('services.samsat.api_key');

        return view('admin.api_docs.index', [
            'baseUrl' => rtrim(url('/'), '/'),
            'samsatApiKey' => $apiKey,
            'samsatApiKeyConfigured' => $apiKey !== '',
        ]);
    }
}
