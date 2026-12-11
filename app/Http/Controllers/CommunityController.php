<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Event;
use App\Models\City;
use App\Models\CommunitySchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $cityId = $request->query('city');

        $communities = Community::with(['city', 'schedules'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($cityId, fn ($query) => $query->where('city_id', $cityId))
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $cities = City::orderBy('name')->get();

        return view('admin.communities.index', compact('communities', 'cities', 'search', 'cityId'));
    }

    public function show(Community $community)
{
    $community->load(['city', 'schedules']);

    $cities = City::all();

    return view('admin.communities.show', compact('community', 'cities'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'name' => 'required|max:150',
            'category' => 'required|max:100',
            'members' => 'required|integer|min:0',
            'short_description' => 'required|max:255',
            'description' => 'required',
            'location' => 'required',
            'schedules' => 'required|array|min:1',
            'schedules.*' => 'required|json',
            'whatsapp_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('communities', 'public');
        }

        // Simpan community
        $community = Community::create([
            'city_id' => $request->city_id,
            'name' => $request->name,
            'category' => $request->category,
            'members' => $request->members,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'location' => $request->location,
            'schedule' => '',
            'whatsapp_url' => $request->whatsapp_url,
            'instagram_url' => $request->instagram_url,
            'image' => $imagePath,
        ]);

        // Simpan semua jadwal community
        foreach ($request->schedules as $schedule) {
            $scheduleData = json_decode($schedule, true);

            $community->schedules()->create([
                'day' => $scheduleData['day'],
                'time' => $scheduleData['time'],
            ]);
        }

        return redirect()->back()->with('success', 'Community added successfully!');
    }

    public function update(Request $request, Community $community)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'name' => 'required|max:150',
            'category' => 'required|max:100',
            'members' => 'required|integer|min:0',
            'short_description' => 'nullable|max:255',
            'description' => 'required',
            'location' => 'required',
            'schedules' => 'required|array|min:1',
            'schedules.*' => 'required|json',
            'whatsapp_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $community->image;

        if ($request->hasFile('image')) {
            if ($community->image) {
                Storage::disk('public')->delete($community->image);
            }

            $imagePath = $request->file('image')->store('communities', 'public');
        }

        // Update data community
        $community->update([
            'city_id' => $request->city_id,
            'name' => $request->name,
            'category' => $request->category,
            'members' => $request->members,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'location' => $request->location,
            'schedule' => '',
            'whatsapp_url' => $request->whatsapp_url,
            'instagram_url' => $request->instagram_url,
            'image' => $imagePath,
        ]);

        // Hapus jadwal lama
        $community->schedules()->delete();

        // Simpan jadwal terbaru
        foreach ($request->schedules as $schedule) {
            $scheduleData = json_decode($schedule, true);

            $community->schedules()->create([
                'day' => $scheduleData['day'],
                'time' => $scheduleData['time'],
            ]);
        }

        return redirect()->back()->with('success', 'Community updated successfully!');
    }

    public function destroy(Community $community)
    {
        // Hapus gambar
        if ($community->image) {
            Storage::disk('public')->delete($community->image);
        }

        // Hapus community
        $community->delete();

        return redirect()->back()->with('success', 'Community deleted successfully!');
    }

    public function userIndex(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $cityId = $request->query('city');

        $communities = Community::with(['city', 'schedules'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($cityId, function ($query) use ($cityId) {
                $query->where('city_id', $cityId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $cities = City::orderBy('name')->get();

        return view('user.communities.index', compact(
            'communities',
            'cities',
            'search',
            'cityId'
        ));
    }

    public function userShow(Community $community)
    {
        // Ambil data city dan schedules
        $community->load(['city', 'schedules']);

        // Upcoming events berdasarkan kota community
        $upcomingEvents = Event::where('city', $community->city->name ?? '')
            ->where('event_date', '>=', now())
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();

        // Related communities berdasarkan kota atau kategori
        $relatedCommunities = Community::with('city')
            ->where('id', '!=', $community->id)
            ->where(function ($query) use ($community) {
                $query->where('city_id', $community->city_id)
                    ->orWhere('category', $community->category);
            })
            ->latest()
            ->take(3)
            ->get();

        return view('user.communities.show', compact(
            'community',
            'upcomingEvents',
            'relatedCommunities'
        ));
    }
}
