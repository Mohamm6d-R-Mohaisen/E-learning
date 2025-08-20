<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Mail\Message;
use App\Http\Requests\Checkout\PlaceOrderRequest;
use App\Models\Course;
use App\Models\CourseSubscription;
use App\Models\PaymentWay;
use App\Models\Setting;
use App\Models\StudentCourse;
use App\Models\Order;
use App\Models\PaymentInvoiceImage;
use App\Models\Subscription;
use App\Traits\SaveImageTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    use SaveImageTrait;

    public function index(Request $request)
    {
        $course = Course::where('slug', $request->course)->first();
        $data['course_id'] = $course->id;
        $data['payment_ways'] = PaymentWay::active()->get(); 
        // $data['subscription_id'] = $request->subscription_id;
        session(['subscription_id_for_course-' . $course->id => $request->subscription_id]);
        return view('frontend.checkout.checkout', $data);
    }

    public function paymentInvoice(Request $request)
    {
        $order = Order::where('student_id', auth()->user()->id)->where('course_id', $request->course_id)->first();
        if($order){
            return $this->response_api(false, 'أنت مشترك بالفعل بهذه الدورة');
        }

        $this->validate($request, [
            'course_id' => 'required|exists:courses,id|integer',
            // 'subscription_id' => 'required|exists:subscriptions,id|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);

        $settings = new Setting();
        $email = $settings->valueOf('email');

        if (request()->has('image')) {
            $payment_invoice_image = $this->uploadImage($request->image, 'payment_invoice_images');
        }

        try {
            DB::beginTransaction();

            $course = Course::findOrFail($request->course_id);
            $course_subscription = CourseSubscription::where('course_id', $request->course_id)->where('subscription_id', session()->get('subscription_id_for_course-' . $course->id))->first();
            $course_price = $course_subscription->price;

            $order = Order::firstOrCreate([
                'course_id' => $course->id,
                'student_id' => auth()->user()->id,
                'total' => $course_price,
                'remain' => $course_price,  
                'amount_paid' => 0, 
                'course_subscription_id' => $course_subscription->id,
            ]);

            $student_course = StudentCourse::firstOrCreate([
                'student_id' => auth()->user()->id,
                'course_id' => $request->course_id,
                'price' => $course_price,
            ]);
            
            PaymentInvoiceImage::firstOrCreate([
                'order_id' => $order->id,
                'student_course_id' => $student_course->id,
                'image' => $payment_invoice_image,
            ]);
             
            $name = auth()->user()->first_name." ".auth()->user()->last_name;
            $data = [
                'student_name' =>  $name,
                'course_name' => $course->name
            ];

            Mail::to($email)->send(new Message($data));
            
            session()->forget('subscription_id_for_course-' . $course->id);

            DB::commit();
            return $this->response_api(true,'success', route('checkout.done'));
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $e->getMessage());
             
        }
    }

    public function done(Request $request)
    {
        return view('frontend.checkout.done');
    }
}
