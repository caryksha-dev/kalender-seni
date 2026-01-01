<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exhibition;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarApiController extends Controller
{
    public function getEvents(Request $request)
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
        ->orderBy('start_date', 'asc')
        ->get();
        
        $events = [];
        foreach ($exhibitions as $exhibition) {
            $events[] = [
                'id' => $exhibition->id,
                'title' => $exhibition->title,
                'start_date' => $exhibition->start_date->format('Y-m-d'),
                'end_date' => $exhibition->end_date->format('Y-m-d'),
                'start_time' => $exhibition->start_time ? Carbon::parse($exhibition->start_time)->format('H:i') : '09:00',
                'end_time' => $exhibition->end_time ? Carbon::parse($exhibition->end_time)->format('H:i') : '18:00',
                'location' => $exhibition->location,
                'artist_name' => $exhibition->artist_name,
                'description' => $exhibition->description,
                'category' => $exhibition->category,
                'status' => $exhibition->status,
                'ticket_price' => $exhibition->ticket_price,
                'capacity' => $exhibition->capacity,
                'registered_participants' => $exhibition->registered_participants,
                'featured_image' => $exhibition->featured_image ? asset('storage/' . $exhibition->featured_image) : null,
                'color' => $this->getCategoryColor($exhibition->category)
            ];
        }
        
        return response()->json([
            'success' => true,
            'events' => $events,
            'statistics' => [
                'total' => Exhibition::count(),
                'upcoming' => Exhibition::where('status', 'upcoming')->count(),
                'ongoing' => Exhibition::where('status', 'ongoing')->count(),
                'completed' => Exhibition::where('status', 'completed')->count()
            ]
        ]);
    }
    
    public function register(Request $request, $id)
    {
        $exhibition = Exhibition::find($id);
        
        if (!$exhibition) {
            return response()->json([
                'success' => false,
                'message' => 'Pameran tidak ditemukan'
            ], 404);
        }
        
        if ($exhibition->status !== 'upcoming' && $exhibition->status !== 'ongoing') {
            return response()->json([
                'success' => false,
                'message' => 'Pameran sudah tidak menerima pendaftaran'
            ], 400);
        }
        
        if ($exhibition->capacity && $exhibition->registered_participants >= $exhibition->capacity) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota pameran sudah penuh'
            ], 400);
        }
        
        // Increment registered participants
        $exhibition->increment('registered_participants');
        
        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil',
            'data' => [
                'registered_participants' => $exhibition->registered_participants
            ]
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