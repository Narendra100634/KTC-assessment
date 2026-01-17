<?php

namespace App\Http\Controllers;

use App\Models\Health;
use App\Models\Questionset;
use App\Models\Label;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Log;
use Auth;
use Redirect;

class HealthController extends Controller
{
    public function index(){
        if(Auth::check()){
            $datas = Health::select('healths.id','healths.name','healths.status','healths.q1','healths.q2','healths.q3','healths.q4','healths.q5','healths.q6','healths.q7','healths.q8','healths.q9','healths.q10','healths.q11','healths.q12','healths.declaration_text','labels.name as language_name')
            ->leftJoin('labels', 'healths.language_id', '=', 'labels.id')
            ->orderBy('healths.id', 'DESC')->get();
            return view('health.index', compact('datas'));
        }else{
            return redirect('login');
        }
    }
    public function create(){ 
        if(Auth::check()){
            $labels = Label::get(["name", "id"]);
            return view('health.create',compact('labels'));
        }else{
            return redirect('login');
        }
    }
    public function save(Request $request){
        if(Auth::check()){
            $input = $request->all();
            $this->validate($request, [
                'language_id' => 'required',
                'name' => 'required',
                'declaration_text' => 'required',            
                'q1' => 'required',
                'q2' => 'required',
                'q3' => 'required',
                'q4' => 'required',
                'q5' => 'required',
                'q6' => 'required',
                'q7' => 'required',
                'q8' => 'required',
                'q9' => 'required',
                'q10' => 'required',
                'q11' => 'required',
                'q12' => 'required'
            ]);     
            $data = new Health;
            $data->language_id = $request->language_id;
            $data->name = $request->name;
            $data->declaration_text = $request->declaration_text;
            $data->q1 = $request->q1;
            $data->q2 = $request->q2;
            $data->q3 = $request->q3;
            $data->q4 = $request->q4;
            $data->q5 = $request->q5;
            $data->q6 = $request->q6;
            $data->q7 = $request->q7;
            $data->q8 = $request->q8;
            $data->q9 = $request->q9;
            $data->q10 = $request->q10;
            $data->q11 = $request->q11;
            $data->q12 = $request->q12;
            $data->status = 1;
            $data->save();
            return redirect('health/index');
        }else{
            return redirect('login');
        }
    }
    public function edit(Request $request, $id){
        if(Auth::check()){
            $labels = Label::get();
            $data = Health::find($id);
            return view('health/edit',compact('data','labels'));
        }else{
            return redirect('login');
        }
    }
    public function update(Request $request, $id){
        if(Auth::check()){
        $datafetch = Health::find($id);
            if($datafetch->declaration_text == $request->declaration_text){
                $this->validate($request, [
                'language_id' => 'required',
                'name' => 'required',
                'declaration_text' => 'required',            
                'q1' => 'required',
                'q2' => 'required',
                'q3' => 'required',
                'q4' => 'required',
                'q5' => 'required',
                'q6' => 'required',
                'q7' => 'required',
                'q8' => 'required',
                'q9' => 'required',
                'q10' => 'required',
                'q11' => 'required',
                'q12' => 'required',
                'status'  => 'required| in:1,0',
                ]);
            }else{
                $this->validate($request, [
                'language_id' => 'required',
                'declaration_text' => 'required',            
                'q1' => 'required',
                'q2' => 'required',
                'q3' => 'required',
                'q4' => 'required',
                'q5' => 'required',
                'q6' => 'required',
                'q7' => 'required',
                'q8' => 'required',
                'q9' => 'required',
                'q10' => 'required',
                'q11' => 'required',
                'q12' => 'required',
                'name' => 'required|unique:healths,name',
                'status'  => 'required| in:1,0',
                ]);
            }
            $data = Health::find($id);
            $data->language_id = $request->language_id;
            $data->name = $request->name;
            $data->declaration_text = $request->declaration_text;
            $data->q1 = $request->q1;
            $data->q2 = $request->q2;
            $data->q3 = $request->q3;
            $data->q4 = $request->q4;
            $data->q5 = $request->q5;
            $data->q6 = $request->q6;
            $data->q7 = $request->q7;
            $data->q8 = $request->q8;
            $data->q9 = $request->q9;
            $data->q10 = $request->q10;
            $data->q11 = $request->q11;
            $data->q12 = $request->q12;
            $data->status = $request->status;
            $data->update();
            return redirect('health/index');   
        }else{
            return redirect('login');
        }     
    }
    public function changeStatusins(Request $request){
        $user = Health::find($request->ins_id);
        $user->status = $request->status;
        $user->save();
        return response()->json(['success'=>'Status change successfully.']);
    }
}


