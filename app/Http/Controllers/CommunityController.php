<?php

namespace App\Http\Controllers;

use App\Models\Community;
use Illuminate\Http\Request;
use App\Models\City;

class CommunityController extends Controller
{
    public function index()
    {
        $communities = Community::with('city')->latest()->get();
        $cities = City::all();

        return view('admin.communities.index', compact('communities', 'cities'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'name' => 'required|max:150',
            'category' => 'required|max:100',
            'description' => 'required',
            'location' => 'required',
            'schedule' => 'required',
            'whatsapp_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('communities', 'public');
        }

        Community::create([
            'city_id' => $request->city_id,
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'location' => $request->location,
            'schedule' => $request->schedule,
            'whatsapp_url' => $request->whatsapp_url,
            'instagram_url' => $request->instagram_url,
            'image' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Community added successfully!');
    }
}