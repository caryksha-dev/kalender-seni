<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Exhibition;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index()
    {
        return view('frontend.calendar.index');
    }

    public function show($id)
    {
        $exhibition = Exhibition::findOrFail($id);
        
        $relatedExhibitions = Exhibition::where('category', $exhibition->category)
            ->where('id', '!=', $exhibition->id)
            ->where('status', '!=', 'cancelled')
            ->limit(3)
            ->get();

        return view('frontend.calendar.show', compact('exhibition', 'relatedExhibitions'));
    }

    public function list()
    {
        $exhibitions = Exhibition::where('status', '!=', 'cancelled')
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        return view('frontend.calendar.list', compact('exhibitions'));
    }

    public function apiEvents(Request $request)
    {
        $start = $request->query('start', Carbon::now()->subMonth()->format('Y-m-d'));
        $end = $request->query('end', Carbon::now()->addYear()->format('Y-m-d'));

        $exhibitions = Exhibition::where(function($query) use ($start, $end) {
                $query->whereBetween('start_date', [$start, $end])
                    ->orWhereBetween('end_date', [$start, $end])
                    ->orWhere(function($q) use ($start, $end) {
                        $q->where('start_date', '<=', $start)
                            ->where('end_date', '>=', $end);
                    });
            })
            ->where('status', '!=', 'cancelled')
            ->get();

        $events = [];
        foreach ($exhibitions as $exhibition) {
            $color = $this->getCategoryColor($exhibition->category);
            
            $events[] = [
                'id' => $exhibition->id,
                'title' => $exhibition->title,
                'start' => $exhibition->start_date->format('Y-m-d'),
                'end' => $exhibition->end_date->addDay()->format('Y-m-d'),
                'color' => $color,
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'artist' => $exhibition->artist_name,
                    'location' => $exhibition->location,
                    'description' => $exhibition->description,
                    'time' => $exhibition->start_time ? date('H:i', strtotime($exhibition->start_time)) . ' - ' . date('H:i', strtotime($exhibition->end_time)) : null,
                    'category' => $exhibition->category,
                    'status' => $exhibition->status,
                    'price' => $exhibition->ticket_price ? 'Rp ' . number_format($exhibition->ticket_price, 0, ',', '.') : 'Gratis',
                    'capacity' => $exhibition->capacity,
                    'registered' => $exhibition->registered_participants,
                    'url' => route('frontend.exhibitions.show', $exhibition->id)
                ]
            ];
        }

        return response()->json($events);
    }

    public function apiStatistics()
    {
        $statistics = [
            'total' => Exhibition::count(),
            'upcoming' => Exhibition::where('status', 'upcoming')->count(),
            'ongoing' => Exhibition::where('status', 'ongoing')->count(),
            'completed' => Exhibition::where('status', 'completed')->count(),
            'cancelled' => Exhibition::where('status', 'cancelled')->count()
        ];

        return response()->json($statistics);
    }

    public function apiFeatured()
    {
        $featuredExhibitions = Exhibition::where('is_featured', true)
            ->where('status', '!=', 'cancelled')
            ->limit(6)
            ->get(['id', 'title', 'start_date', 'location', 'category', 'artist_name']);

        return response()->json($featuredExhibitions);
    }

    public function register(Request $request, $id)
    {
        $exhibition = Exhibition::findOrFail($id);

        if ($exhibition->status !== 'upcoming' && $exhibition->status !== 'ongoing') {
            return response()->json([
                'success' => false,
                'message' => 'Pameran tidak menerima pendaftaran'
            ], 400);
        }

        if ($exhibition->capacity && $exhibition->registered_participants >= $exhibition->capacity) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota sudah penuh'
            ], 400);
        }

        $exhibition->increment('registered_participants');

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil',
            'registered_participants' => $exhibition->registered_participants
        ]);
    }

    private function getCategoryColor($category)
    {
        return match($category) {
            'lukisan' => '#3498db',
            'patung' => '#e74c3c',
            'fotografi' => '#2ecc71',
            'digital' => '#9b59b6',
            'instalasi' => '#f39c12',
            default => '#95a5a6'
        };
    }
}