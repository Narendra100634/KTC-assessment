<?php
namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use DB;
use Spatie\Permission\Models\Role;
use App\Models\ParticipantData;
use App\Models\EventDetail;
use App\Models\Activitymodule;
use App\Models\Activity;
use App\Models\Task;
use App\Models\PracticalAssessmentDetail;
use Illuminate\Support\Facades\Log;
use App\Services\PracticalAssessmentService;
use App\Services\ParticipantTaskService;
use Illuminate\Support\Facades\Mail;

class TrainerController extends Controller
{
    public function showLoginForm()
    {
        return view('showLoginForm');
    }

    /*
    /** this function is used to find participants from KOTS Application
    /** Param  event_id
    /** API URL :https://trms.karamportals.com/vr/find_participants.php
    */
    public function participants_list(Request $request)
    {
        if(Auth::check()){
            $request->validate([
                'event_id' => 'required|integer',
            ]);
            $requestId =  substr($request->event_id, 2);
            $event_id =  $requestId;             
            $url = 'https://trms.karamportals.com/vr/find_participants.php';   
            $param = [              
                'event_id' => $event_id,
            ];

            $response = Http::post($url, $param);  
            $arrayDatas = $response->json();        
            if ($arrayDatas == null || (isset($arrayDatas['status']) && $arrayDatas['status'] == 400)) {
                return redirect()->back()->withErrors(['event_id' => 'Event ID not found or no participants returned.',])->withInput();
            }         
            $check = ParticipantData::where('event_id',  $event_id)->first();          
            if(is_null($check) && $arrayDatas != null){

                $chkEventExist = EventDetail::where('event_id', $arrayDatas[0]['event_id'])->where('trainer_id',Auth::user()->id)->first();
                if(is_null($chkEventExist)){
                    $eventData = new EventDetail;
                    $eventData->event_id = $arrayDatas[0]['event_id'];
                    $eventData->title_master_id = $arrayDatas['module_id'];
                    $eventData->event_title = $arrayDatas['training_module'];
                    $eventData->trainer_id = Auth::user()->id;
                    $eventData->cordinator_email = $arrayDatas['cordinator_email'];
                    $eventData->save();
                }
                unset($arrayDatas['training_module']);
                unset($arrayDatas['module_id']);
                foreach($arrayDatas as $participandData){
                    $saveData = new ParticipantData;
                    $saveData->event_id = $participandData['event_id'];
                    $saveData->participant_id = $participandData['attendant_id'];
                    $saveData->participant_name = $participandData['trainee_name'];
                    $saveData->save();       
                }               
            }
            return redirect()->route('showParticipants', $event_id);
        }else{
            return redirect()->intended('login');
        }
    }

    /* working */ 
    public function showParticipant(Request $request, $id= null){
        if(Auth::check()){               
            $participants = ParticipantData::where('event_id', $id)->get();
            $eventDetail = EventDetail::where('event_id', $id)->where('trainer_id', Auth::user()->id)->first();
            return view('practical.participants_list', compact('participants','eventDetail'));
        }else{
            return redirect()->route('login');
        }
    }

    /* working */ 
    public function bookParticipant(Request $request, $id){
        if(Auth::check()){  
            $participantIds = $request->participant;
            if($participantIds != NULL){
                foreach ($participantIds as $participantId) {
                    $status = $request->participant_status[$participantId] ?? 'present';
                    ParticipantData::where('event_id', $id)->where('participant_id', $participantId)->update(['trainer_id' => Auth::user()->id,'participant_status' => $status,]);
                } 
                // $dataremoved = ParticipantData::where('event_id', $id)->update(['trainer_id' =>null]);
                // $data = ParticipantData::where('event_id', $id)->whereIn('participant_id', $participantIds)->update(['trainer_id' => Auth::user()->id, 'participant_status' =>'present']);
                $this->generateAssessmentDetails($id);  
                return redirect()->route('participants_task', $id);
            }else{
                return redirect()->back()->with('error', 'Sorry, all participants are already booked for this session.'); 
            }
        }else{
            return redirect()->route('login');
        }
    }

    /* working internal function*/ 
    private function generateAssessmentDetails($eventId)
    {
        $checkIfExists = PracticalAssessmentDetail::where('event_id', $eventId)->first();
        if (is_null($checkIfExists)) {
            // $eventDetail = EventDetail::where('event_id', $eventId)->where('trainer_id', Auth::user()->id)->first();
            $eventDetail = EventDetail::where('event_id', $eventId)->first();
            if (!$eventDetail) {
                return; // or handle the missing eventDetail case
            }
            $activityIds = Activitymodule::where('subcategory_id', $eventDetail->title_master_id)->orderBy('task_sequence', 'ASC')->pluck('activity_id')->toArray();
            $participants = ParticipantData::where('event_id', $eventId)->get();
            $activities = Activity::whereIn('id', $activityIds)->get();
            foreach ($participants as $participant) {
                foreach ($activities as $activity) {
                    PracticalAssessmentDetail::create([
                        'event_id' => $eventId,
                        'participant_id' => $participant->id,
                        'activity_id' => $activity->id,
                        'task_id' => $activity->task_id,
                        'trainer_id' => ($participant->trainer_id != null ) ? $participant->trainer_id : null,
                    ]);
                }
            }
        }
    }

    /* working */ 
    public function addParticipant(Request $request, $id){
        if(Auth::check()){      
            $data = ParticipantData::where('participant_id', $id)->update(['trainer_id' => Auth::user()->id, 'participant_status'=> 'present']);
            $eventid = ParticipantData::where('participant_id', $id)->first();
            return response()->json(['message' => 'Added']);    
        }else{
            return redirect()->route('login');
        }   
    }

    /* working */ 
    public function removeParticipant(Request $request, $id){
        if(Auth::check()){  
            $data = ParticipantData::where('participant_id', $id)->update(['trainer_id' => null, 'participant_status' =>  null, ]);
            $eventid = ParticipantData::where('participant_id', $id)->first();
            return response()->json(['message' => 'Deleted']);
        }else{
            return redirect()->route('login');
        } 
    }

    /* working */ 

    public function participants_task(Request $request,ParticipantTaskService $service,$id,$tid = null, $direction = null)
    {       
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $data = $service->getParticipantTaskData($id, $tid, $direction);

        if (isset($data['error'])) {
            return redirect()->back()->with('error', $data['error']);
        }
        if ($data['allHaveImages']) {
            return redirect()->route('thankouy', ['id' => $id]);
        }      
        return view('practical.participants_task', ['participantdatas' => $data['participantdatas'], 'participantRemanings' => $data['participantRemanings'], 'eventDetail' => $data['eventDetail'], 'activityTasks' => $data['activityTasks'],'checkActivitystart' => $data['checkActivitystart'], 'taskIds' => $data['taskIds']]);
    }


    /* working */  
    public function storeActivities(Request $request, $id, PracticalAssessmentService $service)
    {
        $service->storeActivities($request, $id);

        /*********This Logic for send notification To TC once done practical Activity Start***********/
            $allParticipants = DB::table('participant_datas')->where('event_id', $id)->pluck('id')->sort()->values();        
            $completedParticipants = DB::select("SELECT DISTINCT pd.id AS participant_id FROM participant_datas pd
            JOIN practical_assessment_details pad ON pad.participant_id = pd.id 
            WHERE pd.event_id = $id 
            AND pd.participant_status = 'present' 
            AND NOT EXISTS ( SELECT 1 FROM practical_assessment_details p2 WHERE p2.participant_id = pd.id AND p2.re_status1 IS NULL) 
            UNION ALL SELECT pd.id AS participant_id FROM participant_datas pd  
            WHERE pd.event_id = $id AND pd.participant_status IN ('absent', 'partially attended')");

            $completedParticipants = collect($completedParticipants)->pluck('participant_id')->sort()->values();

            $status = $allParticipants->diff($completedParticipants)->isEmpty() && $completedParticipants->diff($allParticipants)->isEmpty() ? 'done': 'pending';
            if($status === "done"){
                $eventData = EventDetail::select('event_details.*','tc.email as tcEmail','tc.name as tcName','trainer_user.name as trainerName')
                ->leftJoin('users as tc', 'event_details.cordinator_email', '=', 'tc.email')
                ->leftJoin('users as trainer_user', 'event_details.trainer_id', '=', 'trainer_user.id')
                ->where('event_id', $id)->first();
                $updateEvent = EventDetail::where('event_id', $id)->update(['status_assign_modration'=> 1]);
                    
                Mail::send(
                    'practical.emailTemplats.tcnotification',[
                        'userName'  => $eventData->tcName,
                        'userEmail' => $eventData->tcEmail,
                        'event_id'  => $eventData->event_id,
                        'trainer_name' => $eventData->trainerName,
                    ],
                    function ($message) use ($eventData) {
                        $message->from('karamalert@karamportals.com');
                        // $message->to($eventData->tcEmail) 
                        $message->to('himanshu.singhal@karam.in') 
                        ->cc('narendra.singh@karam.in')
                        // ->bcc('himanshu.singhal@karam.in')
                        ->subject('Training Execution Completed - KOTS No '.'18'.$eventData->event_id);
                    }
                );
            }


        /*********This Logic for send notification To TC once done practical Activity End***********/

        return response()->json(['message' => 'Activities and files saved successfully.']);
    }

    /* working */ 
    public function participants_photo(Request $request)
    {
        $ParticipantData = ParticipantData::where('id', $request->participant_id)->first();
        if (!$ParticipantData) {
            return response()->json(['message' => 'Participant not found.'], 404);
        }
        $ParticipantData->image = $request->image;
        $ParticipantData->save();
        return response()->json(['message' => 'Photo saved successfully.', 'status' => 200]); 
    }   

    /* working */   
    public function thankouy()
    {   
        return view('practical.thankyou');
    }

    public function showResult(Request $request, $id){
        $participants = ParticipantData::where('trainer_id', Auth::user()->id)->where('event_id', '=', $id)->get();

        $assessments = PracticalAssessmentDetail::with(['participant', 'activity', 'task'])
            ->get()
            ->groupBy([
                fn($item) => $item->task->name,
                fn($item) => $item->activity->name,
            ]);

        return view('practical.sow_participant_result', compact('participants', 'assessments'))->render();
    }
    
    /**********************************************/ 
    public function kots_list()
    {   
        return view('practical.kots_list');
    }

    public function loginpost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $response = Http::post('https://trms.karamportals.com/vr/check_login_trainer.php', [
            'email' => $request->email,
            'password' => $request->password,
        ]);        
        $data = $response->json();          
        if($data['status'] == 200) {
            $data = $response->json();
            $user = User::updateOrCreate(
                ['email' => $request->email],
                [
                    'name' => $data['fullname'] ?? $data['fullname'],
                    //'password' => Hash::make($request->password) ,
                ],                
            );
            Auth::login($user);
            $findRoles = DB::table('model_has_roles')->where('model_id', Auth::User()->toArray()['id'])->first(); 
            if($findRoles == null){
                DB::insert('insert into model_has_roles (role_id , model_type, model_id ) values (?, ?,?)', [3, 'App\Models\User',Auth::User()->toArray()['id']]);
            }
            return redirect('home');
        }
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function participants_find(Request $request){
        $request->validate([
            'event_id' => 'required',
        ]);

        $requestId =  substr($request->event_id, 2);
        
        $trainerEmail = Auth::user()->email;
        $client = new Client();
        $url = 'https://trms.karamportals.com/vr/find_participants.php';
        $response= Http::post($url, ['event_id' =>$requestId]);
        $datas = json_decode($response);    
        return view('practical.participants_list', compact('datas'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
   
    public function assignedTask(Request $request, $id, $pid)
    {      

        $event_id = $id;
        $participant_id = $pid;
        $participantData = ParticipantData::find($pid);
        $eventDetail = EventDetail::where('event_id','=', $event_id)->first();

        $taskIds = PracticalAssessmentDetail::where('event_id', $event_id)->where('participant_id', $participant_id)->distinct()->pluck('task_id');
        $tasks = Task::whereIn('id', $taskIds)->get();
        $details = PracticalAssessmentDetail::where('event_id', $event_id)->where('participant_id', $participant_id)->whereIn('task_id', $taskIds)->get()->keyBy('task_id');
        $tasks->each(function ($task) use ($details) {

            $detail = $details->get($task->id);
            if (!$detail || is_null($detail->re_status1)) {
                $task->status = 'Not Started';
            } elseif ($detail->re_status1 == 1) {
                $task->status = 'done';
            } elseif ($detail->re_status1 == 0 && (!is_null($detail->avidance1) && !is_null($detail->avidance2)  && !is_null($detail->avidance3) )) {
                $task->status = 'fail';
            } else {
                $task->status = 'pending';
            }
        });
        return view('practical.assigned_task_list', compact('tasks', 'event_id','eventDetail', 'participantData'));
    }

    public function participantExit(Request $request, $id, $pid){

        $dataExit = ParticipantData::where('event_id', $id)->where('participant_id', $pid)->first();
        $dataExit->participant_status = "partially attended";
        $dataExit->participant_reason =  $request->reason;
        $dataExit->update();

        $allParticipants = DB::table('participant_datas')->where('event_id', $id)->pluck('id')->sort()->values();        
            $completedParticipants = DB::select("SELECT DISTINCT pd.id AS participant_id FROM participant_datas pd
            JOIN practical_assessment_details pad ON pad.participant_id = pd.id 
            WHERE pd.event_id = $id 
            AND pd.participant_status = 'present' 
            AND NOT EXISTS ( SELECT 1 FROM practical_assessment_details p2 WHERE p2.participant_id = pd.id AND p2.re_status1 IS NULL) 
            UNION ALL SELECT pd.id AS participant_id FROM participant_datas pd  
            WHERE pd.event_id = $id AND pd.participant_status IN ('absent', 'partially attended')");

            $completedParticipants = collect($completedParticipants)->pluck('participant_id')->sort()->values();

            $status = $allParticipants->diff($completedParticipants)->isEmpty() && $completedParticipants->diff($allParticipants)->isEmpty() ? 'done': 'pending';
        
            if($status === "done"){
                $eventData = EventDetail::select('event_details.*','tc.email as tcEmail','tc.name as tcName','trainer_user.name as trainerName')
                ->leftJoin('users as tc', 'event_details.cordinator_email', '=', 'tc.email')
                ->leftJoin('users as trainer_user', 'event_details.trainer_id', '=', 'trainer_user.id')
                ->where('event_id', $id)->first();
                $updateEvent = EventDetail::where('event_id', $id)->update(['status_assign_modration'=> 1]);

                Mail::send(
                    'practical.emailTemplats.tcnotification',[
                        'userName'  => $eventData->tcName,
                        'userEmail' => $eventData->tcEmail,
                        'event_id'  => $eventData->event_id,
                        'trainer_name' => $eventData->trainerName,
                    ],
                    function ($message) use ($eventData) {
                        $message->from('karamalert@karamportals.com');
                        // $message->to($eventData->tcEmail) 
                        $message->to('himanshu.singhal@karam.in') 
                        ->cc('narendra.singh@karam.in')
                        // ->bcc('himanshu.singhal@karam.in')
                        ->subject('Training Execution Completed - KOTS No '.'18'.$eventData->event_id);
                    }
                );
            }
            
        return response()->json(['success' => true,'message' => 'Participant exited successfully']);
       
    }
}