<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query=$jobs=JobVacancy::query();

        if ($request->has('search') && $request->has('filter')) {

            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('location', 'like', "%{$request->search}%")
                  ->orWhereHas('company', function($q) use ($request) {
                      $q->where('name', 'like', "%{$request->search}%");
                  });
            })->where('type', $request->filter);
        }

        if ($request->has('search') && $request->input('filter')==null) {
            $search=$request->input('search');
            $query->where('title','like',"%{$search}%")
                  ->orWhere('location','like',"%{$search}%")
                  ->orWhereHas('company', function($q) use ($search){
                      $q->where('name','like',"%{$search}%");
                  });
        }

        if ($request->has('filter') && $request->input('search')==null) {
            $filter = $request->filter;
            $query->where('type', $filter);
        }

        $jobs = $query->latest()->paginate(10)->withQueryString();
        return view('dashboard', compact('jobs'));
    }

        
}
