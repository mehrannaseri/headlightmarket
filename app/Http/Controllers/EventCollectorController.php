<?php

namespace App\Http\Controllers;

use App\Models\EventCollector;
use Illuminate\Http\Request;

class EventCollectorController extends Controller
{
    public function store(Request $request)
    {
        $date = date('Y-m-d');

        $todayEvent = EventCollector::where('date', $date)
             ->where('event', $request->event)
             ->first();

        if(! $todayEvent){
            EventCollector::create([
                 'date' => $date,
                 'event' => $request->event,
                 'count' => 1
            ]);
        }
        else{
            $todayEvent->increment('count', 1);
        }
    }
}
