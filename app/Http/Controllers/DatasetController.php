<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatasetController extends Controller
{
    //
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:20480'
        ]);

        $file = fopen($request->file('file')->getRealPath(), 'r');

        $header = fgetcsv($file);

        $createdAtIndex = array_search('created_at', $header);
        $fullTextIndex = array_search('full_text', $header);

        if ($createdAtIndex === false || $fullTextIndex === false) {
            fclose($file);

            return back()->with('error', 'Kolom created_at atau full_text tidak ditemukan.');
        }

        // Ambil timeslot saat ini
        if (DB::table('timeslots')->count() == 0) {
            DB::table('timeslots')->insert(['timeslot' => 0]);
        }

        $currentTimeslot = DB::table('timeslots')->value('timeslot') + 1;

        $data = [];

        while (($row = fgetcsv($file)) !== false) {
            if (!isset($row[$createdAtIndex], $row[$fullTextIndex])) {
                continue;
            }

            if (trim($row[$fullTextIndex]) === '') {
                continue;
            }

            $data[] = [
                'text' => $row[$fullTextIndex],
                'tanggal' => Carbon::parse($row[$createdAtIndex])->utc()->format('Y-m-d H:i:s'),
                'timeslot' => $currentTimeslot
            ];
        }

        fclose($file);

        if (count($data) > 0) {
            DB::transaction(function () use ($data, $currentTimeslot) {
                DB::table('tweets')->insert($data);

                DB::table('timeslots')->update([
                    'timeslot' => $currentTimeslot
                ]);
            });
        }

        return back()->with('success', count($data) . ' tweet berhasil diimpor.');
    }

    public function delete()
    {
        DB::table('bigrams')->delete();

        DB::transaction(function () {
            DB::table('tweets')->delete();

            if (DB::table('timeslots')->count() > 0) {
                DB::table('timeslots')->update([
                    'timeslot' => 0
                ]);
            } else {
                DB::table('timeslots')->insert([
                    'timeslot' => 0
                ]);
            }
        });

        return back()->with('success', 'Seluruh data tweet berhasil dihapus.');
    }
}
