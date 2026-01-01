<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;

class ExhibitionFrontendController extends Controller
{
    public function calendar()
    {
        $exhibitions = Exhibition::all();

        $events = [];
        foreach ($exhibitions as $exhibition) {
            $events[] = [
                'title' => $exhibition->title,
                'start' => $exhibition->start_date,
                'end'   => $exhibition->end_date,
            ];
        }

        return view('frontend.calendar', compact('events'));
    }
}
