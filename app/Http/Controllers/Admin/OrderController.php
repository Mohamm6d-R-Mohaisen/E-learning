<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Mail\InvoiceReminderMail;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Jobs\InvoiceReminderJob;
use App\Models\Course;
use App\Models\CourseSubscription;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderInvoiceReport;
use App\Models\Student;
use App\Models\StudentCourse;
use App\Models\Subscription;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:add_orders', ['only' => ['create','store']]);
        $this->middleware('permission:edit_orders', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_orders', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['courses'] = Course::active()->get();
        $data['status_types'] = Order::STATUS_TYPES;
        return view('admin.orders.index', $data);
    }

    public function datatable(Request $request) 
    {
        $items = Order::query()->orderBy('id', 'DESC')->search($request);
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['students'] = Student::active()->get();
        $data['courses'] = Course::active()->get();
        $data['subscriptions'] = Subscription::active()->get();
        return view('admin.orders.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateOrderRequest $request)
    {      
        $order = Order::where('student_id', $request->student_id)->where('course_id', $request->course_id)->first();
        if($order){
            return $this->response_api(false, 'هذا الطالب مشترك بالفعل بهذه الدورة');
        }

        // check if the course has a subscription price
        $course_subscription = CourseSubscription::where('course_id', $request->course_id)->where('subscription_id', $request->subscription_id)->first();
        if(!$course_subscription){
            return $this->response_api(false, 'هذه الدورة ليس لها سعر اشتراك، أضف أسعار الاستراكات لهذه الدورة');
        }

        $total = $course_subscription->price;
        $remain = $total - $request->amount;

        if($request->amount == $total){
            $status = 'paided';
        }elseif($request->amount < $total){
            $status = 'partial_paided';
        }else{
            return $this->response_api(false, 'القيمة المدخلة أكبر من سعر الدورة');
        }

        try {
            DB::beginTransaction();
                StudentCourse::firstOrCreate([
                    'student_id' => $request->student_id,
                    'course_id' => $request->course_id,
                    'price' => $total, // course price when the student purchasing the course - subscription discount
                ]);

                $order = Order::create([
                    'student_id' => $request->student_id,
                    'course_id' => $request->course_id,
                    'status' => $status,
                    'total' => $total,
                    'remain' => $remain,  
                    'amount_paid' => $request->amount, 
                    'course_subscription_id' => $course_subscription->id,
                ]);
                
                Invoice::create([
                    'order_id' => $order->id,
                    'course_id' => $request->course_id,
                    'amount' => $request->amount // قيمة الدفعة
                ]);
            DB::commit();

            return $this->response_api( true, __('admin.form.added_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data['order'] = Order::findOrFail($id);
        return view('admin.orders.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data['order'] = Order::findOrFail($id);
        $data['students'] = Student::active()->get();
        $data['courses'] = Course::active()->get();
        $data['subscriptions'] = Subscription::active()->get();
        return view('admin.orders.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateOrderRequest $request, $id)
    {
        // $dataR = $request->only('course_id', 'student_id', 'amount');
        // $student_course = StudentCourse::where('course_id', $request->course_id)->where('student_id', $request->student_id)->first();
        // $dataR['remain'] = $student_course->price - $request->amount;

        
        // if($request->amount == $student_course->price){
        //     $dataR['status'] = 'paided';
        // }elseif($request->amount < $student_course->price){
        //     $dataR['status'] = 'partial_paided';
        // }else{
        //     return $this->response_api(false, 'القيمة المدخلة أكبر من سعر الدورة');
        // }

        // try {
        //     DB::beginTransaction();
        //         $student_course->update([
        //             'student_id' => $request->student_id,
        //             'course_id' => $request->course_id,
        //         ]);

        //         $order = Order::findOrFail($id);
        //         $order->update($dataR);
        //         // $invoice = Invoice::where()->first();
        //         // $invoice->update([
        //         //     'amount' => $request->amount
        //         // ]);
        //     DB::commit();

        //     return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        // } catch (\Exception $e) {
        //     DB::rollback();
        //     return $this->response_api(false, $this->exMessage($e));
        // }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Order::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }

    public function addInvoice($order_id, Request $request)
    {
        $order = Order::findOrFail($order_id);

        $remaining = $order->remain - $request->amount;

        if($request->amount == $order->remain){
            $status = 'paided';
        }elseif($request->amount < $order->remain){
            $status = 'partial_paided';
        }else{
            return $this->response_api(false, 'القيمة المدخلة أكبر من سعر الدورة');
        }
        if (request()->has('image')) {
            $image = $this->uploadImage($request->image, 'invoice_images');
        }else{
            $image = null;
        }

        $data['invoice'] = Invoice::create([
            'order_id' => $order_id,
            'course_id' => $order->course->id,
            'amount' => $request->amount,
            'image' => $image,
        ]);

        $order->update([
            'remain' => $remaining,
            'amount_paid' => $order->invoices()->sum('amount'),
            'status' => $status,
        ]);

        $data['order'] = $order;
        return $this->response_api( true, __('admin.form.added_successfully'), $data);
    }

    /**
     * Delete the specified invoice from database.
     *
     * @param  int  $invoice_id
     * @return \Illuminate\Http\Response
     */
    public function deleteInvoice($invoice_id)
    {
        $invoice = Invoice::findOrFail($invoice_id);
        $student_course = StudentCourse::where('student_id', $invoice->order->student_id)->where('course_id', $invoice->course_id)->first();

        $remaining = $invoice->order->remain + $invoice->amount;
        $amount_paid = $invoice->order->amount_paid - $invoice->amount;

        if($student_course->price == $remaining){
            $status = 'pending';
        }elseif($student_course->price > $remaining){
            $status = 'partial_paided';
        }else{
            return $this->response_api(false, 'هناك خلل ما، القيمة أكبر من سعر الدورة');
        }

        $invoice->delete();

        $invoice->order->update([
            'remain' => $remaining,
            'amount_paid' => $amount_paid,
            'status' => $status,
        ]);

        $data['order'] = $invoice->order;

        return $this->response_api(true, __('admin.form.deleted_successfully'), $data);
    }

    /**
     * Retrieve and display order details for a given order ID.
     *
     * This method fetches the order details corresponding to the specified
     * order ID, renders the order details view, and returns a successful
     * API response with the rendered data.
     *
     * @param  int  $id  The ID of the order to retrieve details for.
     * @return \Illuminate\Http\Response  The API response containing the order details.
     */
    public function invoiceDetails($id)
    {
        $data['order'] = Order::findorFail($id);
        $data['render'] = view('admin.orders.sub.order_details_ajax', $data)->render();
        return $this->response_api(true, "success", $data );
    }

    /**
     * Send a reminder email to the student to pay the invoice
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function addInvoiceReminder(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if($request->amount > $order->remain) {
            return $this->response_api(false, 'عذراً، القيمة أكبر من المتبقي');
        }

        OrderInvoiceReport::create([
            'student_id' => $order->student_id,
            'order_id' => $id,
            'amount_wanted_in_report' => $request->amount,
        ]);
    
        InvoiceReminderJob::dispatch($order, $request->amount)->delay(now()->addSeconds(5));
        return $this->response_api(true, "تم ارسال انشاء فاتورة بهذه القيمة وارسالها إلى ايميل الطالب", '' );
    }



    public function bulkInvoiceReminder(Request $request)
    {
        $order_ids = $request->input('ids'); 
        $amount_wanted_in_report = $request->input('value'); 

        foreach ($order_ids as $order_id) {
            $order = Order::findorFail($order_id);
            // $data['email'] = $data['order']->email;

            if($request->amount > $order->remain){
                return $this->response_api(false, 'عذراً، القيمة أكبر من المتبقي');
            }

            OrderInvoiceReport::create([
                'student_id' => $order->student_id,
                'order_id' => $order_id,
                'amount_wanted_in_report' => $amount_wanted_in_report,
            ]);

            InvoiceReminderJob::dispatch($order->id, $amount_wanted_in_report)->delay(now()->addSeconds(5));
        }

        return response()->json(['message' => 'Emails queued successfully']);
    }

    /**
     * Export order invoice as PDF file
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function exportPdfInvoice($id)
    {
        $data['order'] = Order::find($id);
        $pdf = \PDF::loadView('admin.orders.export.pdf.invoice_report', $data);
        return $pdf->download('invoice_report.pdf');
        
        
        
        // $options = new Options();
        // $options->set('defaultFont', 'almarai');
        
        // $options->setFontCache(storage_path('fonts'));
        // $options->set('isRemoteEnabled', true);
        // $options->set('pdfBackend', 'CPDF');
        // $options->setChroot([
        // 'resources/views/',
        // storage_path('fonts'),
        // ]);

        // $dompdf = new Dompdf($options);
        // $html = view('admin.orders.export.pdf.invoice_report', $data)->render();
        // $dompdf->loadHtml($html);
        // // $dompdf->loadHtmlFile('admin.orders.export.pdf.invoice_report');
        // $dompdf->render();
        // return $dompdf->stream();
    }

    public function bluckDestroy(Request $request) 
    {
        $ids = $request->ids;
        foreach ($ids as $row) {
            $item = Order::find($row);
            if(!$item) {
                return $this->response_api(false ,  __('admin.form.not_existed') , 404);
            }
            $item->delete();
        }
        return $this->response_api(true ,  __('admin.form.deleted_successfully') , 200);
    }
   
    public function viewTrash()
    {
        
        $data['courses'] = Course::active()->get();
        $data['status_types'] = Order::STATUS_TYPES;
        return view('admin.orders.trash', $data);
    }
    
   
    public function trashDatatable(Request $request) 
    {
        $items = Order::onlyTrashed()->orderBy('id', 'DESC')->search($request);
        return $this->filterDataTable($items, $request);
    }

    
    public function restore($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->restore();
        
        return $this->response_api(true, __('admin.form.restored_successfully'), 200);
    }
    
    
    public function forcedelete($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->forceDelete();
        
        return $this->response_api(true, __('admin.form.permanently_deleted_successfully'), 200);
    }
}
