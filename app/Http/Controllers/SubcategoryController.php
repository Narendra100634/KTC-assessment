<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Log;
use Auth;
use Redirect;
use App\Models\Questionmodule;
use App\Models\Questionset;

class SubcategoryController extends Controller
{
    public function index(){ 
        if(Auth::check()){
            $datas = Subcategory::select('subcategories.id','subcategories.name','subcategories.status','categories.name as category_name')
            ->leftJoin('categories', 'subcategories.category_id', '=', 'categories.id')
            ->orderBy('subcategories.id', 'DESC')->get();

            // Questionmodule
            return view('subcategory.index', compact('datas'));
        }else{
            return redirect('login');
        } 
    }
    public function subcategoryModule(){ 
        //dd(123);
        if(Auth::check()){
            $datas = Subcategory::select('subcategories.id','subcategories.name','subcategories.status','subcategories.pre','categories.name as category_name')
            ->leftJoin('categories', 'subcategories.category_id', '=', 'categories.id')
            ->orderBy('subcategories.id', 'DESC')->get();

            // Questionmodule
            return view('subcategory.subcategory_module', compact('datas'));
        }else{
            return redirect('login');
        } 
    }
    public function create(){ 
        if(Auth::check()){  
            $cats = Category::get(["name", "id"]);
            return view('subcategory.create',compact('cats'));
        }else{
            return redirect('login');
        } 
    }
    public function save(Request $request){
        if(Auth::check()){
            $input = $request->all();
            $this->validate($request, [
                'cat_id' => 'required',
                'name' => 'required'           
            ]);     
            $data = new Subcategory;
            $data->category_id = $request->cat_id;
            $data->name = $request->name;
            $data->status = 1;
            $data->save();
            return redirect('subcategory/index');
        }else{
            return redirect('login');
        } 
    }
    public function edit(Request $request, $id){
        if(Auth::check()){
            $cats = Category::get();
            $data = Subcategory::find($id);
            return view('subcategory/edit',compact('cats','data'));
        }else{
            return redirect('login');
        } 
    }
    public function update(Request $request, $id){
        if(Auth::check()){
            $datafetch = Subcategory::find($id);
            if($datafetch->name == $request->name){
                $this->validate($request, [
                    'cat_id' => 'required',
                    'name' => 'required',
                    'status'  => 'required| in:1,0',
                ]);
            }else{
                $this->validate($request, [
                    'name' => 'required|unique:subcategories,name',
                    'status'  => 'required| in:1,0',
                ]);
            }
            // Determine pre value
            if ($request->has('pre') && $request->has('post')) {
                $preValue = 1; // both checked
            } elseif ($request->has('pre')) {
                $preValue = 0; // only pre checked
            } else {
                $preValue = null; // none checked (optional safety)
            }
            $data = Subcategory::find($id);
            $data->category_id = $request->cat_id;
            $data->name = $request->name;
            $data->status = $request->status;
            $data->pre    = $preValue;
            $data->update();
            return redirect('subcategory/subcategory_module');  
        }else{
            return redirect('login');
        }       
    }
    public function changeStatustra(Request $request){
        $user = Subcategory::find($request->sub_cat_id);
        $user->status = $request->status;
        $user->save();
        return response()->json(['success'=>'Status change successfully.']);
    }
    public function questions($id){
        // Get subcategory info
        $subcategory = Subcategory::findOrFail($id);
        // Get questions mapped to this subcategory
        $questions = Questionmodule::where('subcategory_id', $id)
        ->join('questionsets', 'questionmodules.questionset_id', '=', 'questionsets.id')
        ->select(
            'questionsets.id',
            'questionsets.question_text',
            'questionsets.question_image',
            'questionsets.option1_text',
            'questionsets.option1_image',
            'questionsets.option2_text',
            'questionsets.option2_image',
            'questionsets.option3_text',
            'questionsets.option3_image',
            'questionsets.option4_text',
            'questionsets.option4_image',
            'questionsets.correct_answer',
            'questionsets.status'
        )->orderBy('questionsets.language_id', 'ASC')
        ->orderBy('questionmodules.sequence', 'ASC')
        ->get();
        return view('subcategory.questions', compact('subcategory', 'questions'));
    }

    public function updateOrder(Request $request, $id)
    {

        foreach ($request->order as $item) {
            $data = Questionmodule::where('subcategory_id', $id)->where('questionset_id', $item['id'])->first();
            $data->sequence = $item['position'];    
            $data->update();    
        }
        return response()->json(['success' => true]);
    }
}


