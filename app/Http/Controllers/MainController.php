<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PreprocessingService;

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

    public function preprocessing()
    {
        $tweets = DB::table('tweets')
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('preprocessing', compact('tweets'));
    }

    public function runPreprocessing(PreprocessingService $service)
    {
        $tweets = DB::table('tweets')
            ->whereNull('text_preprocessing')
            ->get();

        if ($tweets->isEmpty()) {
            return redirect('/preprocessing')
                ->with('success', 'Semua tweet sudah diproses.');
        }

        foreach ($tweets as $tweet) {
            $hasil = $service->process($tweet->text);

            DB::table('tweets')
                ->where('text', $tweet->text)
                ->where('tanggal', $tweet->tanggal)
                ->where('timeslot', $tweet->timeslot)
                ->whereNull('text_preprocessing')
                ->update([
                    'text_preprocessing' => $hasil
                ]);
        }

        return redirect('/preprocessing')
            ->with('success', 'Preprocessing berhasil dilakukan.');
    }
}
