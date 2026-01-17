<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Label;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Log;
use Auth;
use Redirect;

class LabelController extends Controller
{
    public function index(){
        if(Auth::check()){
            $datas = Label::select('labels.id','labels.name','labels.status')->orderBy('labels.id', 'DESC')->get();
            return view('label.index', compact('datas'));
        }else{
            return redirect('login');
        }
    }
    public function create(){ 
        if(Auth::check()){  
            return view('label.create');
        }else{
            return redirect('login');
        }
    }
    public function save(Request $request){
        if(Auth::check()){
            $input = $request->all();
            $this->validate($request, [
                'name' => 'required|unique:labels,name',            
            ]);     
            $data = new Label;
            $data->name = $request->name;
            $data->status = 1;
            $data->save();
            return redirect('label/index');
        }else{
            return redirect('login');
        }
    }
    public function edit(Request $request, $id){
        if(Auth::check()){
            $data = Label::find($id);
            return view('label/edit',compact('data'));
        }else{
            return redirect('login');
        }
    }
    public function update(Request $request, $id){
        if(Auth::check()){
        $datafetch = Label::find($id);
            if($datafetch->name == $request->name){
                $this->validate($request, [
                    'name' => 'required',
                    'status'  => 'required| in:1,0',
                ]);
            }else{
                $this->validate($request, [
                    'name' => 'required|unique:labels,name',
                    'status'  => 'required| in:1,0',
                ]);
            }
            $data = Label::find($id);
            $data->name = $request->name;
            $data->status = $request->status;
            $data->update();
            return redirect('label/index');   
        }else{
            return redirect('login');
        }     
    }
    
    public function changeStatuslang(Request $request){
        $user = Label::find($request->lang_id);
        $user->status = $request->status;
        $user->save();
        return response()->json(['success'=>'Status change successfully.']);
    }
}


