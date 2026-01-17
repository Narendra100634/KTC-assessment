<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Log;
use Auth;
use Redirect;

class CategoryController extends Controller
{
    public function index(){
        if(Auth::check()){       
            $datas = Category::orderBy('id', 'desc')->get();        
            return view('category.index', compact('datas'));
        }else{
            return redirect('login');
        }
    }
    public function create(){   
        if(Auth::check()){
            return view('category.create');
        }else{
            return redirect('login');
        }
    }
    
    public function save(Request $request){
        if(Auth::check()){
            $input = $request->all();
            $this->validate($request, [
                'name' => 'required|unique:categories,name',            
            ]);     
            $data = new Category;
            $data->name = $request->name;
            $data->status = 1;
            $data->save();
            return redirect('category/index');
        }else{
            return redirect('login');
        }
    }
    public function edit(Request $request, $id){
        if(Auth::check()){
            $data = Category::find($id);
            return view('category/edit',compact('data'));
        }else{
            return redirect('login');
        }
    }
    public function update(Request $request, $id){
        if(Auth::check()){
            $datafetch = Category::find($id);
            if($datafetch->name == $request->name){
                $this->validate($request, [
                    'name' => 'required',
                    'status'  => 'required| in:1,0',
                ]);
            }else{
                $this->validate($request, [
                    'name' => 'required|unique:categories,name',                
                    'status'  => 'required| in:1,0',
                ]);
            }
            $data = Category::find($id);
            $data->name = $request->name;
            $data->status = $request->status;
            $data->update();
            return redirect('category/index');   
        }else{
            return redirect('login');
        }     
    }
    public function changeStatus(Request $request){
        $user = Category::find($request->user_id);
        $user->status = $request->status;
        $user->save();
        return response()->json(['success'=>'Status change successfully.']);
    }
}

