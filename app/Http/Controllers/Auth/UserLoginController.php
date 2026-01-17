<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Label;
use App\Models\Health;
use App\Models\Contract;
use App\Models\Instruction;
use App\Models\Questionset;
use App\Models\UserAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Session;
use App\Models\ParticipantDetail;
use redirect;
use App\Models\Subcategory;
use App\Models\Questionmodule;

class UserLoginController extends Controller
{
    public function showLoginForm(){       

        if(!(Session('participant_data'))){
            $data['labels'] = Label::get(["name", "id"]);
            return view('userlogin',$data);
        }else{
            if(session('participant_data')->participant_id != null){
                $checkUserSteps = UserAnswer::where('participant_id', session('participant_data')->participant_id)->first();
                $checkQuStep = ParticipantDetail::where('user_participant_id', session('participant_data')->participant_id)->first();
              
                if($checkUserSteps != null){                                  
                    if($checkUserSteps != null){
                        return redirect()->route('quiz.create');
                    }                    
                }else{
                    $data['labels'] = Label::get(["name", "id"]);
                    return view('userlogin',$data);
                }                
            }else{
                $data['labels'] = Label::get(["name", "id"]);
                return view('userlogin',$data);
            }

        }
    }
    public function login(Request $request){  
        $participant_id = $request->participate_id - 49500;
        $client = new Client();
        $url = 'https://trms.karamportals.com/vr/check_login.php';
        $response= Http::post($url, ['participant_id' => $participant_id]);
        
        $data1 = json_decode($response);
        if($data1->status == 200 ){                          
            $formData = UserAnswer::where('participant_id', $data1->participant_id)->first();                        
            $lang = $request->language_id;
            $lang1 = Label::where('id', $request->language_id)->where('status', 1)->first(); 
            Session::put('participant_data', $data1);
            $data['participate'] = \Session::get('participant_data');
            $show_session = Session::get('participant_data');
            Session::put('langname', $lang);
            $language = Session::get('langname');

            $health = Health::where('language_id', $request->language_id)->where('status', 1)->first(); 
            $contract = Contract::where('language_id', $request->language_id)->where('status', 1)->first(); 
            $instruction = Instruction::where('language_id', $request->language_id)->where('status', 1)->first(); 
            $question = Questionset::where('language_id', $request->language_id)->where('status', 1)->get();
            return redirect()->route('quiz.create');
        }else{
            return redirect()->route('user.login')->with('error', 'Invalid participate id'); 
        }
    }

    public function searchLanguage(Request $request){
        $participant_id = $request->get('p_id') - 49500;
        $p_id = $participant_id;
        $client = new Client();
        $url = 'https://trms.karamportals.com/vr/check_login.php';
        $response= Http::post($url, ['participant_id' =>$p_id]);        
        $data = $response->json();
        $getModuleId = Subcategory::select('id')->where('name', $data['training_module'])->first();
        $getQuestionId = Questionmodule::where('subcategory_id', $getModuleId->id)->pluck('questionset_id')->toArray();
        $getLangIds = Questionset::whereIn('id', $getQuestionId)->distinct()->pluck('language_id')->toArray();
        $getLanguages = Label::select('id', 'name')->whereIn('id', $getLangIds)->get();        
        return response()->json($getLanguages);
    }

}
