<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Label;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Log;
use Auth;
use Redirect;

class ContractController extends Controller
{
    public function index(){
        if(Auth::check()){
            $datas = Contract::select('contracts.id','contracts.contract_name','contracts.contract_text','contracts.status','labels.name as language_name')
            ->leftJoin('labels', 'contracts.language_id', '=', 'labels.id')
            ->orderBy('contracts.id', 'DESC')->get();
            return view('contract.index', compact('datas'));
        }else{
            return redirect('login');
        }
    }
    public function create(){ 
        if(Auth::check()){  
            $labels = Label::get(["name", "id"]);
            return view('contract.create',compact('labels'));
        }else{
            return redirect('login');
        }
    }
    public function save(Request $request){
        if(Auth::check()){
            $input = $request->all();
            $this->validate($request, [
                'language_id' => 'required',
                'contract_name' => 'required',           
                'contract_text' => 'required'            
            ]);     
            $data = new Contract;
            $data->language_id   = $request->language_id;
            $data->contract_name = $request->contract_name;
            $data->contract_text = $request->contract_text;
            $data->status = 1;
            $data->save();
            return redirect('contract/index');
        }else{
            return redirect('login');
        }
    }
    public function edit(Request $request, $id){
        if(Auth::check()){
            $labels = Label::get();
            $data = Contract::find($id);
            return view('contract/edit',compact('data','labels'));
        }else{
            return redirect('login');
        }
    }
    public function update(Request $request, $id){
        if(Auth::check()){
        $datafetch = Contract::find($id);
            if($datafetch->contract_name == $request->contract_name){
                $this->validate($request, [
                    'language_id' => 'required',
                    'contract_name' => 'required',
                    'contract_text' => 'required',
                    'status'  => 'required| in:1,0',
                ]);
            }else{
                $this->validate($request, [
                    'language_id' => 'required',
                    'contract_name' => 'required|unique:contracts,contract_name',
                    'contract_text' => 'required',
                    'status'  => 'required| in:1,0',
                ]);
            }
            $data = Contract::find($id);
            $data->language_id = $request->language_id;
            $data->contract_name = $request->contract_name;
            $data->contract_text = $request->contract_text;
            $data->status = $request->status;
            $data->update();
            return redirect('contract/index');   
        }else{
            return redirect('login');
        }     
    }
    public function changeStatuscon(Request $request){
        $user = Contract::find($request->con_id);
        $user->status = $request->status;
        $user->save();
        return response()->json(['success'=>'Status change successfully.']);
    }
}


