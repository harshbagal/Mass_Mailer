<?php

use Illuminate\Support\Facades\Config;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ImportController;
// use App\Mail\MassMailer;
use App\Models\template;
use App\Models\email;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

// use Illuminate\Support\Facades\Mail;
// use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Facades\Config;


// use app\Models\User;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    $row = template::count();
    $email = email::count();
    return view('dashboard')->with(compact('row', 'email'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/create-template', [DesignController::class, 'index']);
    Route::get('/add-email', function () {
        $users = email::all();
        return view('add-emails')->with(compact('users'));
    });
    Route::get('/add-design', function () {
        return view('add-template');
    });
});

Route::post('/send-emails', [DesignController::class, 'sendmail']);
// Route::post('send-emails', function (Request $request) {
//     $designs = $request->design_name;

//     $design = template::select('design')->where('design_name', $designs)->value('design');
//     $subject = template::select('subject')->where('design_name', $designs)->value('subject');

//     $htmlContent = $design;
//     $design_subject = $subject;
//     $count = email::count();
//     $emailAcc = 7;
//     $chunkSize = round($count / $emailAcc);
//     // dd($chunkSize);

//     $user = email::get()->chunk($chunkSize);

//     // $chunk1 = $user[0];
//     // $chunk2 = $user[1];
//     // $chunk3 = $user[2];
//     // $chunk4 = $user[3];
//     // $chunk5 = $user[4];
//     // $chunk6 = $user[5];
//     // $chunk7 = $user[6];
//     // $chunk8 = $user[7];
//     // $chunk9 = $user[8];
//     // $chunk10 = $user[9];
//     // $chunk11 = $user[10];

//     foreach ($user as $c1) {
//         foreach ($c1 as $key => $value) {
//             // echo $key+1;
//             $data = array('design' => $htmlContent);
//             $from = Config::get('mail.mailers.' . strval($key + 1) . '.username');
//             $data2 = $design_subject;

//             Mail::send('emails.mass_mailer', $data, function ($message) use ($data2, $value) {
//                 $message->to($value->email)->subject($data2);
//             });
//         }

//         sleep(5);
//     }

//     // Session::flash('success', 'Emails Send Successfully!!');
//     // return redirect()->back();
// });
Route::post('/import', [ImportController::class, 'import'])->name('import');


Route::get('/send-email', function () {

    $design = new template;
    return view('send-email')->with(compact('design'));
})->name('send-email');

Route::post('/delete', function () {
    email::truncate();
    Session::flash('deleted', 'Emails deleted successfully.');
    return redirect()->back();
})->name('delete');

require __DIR__ . '/auth.php';
