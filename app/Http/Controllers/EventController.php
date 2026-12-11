<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Models\EventRegistration;
use Illuminate\Validation\Rule;

class EventController extends Controller
{

    // MENAMPILKAN EVENT UNTUK USER
    public function userIndex(Request $request)
    {
        $search = trim($request->query('q', ''));
        $city = $request->query('city', '');

        // Mengambil semua daftar kota
        $cities = Event::whereNotNull('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        // Menghitung seluruh event
        $totalEvents = Event::count();

        // Mengambil event berdasarkan pencarian dan filter
        $events = Event::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%")
                        ->orWhere('categories', 'like', "%{$search}%");
                });
            })
            ->when($city !== '', function ($query) use ($city) {
                $query->where('city', $city);
            })
            ->orderBy('event_date', 'asc')
            ->get();

        return view('user.event.index', compact(
            'events',
            'cities',
            'search',
            'city',
            'totalEvents'
        ));
    }

    // MENAMPILKAN DETAIL EVENT UNTUK ADMIN
    public function show(Event $event)
    {
        return view('admin.event.show', compact('event'));
    }


    // MENAMPILKAN DETAIL EVENT UNTUK USER
    public function userShow(Event $event)
    {
        $registration = EventRegistration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->latest()
            ->first();

        return view('user.event.show', compact('event', 'registration'));
    }

    // MENAMPILKAN SEMUA EVENT
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $city = $request->query('city');

        $events = Event::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%")
                        ->orWhere('categories', 'like', "%{$search}%");
                });
            })
            ->when($city, fn ($query) => $query->where('city', $city))
            ->orderByRaw('registration_deadline IS NULL')
            ->orderBy('registration_deadline')
            ->paginate(10)
            ->withQueryString();

        $cities = Event::query()
            ->whereNotNull('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('admin.event.index', compact('events', 'cities', 'search', 'city'));
    }

    // MENYIMPAN EVENT BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'city' => 'required|string|max:255',
            'venue' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'registration_fee' => 'required|numeric|min:0',
            'categories' => 'nullable|string',
            'description' => 'required|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'registration_deadline' => 'required|date',
        ]);

        $validated['event_date'] = $validated['date'] . ' ' . $validated['time'];

        if (Carbon::parse($validated['registration_deadline'])->gt(Carbon::parse($validated['event_date']))) {
            return back()->withErrors(['registration_deadline' => 'Registration deadline cannot be after the event date and time.'])->withInput();
        }

        unset($validated['date'], $validated['time']);

        // Simpan gambar ke storage
        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('events', 'public');
        }

        Event::create($validated);

        return redirect()
            ->route('admin.events')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    // MENGUBAH DATA EVENT
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'city' => 'required|string|max:255',
            'venue' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'registration_fee' => 'required|numeric|min:0',
            'categories' => 'nullable|string',
            'description' => 'required|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'registration_deadline' => 'required|date',
        ]);

        $validated['event_date'] = $validated['date'] . ' ' . $validated['time'];

        if (Carbon::parse($validated['registration_deadline'])->gt(Carbon::parse($validated['event_date']))) {
            return back()->withErrors(['registration_deadline' => 'Registration deadline cannot be after the event date and time.'])->withInput();
        }

        unset($validated['date'], $validated['time']);

        // Jika poster baru diupload
        if ($request->hasFile('poster')) {

            // Hapus poster lama
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }

            // Simpan poster baru
            $validated['poster'] = $request->file('poster')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()
            ->route('admin.events')
            ->with('success', 'Event berhasil diperbarui!');
    }

    // MENGHAPUS EVENT
    public function destroy(Event $event)
    {
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }
        
        $event->delete();

        return redirect()
            ->route('admin.events')
            ->with('success', 'Event berhasil dihapus!');
    }



    // MENAMPILKAN HALAMAN REGISTRASI
    public function registration(Event $event)
    {
        $user = auth()->user();

        // Memeriksa apakah registrasi sudah ditutup
        if (
            $event->event_date < now() ||
            ($event->registration_deadline && $event->registration_deadline < now())
        ) {
            return redirect()
                ->route('user.events.show', $event->id)
                ->with('error', 'Registration for this event is already closed.');
        }

        // Memeriksa apakah user sudah pernah mendaftar
        $alreadyRegistered = EventRegistration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->exists();

        if ($alreadyRegistered) {
            return redirect()
                ->route('user.events.show', $event->id)
                ->with('error', 'You have already registered for this event.');
        }

        return view('user.event.registration', compact('event', 'user'));
    }


    // MENYIMPAN REGISTRASI EVENT
    public function register(Request $request, Event $event)
    {
        // Memeriksa batas waktu registrasi
        if (
            $event->event_date < now() ||
            ($event->registration_deadline && $event->registration_deadline < now())
        ) {
            return back()->with('error', 'Registration for this event is already closed.');
        }

        // Memeriksa registrasi ganda
        $alreadyRegistered = EventRegistration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->exists();

        if ($alreadyRegistered) {
            return redirect()
                ->route('user.events.show', $event->id)
                ->with('error', 'You have already registered for this event.');
        }

        // Mengambil kategori yang tersedia
        $categories = array_filter(
            preg_split('/[,;|]+/', $event->categories ?? '')
        );

        // Validasi form
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'category' => ['nullable', 'string', Rule::in($categories)],
            'payment_proof' => [
                $event->registration_fee > 0 ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        // Upload bukti pembayaran
        $paymentProof = null;

        if ($request->hasFile('payment_proof')) {
            $paymentProof = $request->file('payment_proof')
                ->store('payment-proofs', 'public');
        }

        // Menyimpan data registrasi
        $registration =EventRegistration::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'full_name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'phone' => $validated['phone'],
            'category' => $validated['category'] ?? null,
            'payment_proof' => $paymentProof,
            'registration_status' => 'pending',
        ]);

    return redirect()->route('user.events.notice', $registration->id);
    }

    // MENAMPILKAN NOTICE REGISTRASI
    public function notice(EventRegistration $registration)
    {
        // Memastikan registrasi milik user yang sedang login
        abort_unless(
            $registration->user_id === auth()->id(),
            403
        );

        $registration->load('event', 'user');

        return view('user.event.notice', compact('registration'));
    }
}
