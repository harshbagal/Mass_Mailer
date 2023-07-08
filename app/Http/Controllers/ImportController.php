<?php

namespace App\Http\Controllers;

use App\Imports\ImportClass;
use App\Models\email;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use League\Csv\Reader;
use Maatwebsite\Excel\Facades\Excel;
// use League\Csv\Reader;

class ImportController extends Controller
{
    public function import(Request $request)
    {
        if ($request->file('csv_file')) {
            $path = $request->file('csv_file')->getPathname();

            $csv = Reader::createFromPath($path, 'r');
            $csv->setHeaderOffset(0);

            $records = $csv->getRecords();

            foreach ($records as $record) {
                
                email::create([
                    'email' => $record['email'],
                ]);
            }
            Session::flash('success','CSV file imported successfully.');
            return redirect()->back();
        }

        return 'No CSV file found.';
    }
}
