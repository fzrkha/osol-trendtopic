<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PreprocessingService;
use App\Services\NgramsService;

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

    public function dataset(Request $request)
    {
        $query = DB::table('tweets');

        // Filter timeslot
        if ($request->filled('timeslot')) {
            $query->where('timeslot', $request->timeslot);
        }

        // Sorting timeslot
        $sort = $request->get('sort', 'desc');

        if (!in_array($sort, ['asc', 'desc'])) {
            $sort = 'desc';
        }

        $query->orderBy('timeslot', $sort)
            ->orderBy('tanggal', 'desc');

        $tweets = $query->paginate(10)->withQueryString();

        // Daftar timeslot untuk filter
        $timeslots = DB::table('tweets')
            ->select('timeslot')
            ->distinct()
            ->orderBy('timeslot', 'asc')
            ->pluck('timeslot');

        return view('dataset', compact('tweets', 'timeslots'));
    }

    public function preprocessing(Request $request)
    {
        $query = DB::table('tweets');

        if ($request->status == 'sudah') {
            $query->whereNotNull('text_preprocessing');
        } elseif ($request->status == 'belum') {
            $query->whereNull('text_preprocessing');
        }

        $tweets = $query
            ->orderBy('tanggal', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('preprocessing', compact('tweets'));
    }

    public function runPreprocessing(PreprocessingService $service)
    {
        $tweets = DB::table('tweets')
            ->whereNull('text_preprocessing')
            ->get();

        if ($tweets->isEmpty()) {
            return redirect('/dataset')
                ->with('success', 'Belum ada tweet yang bisa diproses.');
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

    public function runNgrams(NgramsService $service)
    {
        $tweets = DB::table('tweets')
            ->whereNotNull('text_preprocessing')
            ->where('text_preprocessing', '!=', '')
            ->get();

        if ($tweets->isEmpty()) {
            return redirect('/preprocessing')
                ->with('success', 'Belum ada teks bersih yang bisa diekstrak.');
        }

        DB::transaction(function () use ($tweets, $service) {

            foreach ($tweets as $tweet) {

                $result = $service->extract(
                    $tweet->text_preprocessing
                );

                DB::table('tweets')
                    ->where('text', $tweet->text)
                    ->where('tanggal', $tweet->tanggal)
                    ->where('timeslot', $tweet->timeslot)
                    ->where('text_preprocessing', $tweet->text_preprocessing)
                    ->update([
                        'bigram' => json_encode(
                            $result['bigram'],
                            JSON_UNESCAPED_UNICODE
                        ),
                        'trigram' => json_encode(
                            $result['trigram'],
                            JSON_UNESCAPED_UNICODE
                        )
                    ]);
            }
        });

        return redirect('/ngrams')
            ->with('success', 'Ekstraksi Bigram dan Trigram berhasil.');
    }

    public function ngrams()
    {
        $tweets = DB::table('tweets')
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('ngrams', compact('tweets'));
    }
}
