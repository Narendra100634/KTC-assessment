<?php

namespace App\Http\Controllers;

use App\Models\Instruction;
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

class InstructionController extends Controller
{
    public function index(){
        if(Auth::check()){
            $datas = Instruction::select('instructions.id','instructions.instruction_text','instructions.status','labels.name as language_name')
            ->leftJoin('labels', 'instructions.language_id', '=', 'labels.id')
            ->orderBy('instructions.id', 'DESC')->get();
            return view('instruction.index', compact('datas'));
        }else{
            return redirect('login');
        }
    }
    public function create(){ 
        if(Auth::check()){
            $data['labels'] = Label::get(["name", "id"]);
            return view('instruction.create',$data);
        }else{
            return redirect('login');
        }
    }
    public function save(Request $request){
        if(Auth::check()){
            $input = $request->all();
            $this->validate($request, [
                'language_id' => 'required',
                'instruction_text' => 'required'            
            ]);     
            $data = new Instruction;
            $data->language_id = $request->language_id;
            $data->instruction_text = $request->instruction_text;
            $data->status = 1;
            $data->save();
            return redirect('instruction/index');
        }else{
            return redirect('login');
        }
    }
    public function edit(Request $request, $id){
        if(Auth::check()){
            $labels = Label::get();
            $data = Instruction::find($id);
            return view('instruction/edit',compact('data','labels'));
        }else{
            return redirect('login');
        }
    }
    public function update(Request $request, $id){
        if(Auth::check()){
        $datafetch = Instruction::find($id);
            if($datafetch->instruction_text == $request->instruction_text){
                $this->validate($request, [
                    'language_id' => 'required',
                    'instruction_text' => 'required',
                    'status'  => 'required| in:1,0',
                ]);
            }else{
                $this->validate($request, [
                    'language_id' => 'required',
                    'instruction_text' => 'required|unique:instructions,instruction_text',
                    'status'  => 'required| in:1,0',
                ]);
            }
            $data = Instruction::find($id);
            $data->language_id = $request->language_id;
            $data->instruction_text = $request->instruction_text;
            $data->status = $request->status;
            $data->update();
            return redirect('instruction/index');   
        }else{
            return redirect('login');
        }     
    }
    public function changeStatusins(Request $request){
        $user = Instruction::find($request->ins_id);
        $user->status = $request->status;
        $user->save();
        return response()->json(['success'=>'Status change successfully.']);
    }
}


