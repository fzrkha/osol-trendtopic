<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    //
    public function index()
    {
        if (DB::table('timeslots')->count() == 0) {
            DB::table('timeslots')->insert([
                'timeslot' => 0
            ]);
        }

        $totalTweet = DB::table('tweets')->count();

        $timeslot = DB::table('timeslots')->value('timeslot');

        return view('index', compact(
            'totalTweet',
            'timeslot'
        ));
    }

    public function dataset()
    {
        $tweets = DB::table('tweets')
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('dataset', compact('tweets'));
    }
}
