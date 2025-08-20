<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Message\CreateMessageRequest;
use App\Http\Requests\Message\UpdateMessageRequest;
use App\Models\Course;
use App\Models\Message;
use App\Models\Student;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;

class MessageController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:view_messages|add_messages', ['only' => ['index','store']]);
        $this->middleware('permission:add_messages', ['only' => ['create','store']]);
        $this->middleware('permission:edit_messages', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_messages', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.messages.index');
    }

    public function datatable(Request $request) 
    {
        $items = Message::query()->orderBy('id', 'DESC'); 
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['courses'] = Course::active()->get();
        $data['students'] = Student::active()->get();
        return view('admin.messages.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateMessageRequest $request)
    {            
        $dataR = $request->only('image');

        try {                
            Message::create($dataR);
            return $this->response_api( true, __('admin.form.added_successfully'), 200);
        } catch (\Exception $e) {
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data['message'] = Message::findOrFail($id);
        $data['courses'] = Course::active()->get();
        return view('admin.messages.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMessageRequest $request, $id)
    {
        $dataR = $request->only('image');
        try {
                $message = Message::findOrFail($id);
                $message->update($dataR);
            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Message::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }


    public function bluckDestroy(Request $request) 
    {
        $ids = $request->id;
        foreach ($ids as $row) {
            $item = Message::find($row);
            if(!$item) {
                return $this->response_api(false ,  __('admin.form.not_existed') , 404);
            }
            $item->delete();
        }
        return $this->response_api(true ,  __('admin.form.deleted_successfully') , 200);
    }

    public function getStudentsByCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        $students = Student::whereHas('courses', function($query) use ($request) {
            $query->where('course_id', $request->course_id);
        })->select('first_name', 'last_name', 'phone_code', 'phone', 'id')->get();
        
        return response()->json($students);
    }

    public function sendBulk(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_ids' => 'required|string',
            'message' => 'required|string|max:500'
        ]);

        $studentIds = explode(',', $request->student_ids);
        $students = Student::whereIn('id', $studentIds)->get();

        $message = Message::create([
            'body' => $request->message,
            'course_id' => $request->course_id,
        ]);
        $message->students()->attach($studentIds);

        foreach ($students as $student) {
            try {
                $this->sendTwilioSMS($student->phone, $request->message);

            } catch (\Exception $e) {
                Log::error("Failed to send SMS to {$student->phone}: " . $e->getMessage());
            }
        }

        return response()->json(['success' => true]);
    }

    public function sendTwilioSMS($to, $message)
    {
        $sid   = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from  = config('services.twilio.from');

        $client = new Client($sid, $token);
        $client->messages->create($to, [
            'from' => $from,
            'body' => $message
        ]);
    }

    public function getRecipients(Request $request)
    {
        $request->validate(['message_id' => 'required|exists:messages,id']);
        
        $students = Message::find($request->message_id)
            ->students()
            ->select('first_name', 'last_name', 'phone')
            ->paginate(10);

        return response()->json([
            'students' => $students->items(),
            'next_page' => $students->nextPageUrl()
        ]);
    }
}
