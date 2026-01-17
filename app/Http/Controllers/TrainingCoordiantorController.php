<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\UserAnswer;
use App\Models\Health;
use App\Models\Contract;
use App\Models\Instruction;
use App\Models\Label;
use App\Models\Question;
use App\Models\ParticipantData;
use App\Models\PracticalAssessmentDetail;
use App\Models\Activity;
use App\Models\TraineeFeedback;
use App\Models\ParticipantDetail;
use App\Models\PostAssesments;
use App\Models\EventDetail;
use App\Models\ModerationReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class TrainingCoordiantorController extends Controller{

    public function index(){
        if (! Auth::check()) {
            return redirect('login');
        }
        $role = Auth::user()->getRoleNames()[0] ?? null;
        $query = EventDetail::select('event_details.event_id','event_details.title_master_id','event_details.event_title','event_details.status_assign_modration','event_details.cordinator_email','trainer.name as trainer_name','trainer.email as trainer_email','moderator.name as moderator_name')
        ->leftJoin('users as trainer', 'event_details.trainer_id', '=', 'trainer.id')
        ->leftJoin('users as moderator', 'event_details.assign_moderator', '=', 'moderator.email');

        if ($role === "Training Coordiantor" || $role === "Front Desk") {
            $datas = $query->get()->unique('event_id')->values();
        } elseif ($role === "trainer") {
                $datas = $query
                ->where(function ($q) {
                    $q->where('assign_moderator', Auth::user()->email)
                    ->orWhere('trainer_id', Auth::user()->id);
                })
                ->get()->unique('event_id')->values();
        } else {

            $datas = collect();
        }
        $url = 'https://trms.karamportals.com/vr/trainer_lists.php';
        $response = Http::get($url);
        $listsArray = $response->successful() ? $response->json() : [];
        $lists = collect($listsArray['data'] ?? [])
            ->mapWithKeys(function ($item) {
                return [
                    $item['module_id'] => collect($item['trainers'])
            ];
        });
        return view('coordinator.index', compact('datas', 'lists'));
    }

    public function assignModerator(Request $request){
        $request->validate([
            'participant_id' => 'required',
            'assign_moderator' => 'required|string',
        ]);

        $answer = EventDetail::where('event_id', $request->participant_id)->first();
        if (!$answer) {
            return back()->with('error', 'User answer not found.');
        }
        $answer->assign_moderator = $request->assign_moderator;
        $answer->save();

        /**** send email to modrator on assign ******/
        $userData =  User::where('email', $request->assign_moderator)->first();
        $event_id = $answer->event_id;
        Mail::send('practical.emailTemplats.assign_modrator', [
            'userName' => $userData->name,
            'userEmail' => $userData->email,
            'event_id' => $answer->event_id,
            'assignuser' => Auth::user()->name,
        ],
            function ($message) use ($userData, $event_id){
                $emailFrom = 'karamalert@karamportals.com';
                $emlTo  =  $userData->email;
                $event_id = $event_id;
                $message->from($emailFrom);
                $message->to($emlTo)
                ->cc('narendra.singh@karam.in')  // CC
                ->bcc('himanshu.singhal@karam.in') // BCC
                ->subject('Moderation Assigned -KOTS No'.$event_id);
            }
        );

        return back()->with('success', 'Trainer assigned successfully!');
    }

    public function showParticipants($kots_id){
        if (! Auth::check()) {
            return redirect('login');
        }

        $participants = DB::table(function ($query) use ($kots_id) {
            // First table: participant_datas
            $query->selectRaw(
                    "event_id,
                    participant_id,
                    participant_name,
                    trainer_id,
                    participant_status,
                    NULL AS health_flag"
                )
                ->from('participant_datas')
                ->where('participant_datas.event_id', $kots_id)
                ->whereNotNull('participant_status')

                // Union second table: user_answers
                ->unionAll(
                    DB::table('user_answers')
                        ->selectRaw(
                            "kots_id AS event_id,
                            participant_id,
                            participant_name,
                            NULL AS trainer_id,
                            NULL AS participant_status,
                            GREATEST(
                                health_declaration_answer1,
                                health_declaration_answer2,
                                health_declaration_answer3,
                                health_declaration_answer4,
                                health_declaration_answer5,
                                health_declaration_answer6,
                                health_declaration_answer7,
                                health_declaration_answer8,
                                health_declaration_answer9,
                                health_declaration_answer10,
                                health_declaration_answer11,
                                health_declaration_answer12
                            ) AS health_flag"
                        )
                        ->where('user_answers.kots_id', $kots_id)
                );

        }, 'participants')

        ->leftJoin('users', 'participants.trainer_id', '=', 'users.id')

        ->selectRaw(
            "MAX(participants.event_id) AS event_id,
            participants.participant_id,
            MAX(participants.participant_name) AS participant_name,
            MAX(participants.trainer_id) AS trainer_id,
            MAX(users.name) AS trainer_name,
            MAX(participants.participant_status) AS participant_status,
            MAX(participants.health_flag) AS health_flag"
        )

        ->groupBy('participants.participant_id')
        ->get();

        return view('coordinator.participants', compact('participants', 'kots_id'));
    }


    public function showParticipantDetails($participant_id){
        if (!Auth::check()) {
            return redirect('login');
        }

        $userAnswer = DB::table('user_answers AS u')
        ->leftJoin('participant_datas AS p', 'p.participant_id', '=', 'u.participant_id')
        ->where('u.participant_id', $participant_id)
        ->selectRaw("
            COALESCE(u.kots_id, p.event_id) AS event_id,
            u.training_module,
            COALESCE(u.participant_name, p.participant_name) AS participant_name,
            u.health_declaration_id,
            u.language_id,
            u.contract_id,
            u.instruction_id,
            u.image,
            u.health_declaration_answer1,
            u.health_declaration_answer2,
            u.health_declaration_answer3,
            u.health_declaration_answer4,
            u.health_declaration_answer5,
            u.health_declaration_answer6,
            u.health_declaration_answer7,
            u.health_declaration_answer8,
            u.health_declaration_answer9,
            u.health_declaration_answer10,
            u.health_declaration_answer11,
            u.health_declaration_answer12
        ")
        ->union(
            DB::table('participant_datas AS p')
                ->leftJoin('user_answers AS u', 'u.participant_id', '=', 'p.participant_id')
                ->where('p.participant_id', $participant_id)
                ->selectRaw("
                    COALESCE(u.kots_id, p.event_id) AS event_id,
                    u.training_module,
                    COALESCE(u.participant_name, p.participant_name) AS participant_name,
                    u.health_declaration_id,
                    u.language_id,
                    u.contract_id,
                    u.instruction_id,
                    u.image,
                    u.health_declaration_answer1,
                    u.health_declaration_answer2,
                    u.health_declaration_answer3,
                    u.health_declaration_answer4,
                    u.health_declaration_answer5,
                    u.health_declaration_answer6,
                    u.health_declaration_answer7,
                    u.health_declaration_answer8,
                    u.health_declaration_answer9,
                    u.health_declaration_answer10,
                    u.health_declaration_answer11,
                    u.health_declaration_answer12
                ")
        )
        ->first();

        if (!$userAnswer) {
            return redirect()->back()->with('error', 'Participant details not found.');
        }

        $healthDeclarations = Health::where('id', $userAnswer->health_declaration_id)->get();
        $contracts = Contract::where('id', $userAnswer->contract_id)->first();
        $language = Label::find($userAnswer->language_id);
        $practicals = ParticipantData::select('id','event_id')->where('participant_id',$participant_id)->first();
        $activitiesPracticals = PracticalAssessmentDetail::with(['activity', 'task'])->where('participant_id', $practicals->id)->where('event_id', $userAnswer->event_id)->where('re_status1', '!=', NULL)->get()->groupBy([fn($item) => $item->task->name,fn($item) => $item->activity->name,]);
        $preAssessments = ParticipantDetail::with('questionset')->where('user_participant_id', $participant_id)->get();
        $postAssessments = PostAssesments::with('questionset')->where('user_participant_id', $participant_id)->get();
        $feedback = TraineeFeedback::where('participant_id', $participant_id)->first();
        $eventDetail = EventDetail::where('event_id', $userAnswer->event_id)->first();
        $moderationReport = ModerationReport::where('participant_id', $participant_id)->first();
        $p_id =  $participant_id;

        return view('coordinator.participant-details', compact('userAnswer', 'healthDeclarations', 'contracts', 'activitiesPracticals','language','feedback','preAssessments','postAssessments', 'p_id', 'moderationReport','eventDetail','practicals'));
    }

    public function moderationReport(Request $request, $event_id = null, $participant_id = null)
    {
        $authEmail = strtolower(Auth::user()->email);
        $checkValidUser = EventDetail::where('event_id', $event_id)->first();
        $checkassign_moderator = strtolower($checkValidUser->assign_moderator);

        $currentuserRole = Auth::user()->getRoleNames()[0];

        $assessorId = $checkValidUser->trainer_id;

        if($currentuserRole == "trainer" && $authEmail == $checkassign_moderator){

            $validated = $request->validate([
                'event_id'       => $event_id,
                'participant_id' => $participant_id,
                'learner_id_number'   => ['required', 'integer', 'in:0,1'],
                'declaration_authenticity'   => ['required', 'integer', 'in:0,1'],
                'medical_self_declaration'   => ['required', 'integer', 'in:0,1'],
                'assessment_contract'   => ['required', 'integer', 'in:0,1'],
                'test_marked_correctly' => ['required', 'integer', 'in:0,1'],
                'total_marks_counted_correctly'   => ['required', 'integer', 'in:0,1'],
                'practical_assessment_test_marked_correctly'   => ['required', 'integer', 'in:0,1'],
                'feedback_assessment_completed_by_learner'   => ['required', 'integer', 'in:0,1'],
                'learner_assessor_signed'   => ['required', 'integer', 'in:0,1'],
                'pass_fail_status_of_learner_before'   => ['required', 'integer', 'in:0,1'],
                'pass_fail_status_of_learner_after'   => ['required', 'integer', 'in:0,1'],
                'moderatior_omment'   => ['nullable', 'string', 'max:5000'],
            ]);

            $comment = ModerationReport::create([
                'event_id'       => $event_id,
                'participant_id' => $participant_id,
                'learner_id_number'   => $validated['learner_id_number'],
                'declaration_authenticity'   => $validated['declaration_authenticity'],
                'medical_self_declaration'   => $validated['medical_self_declaration'],
                'assessment_contract'   => $validated['assessment_contract'],
                'test_marked_correctly' => $validated['test_marked_correctly'],
                'total_marks_counted_correctly'   => $validated['total_marks_counted_correctly'],
                'practical_assessment_test_marked_correctly'   => $validated['practical_assessment_test_marked_correctly'],
                'feedback_assessment_completed_by_learner'   => $validated['feedback_assessment_completed_by_learner'],
                'learner_assessor_signed'   => $validated['learner_assessor_signed'],
                'pass_fail_status_of_learner_before'   => $validated['pass_fail_status_of_learner_before'],
                'pass_fail_status_of_learner_after'   => $validated['pass_fail_status_of_learner_after'],
                'moderatior_id'   => Auth::user()->id,
                'moderatior_omment'   => $validated['moderatior_omment']
            ]);

            $content = trim(strip_tags($request->moderatior_omment));
            if($content != null){
                /**** send email to trainer******/
                $userData =  User::where('id', $checkValidUser->trainer_id)->first();
                $event_id = $event_id;
                Mail::send('practical.emailTemplats.modrator_comment', [
                    'userName' => $userData->name,
                    'event_id' =>$event_id,
                    'content' => $content,
                    'participant_id' => $participant_id,
                    'commentToUser' => Auth::user()->name,
                ],
                    function ($message) use ($userData, $event_id){
                        $emailFrom = 'karamalert@karamportals.com';
                        $emlTo  =  $userData->email;
                        $event_id = $event_id;
                        $message->from($emailFrom);
                        $message->to($emlTo)
                        ->cc('narendra.singh@karam.in')  // CC
                        ->bcc('himanshu.singhal@karam.in') // BCC
                        ->subject('Moderation Completion Status of KOTS No'.$event_id);
                    }
                );
            }
            return redirect()->route('participants.show', $event_id)->with('success', 'Participant details updated successfully!');

        }else if(Auth::user()->id == $assessorId){
            $data = ModerationReport::where('participant_id', $participant_id)->where('event_id', $event_id)->update(['assessor_id'=>Auth::user()->id,'assessor_omment' => $request->assessor_omment]);


            $assessor_omment = trim(strip_tags($request->assessor_omment));

            if($assessor_omment != null){
                /**** Assessor/trainer Comment Email ******/
                $userData =  User::where('email', $checkValidUser->assign_moderator)->first();

                $event_id = $event_id;
                Mail::send('practical.emailTemplats.trainer_comment', [
                    'userName' => $userData->name,
                    'event_id' =>$event_id,
                    'content' => $assessor_omment,
                    'participant_id' => $participant_id,
                    'commentToUser' => Auth::user()->name,
                ],
                    function ($message) use ($userData, $event_id){
                        $emailFrom = 'karamalert@karamportals.com';
                        $emlTo  =  $userData->email;
                        $event_id = $event_id;
                        $message->from($emailFrom);
                        $message->to($emlTo)
                        ->cc('narendra.singh@karam.in')  // CC
                        ->bcc('himanshu.singhal@karam.in') // BCC
                        ->subject('Assessor Response to Remarks - KOTS No'.$event_id);
                    }
                );
            }

            return redirect()->route('participants.show', $event_id)->with('success', 'Participant details updated successfully!');

        }else{
            return redirect()->route('participants.show', $event_id)->with('Failed', 'Somthing Went Wrong');
        }
    }

    // public function coordinatorReport(Request $request, $event_id)
        // {
        //     $user = Auth::user();

        //     // Find report by KOTS ID
        //     $report = ModerationReport::where('event_id', $kots_id)->firstOrFail();

        //     /* ===============================
        //        TRAINING COORDINATOR COMMENT
        //     =============================== */
        //     if ($user->hasRole('Training Coordiantor')) {

        //         if ($report->training_coordinator_comment) {
        //             return back(); // already submitted
        //         }

        //         $request->validate([
        //             'training_coordinator_comment' => 'required|string'
        //         ]);

        //         $report->update([
        //             'training_coordinator_id'      => $user->id,
        //             'training_coordinator_comment' => $request->training_coordinator_comment,
        //         ]);

        //         // EMAIL
        //         Mail::raw(
        //             "Training Coordinator commented on KOTS ID: {$kots_id}",
        //             function ($message) {
        //                 $message->to('admin@example.com')
        //                         ->subject('Coordinator Comment Added');
        //             }
        //         );
        //     }

        //     /* ===============================
        //        RECORDS COMMENT
        //     =============================== */
        //     elseif ($user->hasRole('Records')) {

        //         // Records can comment ONLY after coordinator
        //         if (!$report->training_coordinator_comment) {
        //             return back();
        //         }

        //         if ($report->record_comment) {
        //             return back(); // already submitted
        //         }

        //         $request->validate([
        //             'record_comment' => 'required|string'
        //         ]);

        //         $report->update([
        //             'record_id'      => $user->id, // record_id = user id
        //             'record_comment' => $request->record_comment,
        //         ]);
        //     }

        //     return back()->with('success', 'Comment submitted successfully.');
    // }

}
