<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\GuestQuestion;
use App\Models\Instructor;
use App\Models\Review;
use App\Models\Slider;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Twilio\Rest\Client;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('permission:view_home,student', ['only' => ['index']]);

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $data['courses'] = Course::active()->get();
        $data['categories'] = Category::active()->get();
        $data['instructors'] = Instructor::active()->get();
        $data['reviews'] = Review::active()->get();
        $data['guest_questions'] = GuestQuestion::active()->get();
        $data['slider'] = Slider::first();
        return view('frontend.home', $data);
    }

    public function contactUs()
    {
//        $account_sid = getenv("TWILIO_SID");
//        $auth_token = getenv("TWILIO_AUTH_TOKEN");
//        $twilio_number = getenv("TWILIO_NUMBER");
//        $client = new Client($account_sid, $auth_token);
//        $client->messages->create('+17738149061',
//            ['from' => $twilio_number, 'body' => 'asd'] );

        return view('frontend.contact_us');
    }


    public function sendSMSPrivateForTest(Request $request)
    {
        $sid   = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from  = config('services.twilio.from');


        $client = new Client($sid, $token);
        $client->messages->create($request->phone, [
            'from' => $from,
            'body' => "مرحبا، هذه رسالة اختبار من منصة علوم بلس"
        ]);
    }
}
