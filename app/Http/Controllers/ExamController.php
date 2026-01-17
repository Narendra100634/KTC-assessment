<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Instruction;
use App\Models\UserAnswer;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Contract;
use App\Models\Label;
use App\Models\Health;
use App\Models\User;
use App\Models\Questionset;
use App\Models\PostAssesments;
use App\Models\ParticipantDetail;
use App\Models\TraineeFeedback;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Auth;
use Redirect;
use Response;
use Session;
use App\Models\Timer;
use Carbon\Carbon;
use App\Models\Questionmodule;
use Illuminate\Support\Facades\Cache;
use DB;
use App\Models\SetTimer;

class ExamController extends Controller{

    public function create(){      
        // Session::forget('participant_data'); 
        //   Session::forget('langname');  
        if(session('participant_data')){ 
            $formData = UserAnswer::where('participant_id', session('participant_data')->participant_id)->first();  
            $checkFeedback = TraineeFeedback::where('participant_id', session('participant_data')->participant_id)->first();

            if($formData == null){
                $data = session('participant_data');
                $lang1 = Label::where('id', session('langname'))->where('status', 1)->first(); 
                $health = Health::where('language_id', $lang1->id)->where('status', 1)->first(); 
                $contract = Contract::where('language_id', $lang1->id)->where('status', 1)->first(); 
                $instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first(); 
                $question = Questionset::where('language_id', $lang1->id)->where('status', 1)->get();
                return view('exam.step1', compact('lang1','health','contract','instruction','question','data'));
            }else if($formData != null && $formData->image == null){
                $data = session('participant_data');
                $lang1 = Label::where('id', session('langname'))->where('status', 1)->first(); 
                $health = Health::where('language_id', $lang1->id)->where('status', 1)->first(); 
                $contract = Contract::where('language_id', $lang1->id)->where('status', 1)->first(); 
                $instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first(); 
                $question = Questionset::where('language_id', $lang1->id)->where('status', 1)->get();
                return view('exam.step1', compact('lang1','health','contract','instruction','question','data'));
            }else if($formData != null && $formData->health_declaration_id == null){
                $lang1 = Label::where('id', session('langname'))->where('status', 1)->first();
                $health = Health::where('language_id', $lang1->id)->where('status', 1)->first();
                $image = $formData->image;
                return view('exam.step2',compact('health','lang1','image'));
            }else if($formData != null && $formData->contract_id == null){
                $image = $formData->image;
                $lang1 = Label::where('id' ,session('langname'))->where('status', 1)->where('status', 1)->first();
                $contract = Contract::where('language_id',  $lang1->id)->where('status', 1)->first();
                return view('exam.step3',compact('contract','lang1','image'));
            }else if($formData != null && $formData->instruction_id == null){
                $image = $formData->image;
                $lang1 = Label::where('id' ,session('langname'))->where('status', 1)->first();
                $Instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first(); 
                return view('exam.step4',compact('Instruction','lang1','image'));
            }else if($checkFeedback !=  null){
                Session::forget('participant_data');  
                Session::forget('langname');
                return redirect()->route('user.login')->with('error', 'you have alresady submited online assessment');
            }else if($formData != null && $formData->instruction_id != null){  
                
                $participant_id =  session('participant_data')->participant_id;   
                   

                $checkExistuser = Timer::where('participant_id', $participant_id)->where('exam_type', '=', 'pree')->first();
                if($checkExistuser == null){
                    $getTime = SetTimer::where('status', 1)->first();   
                    if($getTime != NULL){
                        $timerData = Timer::create([
                            'participant_id' => $participant_id,
                            'start_time' => Carbon::now(),
                            // 'end_time' => Carbon::now()->addMinutes(30),
                            'end_time' => Carbon::now()->addMinutes($getTime->minutes),
                            'exam_type' => 'pree'
                        ]);
                    }               
                   
                }

                $findattemptedQuestion = ParticipantDetail::where('user_participant_id','=', $participant_id)->first();  
                $moduleneme = session('participant_data')->training_module;
                $module = Subcategory::where('name', '=', $moduleneme)->first(); 

                /*** impliment logic if pree, So on refressh restrict to redirect post assessment***/
                
                $modulemapQuestioncnt = Questionmodule::where('subcategory_id', $module->id)->get();
                $questionCount = $modulemapQuestioncnt->count();
                $findattemptedQuestioncnt = ParticipantDetail::where('user_participant_id', $participant_id)->get();
                $preCount = $findattemptedQuestioncnt->count();

                if(!empty($participant_id) && $module->pre == 1 && $findattemptedQuestion == null || $questionCount != $preCount){ 
                    $image = $formData->image;
                    $lang1 = Label::where('id' ,session('langname'))->where('status', 1)->first();    
                    // $moduleneme = session('participant_data')->training_module;
                    // $module = Subcategory::where('name', '=', $moduleneme)->first();                      
                    $modulemapQuestion = Questionmodule::where('subcategory_id', $module->id)->get();
                    $questionIds = [];
                    foreach($modulemapQuestion as $modulemapQuestions){
                        $questionIds[] = $modulemapQuestions->questionset_id;
                    }        
                    Cache::forget('participantsQuestion');
                    $valueQuestion = Cache::get('participantsQuestion');                   
                    if($valueQuestion == null){ 
                            $participantId = session('participant_data')->participant_id;
                            $questions = Questionset::select( 'questionsets.*','participant_details.question_status','participant_details.answer_id as selected_answer')
                            ->leftJoin('participant_details', function ($join) use ($participantId) {
                                $join->on('participant_details.question_id', '=', 'questionsets.id')
                                    ->where('participant_details.user_participant_id', '=', $participantId)
                                    ->whereRaw('participant_details.created_at = (
                                        SELECT MAX(created_at)
                                        FROM participant_details AS pd
                                        WHERE pd.question_id = questionsets.id
                                        AND pd.user_participant_id = ' . $participantId . '
                                    )');
                            })
                            ->where('questionsets.language_id', $lang1->id)
                            ->where('questionsets.status', 1)
                            ->whereIn('questionsets.id', $questionIds)
                            // ->inRandomOrder()
                            ->get();
                        Cache::put('participantsQuestion', $questions, 3600);
                    }else{
                        
                        $questions = Cache::get('participantsQuestion');                   
                        foreach($questions as $questionData){
                            if($questionData->question_status  != null || $questionData->question_status == ""){
                                $questions1 = ParticipantDetail::where('id',$questionData->id)->first();
                                $questionData->question_status = $questions1 ? $questions1->question_status : null;
                                $questionData->selected_answer = $questions1 ? $questions1->answer_id : null;
                            }
                        }
                        Cache::put('participantsQuestion', $questions);                  
                    }               
                    /*$exam = Timer::where('participant_id', $participant_id)->first();                
                    $instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first();                 
                    $date = Carbon::parse($exam->end_time); // Parse the given date
                    $getTimeStatus = SetTimer::where('status', 1)->first();   
                    if($date->isPast() && $getTimeStatus != NULL){
                        Session::forget('participant_data');  
                        Session::forget('langname');
                        return redirect()->route('user.login')->with('error', 'your time expired');
                    } else {
                        $value = Cache::get('participantsQuestion');   
                        $assessment_type = 'pree';
    
                        return view('exam.step5',compact('questions','lang1','image','exam','instruction','assessment_type','module'));              
                    }*/

                    $exam = Timer::where('participant_id', $participant_id)->first();
                    $instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first();
                    $getTimeStatus = SetTimer::where('status', 1)->first();
                    if ($exam) {
                        // Only apply timer logic if exam exists
                        $date = Carbon::parse($exam->end_time);
                        if ($date->isPast() && $getTimeStatus != null) {
                            Session::forget('participant_data');  
                            Session::forget('langname');
                            return redirect()->route('user.login')->with('error', 'Your time expired');
                        }
                    }
                    // If no exam, or time has not expired, proceed normally
                    $value = Cache::get('participantsQuestion');   
                    $assessment_type = 'pree';
                    return view('exam.step5', compact('questions','lang1','image','exam','instruction','assessment_type','module'));
                }else{  
                    if($module->pre == 1){                  
                        $participant_id =  session('participant_data')->participant_id;                     
                        $checkExistuser = Timer::where('participant_id', $participant_id)->where('exam_type', '=', 'post')->first();
                        if($checkExistuser == null){
                            $getTime = SetTimer::where('status', 1)->first();       
                            if($getTime != NULL){
                                $timerData = Timer::create([
                                    'participant_id' => $participant_id,
                                    'start_time' => Carbon::now(),
                                    // 'end_time' => Carbon::now()->addMinutes(30),
                                    'end_time' => Carbon::now()->addMinutes($getTime->minutes),
                                    'exam_type' => 'post'
                                ]);
                            }
                        }
                        $image = $formData->image;
                        $lang1 = Label::where('id' ,session('langname'))->where('status', 1)->first(); 
                        $pid = session('participant_data')->participant_id;
                        $findQuestionids = ParticipantDetail::where('user_participant_id', $pid)->get();
                        
                        $questionIdsGet = [];
                        foreach($findQuestionids as $questionid){
                            $questionIdsGet[] = $questionid->question_id;
                        }  
                        Cache::forget('participantsQuestion');
                        $moduleneme = session('participant_data')->training_module;
                        $module = Subcategory::where('name', '=', $moduleneme)->first();                     
                        $modulemapQuestion = Questionmodule::where('subcategory_id', $module->id)->get();
                        $questionIds = [];
                        foreach($modulemapQuestion as $modulemapQuestions){
                            $questionIds[] = $modulemapQuestions->questionset_id;
                        }                
                        $valueQuestion = Cache::get('participantsQuestion'); 
                        
                        if($valueQuestion == null){  
                            $participantId = session('participant_data')->participant_id;    
                            $questions = Questionset::select(
                                'questionsets.*',
                                'post_assesments.question_status',
                                'post_assesments.answer_id as selected_answer'
                            )
                            ->leftJoin('post_assesments', function($join) use ($participantId) {
                                $join->on('post_assesments.question_id', '=', 'questionsets.id')
                                    ->where('post_assesments.user_participant_id', '=', $participantId);
                            })
                            ->where('questionsets.language_id', $lang1->id)
                            ->where('questionsets.status', 1)
                            ->whereIn('questionsets.id', $questionIds)
                            ->orderBy('questionsets.id','ASC')
                            // ->inRandomOrder()
                            ->get();

                            Cache::put('participantsQuestion', $questions, 3600);
                        }else{               
                            $questions = Cache::get('participantsQuestion');                   
                            foreach($questions as $questionData){
                                if($questionData->question_status  != null || $questionData->question_status == ""){
                                    $questions1 = ParticipantDetail::where('id',$questionData->id)->first();
                                    $questionData->question_status = $questions1 ? $questions1->question_status : null;
                                    $questionData->selected_answer = $questions1 ? $questions1->answer_id : null;
                                }
                            }
                            Cache::put('participantsQuestion', $questions);                  
                        }               
                        
                        /*$exam = Timer::where('participant_id', $participant_id)->orderBy('id', 'DESC')->first();                
                        $instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first();                 
                        $getTimeStatus = SetTimer::where('status', 1)->first();
                        $date = Carbon::parse($exam->end_time); 
                        if ($date->isPast() && $getTimeStatus != NULL) {
                            Session::forget('participant_data');  
                            Session::forget('langname');
                            return redirect()->route('user.login')->with('error', 'your time expired');
                        } else {
                            $value = Cache::get('participantsQuestion');   
                            $assessment_type = 'post';
                            return view('exam.postAssessment',compact('questions','lang1','image','exam','instruction','assessment_type','module'));              
                        }*/                        

                        $exam = Timer::where('participant_id', $participant_id)->first();
                        $instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first();
                        $getTimeStatus = SetTimer::where('status', 1)->first();
                        if ($exam) {
                            // Only apply timer logic if exam exists
                            $date = Carbon::parse($exam->end_time);
                            if ($date->isPast() && $getTimeStatus != null) {
                                Session::forget('participant_data');  
                                Session::forget('langname');
                                return redirect()->route('user.login')->with('error', 'Your time expired');
                            }
                        }
                        // If no exam, or time has not expired, proceed normally
                        $value = Cache::get('participantsQuestion');   
                        $assessment_type = 'post';
                        return view('exam.postAssessment', compact('questions','lang1','image','exam','instruction','assessment_type','module'));

                    }else{ 
                        //dd(123536475);
                        /*$image = $formData->image;
                        $lang1 = Label::where('id' ,session('langname'))->where('status', 1)->first();                          
                        $modulemapQuestion = Questionmodule::where('subcategory_id', $module->id)->get();
                        $questionIds = [];
                        foreach($modulemapQuestion as $modulemapQuestions){
                            $questionIds[] = $modulemapQuestions->questionset_id;
                        }   
                        Cache::forget('participantsQuestion');
                        $valueQuestion = Cache::get('participantsQuestion');
                        if($valueQuestion == null){                          
                            $questions = Questionset::select('questionsets.*','post_assesments.question_status', 'post_assesments.answer_id as selected_answer')
                                ->leftJoin('post_assesments', 'post_assesments.question_id','questionsets.id')
                                ->where('questionsets.language_id' ,$lang1->id)
                                ->where('questionsets.status', 1)
                                ->whereIn('questionsets.id', $questionIds)                               
                                ->orderBy('questionsets.id','ASC')   
                                // ->inRandomOrder()     
                                ->get();                                                       
                            Cache::put('participantsQuestion', $questions, 3600);
                        }else{     
                            $questions = Cache::get('participantsQuestion');                   
                            foreach($questions as $questionData){
                                if($questionData->question_status  != null || $questionData->question_status == ""){
                                    $questions1 = PostAssesments::where('id',$questionData->id)->first();
                                    $questionData->question_status = $questions1 ? $questions1->question_status : null;
                                    $questionData->selected_answer = $questions1 ? $questions1->answer_id : null;
                                }
                            }
                            Cache::put('participantsQuestion', $questions);                  
                        }               
                        $exam = Timer::where('participant_id', $participant_id)->first();                
                        $instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first();                 
                        $date = Carbon::parse($exam->end_time); // Parse the given date
                        
                        if ($date->isPast()) {
                            Session::forget('participant_data');  
                            Session::forget('langname');
                            return redirect()->route('user.login')->with('error', 'your time expired');
                        } else { 
                            $assessment_type = 'post';   
                            return view('exam.postAssessment',compact('questions','lang1','image','exam','instruction','assessment_type','module'));              
                        }*/

                        Session::flush(); 
                        return redirect()->route('user.login');
                    }
                }
            }
        }else{
            return redirect()->route('user.login');
        }
    }

    /**
    *
    * stor all data before start exam
    *
    * 
    */
    public function storePhoto(Request $request){
        $kots_id = session('participant_data')->event_id;
        $module_id = session('participant_data')->id;
        $training_module = session('participant_data')->training_module;
        $participant_id = session('participant_data')->participant_id;
        $participant_name = session('participant_data')->trainee_name;
        $language_id = session('langname');
        if($request->image != null){        
            $language = Session::get('langname');
            $photodata = new UserAnswer;
            $photodata->kots_id = $kots_id;
            $photodata->module_id = $module_id;
            $photodata->training_module = $training_module;
            $photodata->participant_id = $participant_id;
            $photodata->participant_name = $participant_name;
            $photodata->language_id = $language_id;
            $photodata->image = $request->image;
            $photodata->save();
        }else if($request->health_declaration_id != null || $request->health_declaration_answer1 != null){
            $formData = UserAnswer::where('participant_id', $participant_id)->first();
            $formData->health_declaration_id = $request->health_declaration_id;
            $formData->health_declaration_answer1 = $request->health_declaration_answer1;
            $formData->health_declaration_answer2 = $request->health_declaration_answer2;
            $formData->health_declaration_answer3 = $request->health_declaration_answer3;
            $formData->health_declaration_answer4 = $request->health_declaration_answer4;
            $formData->health_declaration_answer5 = $request->health_declaration_answer5;
            $formData->health_declaration_answer6 = $request->health_declaration_answer6;
            $formData->health_declaration_answer7 = $request->health_declaration_answer7;
            $formData->health_declaration_answer8 = $request->health_declaration_answer8;
            $formData->health_declaration_answer9 = $request->health_declaration_answer9;
            $formData->health_declaration_answer10 = $request->health_declaration_answer10;
            $formData->health_declaration_answer11 = $request->health_declaration_answer11;
            $formData->health_declaration_answer12 = $request->health_declaration_answer12;
            $formData->update();
        }else if($request->contract_id != null){
            $contractData = UserAnswer::where('participant_id', $participant_id)->first();
            $contractData->contract_id = $request->contract_id;
            $contractData->update();
        }else if($request->instruction_id != null){
            $instructionData = UserAnswer::where('participant_id', $participant_id)->first();
            $instructionData->instruction_id = $request->instruction_id;
            $instructionData->update();
        }
        return redirect()->route('quiz.create');
    } 

    /**
    * 
    * stor all data after start exam
    *
    * 
    */
    public function submit(Request $request){  
        $findattemptedQuestion = ParticipantDetail::where('user_participant_id', $request->user_participant_id)->where('question_id', $request->question_id)->first();    
        if($findattemptedQuestion != null){ 
            if(isset($request->answer_id)){
                $correctAnsVal = Questionset::where('id',$request->question_id)->first();
                $queData =ParticipantDetail::where('user_participant_id', $request->user_participant_id)->where('question_id', $request->question_id)->first();
                $queData->answer_id = isset($request->answer_id) ? $request->answer_id : NULL;
                $queData->question_status = $request->question_status;
                $queData->value = isset($correctAnsVal) ?  $correctAnsVal->correct_answer : null;
                $queData->update();
                $qStatus = $queData->question_status;
                $qId = $queData->question_id;
            }    
        }else{
            $correctAnsVal = Questionset::where('id',$request->question_id)->first();
            $queData = new ParticipantDetail;
            $queData->user_participant_id = $request->user_participant_id;
            $queData->question_id = $request->question_id;           
            $queData->answer_id = $request->answer_id;
            $queData->question_status = $request->question_status;            
            $queData->value = isset($correctAnsVal) ?  $correctAnsVal->correct_answer : null;
            $queData->save(); 
            $qStatus = $queData->question_status;
            $qId = $queData->question_id;
        }
        $getQlastquestion = Cache::get('participantsQuestion')->toArray();
        $myLastElement = $getQlastquestion[array_key_last($getQlastquestion)]; 
        
        
        $moduleneme = session('participant_data')->training_module;
        $module = Subcategory::where('name', '=', $moduleneme)->first();
        if(($module->pre === 1) && ($myLastElement['id'] == $request->question_id)){
            $msg = 'You have completed the training module';          
        }else{
            $msg = 'Answer saved';            
        }   
        return response()->json(['message' => $msg, 'status'=>200, 'q_status'=>$qStatus, 'q_id'=> $qId]);

    }

   /**
    * /**
    * show feedback form after axam
    *
    * 
    */   
    public function feedbackForm(){
        if(Session::get('participant_data') != null){
            $value = Session::get('participant_data');
            // $language = Session::get('langname');
            $lang1 = Label::where('id', session('langname'))->where('status', 1)->first(); 
            $formData = UserAnswer::where('participant_id', Session::get('participant_data')->participant_id)->first();
            $image = $formData->image?? null;
            return view('exam.feedback' ,compact('formData','image','lang1'));
        } else{
            return redirect()->route('user.login');
        }        
    }

    /**
    * 
    * store feedback form after axam
    *
    * 
    */ 
    public function storefeedback(Request $request){
        $input = $request->all();
        $this->validate($request, [
            'participant_id' => 'required',
            'event_id' => 'required',
            'language' => 'required',
            'training_content' => 'required',            
            'content_was_organized' => 'required',
            'duration' => 'required',
            'knowledge' => 'required',
            'concepts' => 'required',
            'satisfaction' => 'required',
            'safe_use_of_equipment' => 'required',
            'participants' => 'required',
            'instructions' => 'required',
            'training_meet_your_expectations' => 'required',
            'perform_your_duties' => 'required',
            'suggestion' => 'required'
        ]);     
        $feedbackdata = new TraineeFeedback;
        $feedbackdata->participant_id = $request->participant_id;
        $feedbackdata->event_id = $request->event_id;
        $feedbackdata->language = $request->language;
        $feedbackdata->training_content = $request->training_content;
        $feedbackdata->content_was_organized = $request->content_was_organized;
        $feedbackdata->duration = $request->duration;
        $feedbackdata->knowledge = $request->knowledge;
        $feedbackdata->concepts = $request->concepts;
        $feedbackdata->satisfaction = $request->satisfaction;
        $feedbackdata->safe_use_of_equipment = $request->safe_use_of_equipment;
        $feedbackdata->participants = $request->participants;
        $feedbackdata->instructions = $request->instructions;
        $feedbackdata->training_meet_your_expectations = $request->training_meet_your_expectations;
        $feedbackdata->perform_your_duties = $request->perform_your_duties;
        $feedbackdata->suggestion = $request->suggestion;
        $feedbackdata->save();        
        $value = Session::get('participant_data');
        $language = Session::get('langname');
        $thanksData = UserAnswer::where('participant_id', Session::get('participant_data')->participant_id)->first();
        return redirect()->route('exam.thanks');
        // return view('exam.thanks' ,compact('thanksData'));
    }

    /**
    * /**
    * show thanks page
    *
    * 
    */ 
    public function thanks(){
        if(Session::get('participant_data') != null){

            $value = Session::get('participant_data');
            $language = Session::get('langname');
            $formData = UserAnswer::where('participant_id', Session::get('participant_data')->participant_id)->first();
            $module = Subcategory::select('pre')->where('name', '=', $formData->training_module)->first();   

            $lang1 = Label::where('id', session('langname'))->where('status', 1)->first();
            $image = $formData->image;

           $checkPost =  PostAssesments::where('user_participant_id', '=', Session::get('participant_data')->participant_id)->first();
    
            $training_type_status = $module->pre;
            return view('exam.thanks' ,compact('formData','lang1','image','training_type_status','checkPost'));
        } else{
            return redirect()->route('user.login');
        }     
        // Session::flush();
        // return view('exam.thanks');     
    }

    /**
    * 
    * Quit exam after start
    *
    * 
    */ 
    public function quit(Request $request){
       
        $questionIds = $request->question_id; 
        $user_participant_id = $request->user_participant_id;
        foreach($questionIds as $questionId ){ 
            $queData = ParticipantDetail::where('user_participant_id', $request->user_participant_id)->where('question_id',$questionId)->first();
            
            if($queData == null){
                $correctAnsVal = Questionset::where('id', $questionId)->first();

                $quiteData = new ParticipantDetail;
                $quiteData->user_participant_id = $request->user_participant_id;
                $quiteData->question_id = $questionId; 
                $quiteData->value = isset($correctAnsVal) ?  $correctAnsVal->correct_answer : 's'; 
                $quiteData->save(); 
            }
        }    
        return response()->json([
            'status' => 'success',
            'redirect_url' => route('exam.thanks')
        ]);
        
        // return redirect()->route('exam.thanks');
    }

    public function quit_post(Request $request){
        // Narendra
       
        $questionIds = $request->question_id; 
        $user_participant_id = $request->user_participant_id;
        foreach($questionIds as $questionId ){ 
            $queData = PostAssesments::where('user_participant_id', $request->user_participant_id)->where('question_id',$questionId)->first();
            
            if($queData == null){
                $correctAnsVal = Questionset::where('id', $questionId)->first();

                $quiteData = new PostAssesments;
                $quiteData->user_participant_id = $request->user_participant_id;
                $quiteData->question_id = $questionId; 
                $quiteData->value = isset($correctAnsVal) ?  $correctAnsVal->correct_answer : 's'; 
                $quiteData->save(); 
            }
        }       
        $userAnswer = UserAnswer::select('training_module')->where('participant_id', $request->user_participant_id)->first();
        $getModuleTypePrePost = Subcategory::select('pre')->where('name', $userAnswer->training_module)->first();

        $checkPre =  ParticipantDetail::where('user_participant_id','=', $request->user_participant_id)->first();
        $checkPost =  PostAssesments::where('user_participant_id','=', $request->user_participant_id)->first();

        if($getModuleTypePrePost->pre == 1 && $checkPost == null){      
            return response()->json(['status' => 'success','redirect_url' => route('exam.thanks')]);
        }else if($getModuleTypePrePost->pre == 1 && $checkPost != null){
           return response()->json(['status' => 'success','redirect_url' => route('exam.feedback')]);
        }else if($getModuleTypePrePost->pre == 1){
            return response()->json(['status' => 'success','redirect_url' => route('exam.feedback')]);
        }
        
        // return response()->json(['status' => 'success','redirect_url' => route('exam.thanks')]);        
        // return redirect()->route('exam.thanks');
    }

    public function storeQuestion(Request $request){        
        $validated = $request->validate([
            'answer_id' => 'required|string',
            'question_id' => 'required|exists:questions,id',
        ]);      

        ParticipantDetail::updateOrCreate(
            [
            'user_participant_id' => $request->user_participant_id,
            'question_id' => $request->question_id],
            ['answer_id' => $request->answer_id]
        );
        return redirect()->route('exam.step5', ['id' => $request->question_id + 1]); // Show next question
    }

    public function postAssessment(Request $request){

        $formData = UserAnswer::where('participant_id', session('participant_data')->participant_id)->first();  
        $checkFeedback = TraineeFeedback::where('participant_id', session('participant_data')->participant_id)->first();
        $queDatas =ParticipantDetail::select('question_id')->where('user_participant_id', session('participant_data')->participant_id)->get();
        $getids = [];
        foreach($queDatas as $queData ){
            $getids[] =  $queData->question_id;       
        }
        $questions =  Questionset::inRandomOrder()->whereIn('id', $getids)->get();

        $participant_id =  session('participant_data')->participant_id;
        $checkExistuser = Timer::where('participant_id', $participant_id)->first();
        if($checkExistuser == null){
            $getTime = SetTimer::where('status', 1)->first();
            if($getTime != NULL){            
                $timerData = Timer::create([
                    'participant_id' => $participant_id,
                    'start_time' => Carbon::now(),
                    // 'end_time' => Carbon::now()->addMinutes(30),
                    'end_time' => Carbon::now()->addMinutes($getTime->minutes),
                ]);
            }
        }               
        $image = $formData->image;
        $lang1 = Label::where('id' ,session('langname'))->where('status', 1)->first();                
        // $questions = Questionset::select('questionsets.*','participant_details.question_status', 'participant_details.answer_id as selected_answer')->leftJoin('participant_details', 'participant_details.question_id','questionsets.id')->where('questionsets.language_id' ,$lang1->id)->where('questionsets.status', 1)->get();    
        $exam = Timer::where('participant_id', $participant_id)->first();                
        $instruction = Instruction::where('language_id', $lang1->id)->where('status', 1)->first();                 
        $date = Carbon::parse($exam->end_time); // Parse the given date
        $getTimeStatus = SetTimer::where('status', 1)->first();
        if ($date->isPast() && $getTimeStatus != NULL ) {
            Session::forget('participant_data');  
            Session::forget('langname');
            return redirect()->route('user.login')->with('error', 'your time expired');
        } else {
            $assessment_type = 'post';
            return view('exam.postAssessment',compact('questions','lang1','image','exam','instruction','assessment_type'));              
        }
    }  


    public function postAssessmentSave(Request $request){  
        $findattemptedQuestion = PostAssesments::where('user_participant_id', $request->user_participant_id)->where('question_id', $request->question_id)->first();    
        if($findattemptedQuestion != null){ 
            if(isset($request->answer_id)){
                $correctAnsVal = Questionset::where('id',$request->question_id)->first();
                $queData =PostAssesments::where('user_participant_id', $request->user_participant_id)->where('question_id', $request->question_id)->first();
                $queData->answer_id = isset($request->answer_id) ? $request->answer_id : NULL;
                $queData->question_status = $request->question_status;
                $queData->value = isset($correctAnsVal) ?  $correctAnsVal->correct_answer : null;
                $queData->update();
                $qStatus = $queData->question_status;
                $qId = $queData->question_id;
            }    
        }else{
            $correctAnsVal = Questionset::where('id',$request->question_id)->first();
            $queData = new PostAssesments;
            $queData->user_participant_id = $request->user_participant_id;
            $queData->question_id = $request->question_id;           
            $queData->answer_id = $request->answer_id;
            $queData->question_status = $request->question_status;            
            $queData->value = isset($correctAnsVal) ?  $correctAnsVal->correct_answer : null;
            $queData->save(); 
            $qStatus = $queData->question_status;
            $qId = $queData->question_id;
        }   
        
        $getQlastquestion = Cache::get('participantsQuestion')->toArray();
        $myLastElement = $getQlastquestion[array_key_last($getQlastquestion)]; 
        $moduleneme = session('participant_data')->training_module;
        $module = Subcategory::where('name', '=', $moduleneme)->first();

        if(($myLastElement['id'] == $request->question_id)){
            $msg = 'You have completed the training module';          
        }else{
            $msg = 'Answer saved';            
        }   
        return response()->json(['message' => $msg, 'status'=>200, 'q_status'=>$qStatus, 'q_id'=> $qId]);

    }  

    public function checkanswer($index = 0){
        
        if (Session::get('participant_data') != null) {
            $participant = Session::get('participant_data');
            $participantId = $participant->participant_id;
            // ✅ Check if feedback exists

            $feedbackExists = DB::table('trainee_feedback')->where('participant_id', $participantId)->exists();
            $formData = UserAnswer::where('participant_id', $participantId)->first();
            $image = $formData->image;
            $lang1 = Label::where('id', session('langname'))->where('status', 1)->first();

            // ✅ PRE-ASSESSMENT JOIN WITH QUESTIONS
            $preanswers = DB::table('participant_details as pd')
                ->join('questionsets as qs', 'pd.question_id', '=', 'qs.id')
                ->select('pd.*', 'qs.question_text', 'qs.question_image','qs.option1_text', 'qs.option1_image','qs.option2_text', 'qs.option2_image','qs.option3_text', 'qs.option3_image','qs.option4_text', 'qs.option4_image','qs.correct_answer')
                ->where('pd.user_participant_id', $participantId)
                ->get();

            $total = $preanswers->count();
            $correct = $preanswers->filter(function ($item) {
                return strtolower(trim($item->answer_id)) === strtolower(trim($item->value));
            })->count();

            if ($index < 0 || $index >= $total) {
                abort(404);
            }
            $current = $preanswers[$index];

            // ✅ POST-ASSESSMENT FETCH

            $postanswers = DB::table('post_assesments')->where('user_participant_id', $participantId)->get();
            if( $postanswers->isNotEmpty()){
                $posttotalscore = $postanswers->count();
                $postcorrect = $postanswers->filter(function ($item1) {
                    return strtolower(trim($item1->answer_id)) === strtolower(trim($item1->value));
                })->count();

                if ($index < 0 || $index >= $total) {
                    abort(404);
                }

                $postcurrent = $postanswers[$index];
                // ✅ Added for clickable question navigation
                $allQuestions = $preanswers;       // All pre-assessment questions
                $allPostAnswers = $postanswers;    // All post-assessment answers
                return view('exam.checkanswer', compact('current', 'postcurrent','total', 'index', 'correct', 'preanswers', 'posttotalscore', 'postcorrect', 'postanswers','formData', 'image', 'lang1','feedbackExists', 'allQuestions','allPostAnswers'));
            }else{
                $allQuestions = $preanswers;       // All pre-assessment questions
                return view('exam.checkanswer', compact('current','total', 'index', 'correct', 'preanswers','formData', 'image', 'lang1','feedbackExists', 'allQuestions'));
            }
        } else {
            return redirect()->route('user.login');
        }
    }
}



