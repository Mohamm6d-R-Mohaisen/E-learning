<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Student;
use App\Models\StudentCourse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Distributions\F;
use App\Exports\OrderStudentsExport;
use Maatwebsite\Excel\Facades\Excel;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_home', ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['courses'] = Course::active()->get();
        $data['students'] = Student::orderBy('id', 'DESC')->active()->get();
        $data['paided_amount'] = Invoice::sum('amount');
        $data['remain_amount'] = Order::whereNot('status', 'pending')->sum('remain');
        $data['orders'] = Order::orderBy('id', 'DESC')->whereMonth('created_at', Carbon::now()->month)->get()->take(5);
        $data['averageRegistrations'] = Student::selectRaw('DATE(created_at) as date, COUNT(*) as count')->groupBy('date')->get()->avg('count');
        if (Carbon::now()->month < 6) {
            // من بداية السنة حتى نهاية شهر 6 (1 يناير - 30 يونيو)
            $data['orders_count'] = Order::withTrashed()->whereBetween('created_at', [
                Carbon::now()->startOfYear(),
                Carbon::now()->startOfYear()->addMonths(5)->endOfMonth()
            ])->count();
        } else {
            // من شهر 6 وحتى نهاية السنة (1 يونيو - 31 ديسمبر)
            $data['orders_count'] = Order::withTrashed()->whereBetween('created_at', [
                Carbon::now()->startOfYear()->addMonths(5)->startOfMonth(),
                Carbon::now()->endOfYear()
            ])->count();
        }
        return view('admin.home.index', $data);
    }
    
    public function getStudentRegistrationData()
    {
        $registrations = Student::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                                ->groupBy('month')
                                ->orderBy('month', 'ASC')
                                ->get();
        return response()->json($registrations);
    }

    public function getPayments()
    {
        $payments = Invoice::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount) as total')
                            ->groupBy('month')
                            ->orderBy('month', 'ASC')
                            ->get();
        return response()->json($payments);
    }




    public function orders_students(){
        return view('admin.home.order_students');
    }




    public function courses_students($id)
    {
        $data['course_id'] = $id;
        return view('admin.home.course_students', $data);
    }




    public function orders_students_datatable(Request $request) 
    {
        $items = Student::with([
            'orders',
            'orders.course',
            'orders.invoices'
        ]) 
        ->whereHas('orders')
        ->orderBy('id', 'DESC')
        ->search($request)
        ->timeFilter($request->time_filter);
       
        
        return $this->filterDataTable($items, $request);
    }

    public function exportOrderStudents(Request $request)
    {
        $fileName = 'orders_students_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new OrderStudentsExport($request), $fileName);
    }



    
    public function course_students_datatable(Request $request) 
    {
        $items = Order::with([
            'student',
            'course',
            'invoices'
        ])
        ->where('course_id', $request->course_id)
        ->orderBy('id', 'DESC')
        ->search($request);
       
        return $this->filterDataTable($items, $request);
    }
    
}
