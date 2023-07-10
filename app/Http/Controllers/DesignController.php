<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\MassMailer;
use App\Models\email;
use App\Models\template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Mail\Message;
use Illuminate\Mail\Mailer;


class DesignController extends Controller
{
    public function index(Request $request)
    {
        $templateDesign = new template;
        $templateDesign->design_name = $request->input('design_name');
        $templateDesign->creater = $request->input('creater');
        $templateDesign->subject = $request->input('subject');
        $templateDesign->design = $request->input('design');
        $templateDesign->save();



        Session::flash('created', 'Folder Created Successfully !!');
        return redirect()->back();
    }
    public function sendmail(Request $request)
    {


        $designs = $request->design_name;

        $design = template::select('design')->where('design_name', $designs)->value('design');
        $subject = template::select('subject')->where('design_name', $designs)->value('subject');

        $htmlContent = $design;
        $design_subject = $subject;
        $count = email::count();
        $emailAcc = 2;
        // $chunkSize = round($count / $emailAcc);
        // dd($chunkSize);

        $user = email::get()->chunk($emailAcc);

        // $chunk1 = $user[0];
        // $chunk2 = $user[1];
        // $chunk3 = $user[2];
        // $chunk4 = $user[3];
        // $chunk5 = $user[4];
        // $chunk6 = $user[5];
        // $chunk7 = $user[6];
        // $chunk8 = $user[7];
        // $chunk9 = $user[8];
        // $chunk10 = $user[9];
        // $chunk11 = $user[10];

        foreach ($user as $key => $c1) {
            $from = strval(Config::get('mail.mailers.'. strval($key + 1) . '.username'));
            foreach ($c1 as $value) {
                // echo $key + 1 . "\t" . $value->email . "<br>";
                $data = array('design' => $htmlContent);

                $data2 = $design_subject;
                // echo $value->email ."<br>";

                Mail::mailer(strval($key + 1))->send('emails.mass_mailer', $data, function ($message) use ($data2, $value, $from) {
                    $message->to($value->email)->subject($data2)->from($from, 'Mass-Mailer');
                });
                // Mail::send('emails.mass_mailer', $data, function ($message) use ($value, $data2, $from) {
                //     $message->to($value->email)->subject($data2)->from($from);
                // });
                sleep(0.1);
            }

            //
        }

            Session::flash('success', 'Emails Send Successfully!!');
            return redirect()->back();

    }
}
