<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Questionset;
use App\Models\UserAnswer;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Questionmodule;
use App\Models\Label;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Auth;
use Redirect;
use DB;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use File;

class QuestionSetController extends Controller{
    public function index(){
        if(Auth::check()){
            $datas = Questionset::select('questionsets.id','questionsets.question_text','questionsets.question_image','questionsets.option1_text','questionsets.option2_text','questionsets.option3_text','questionsets.option4_text','questionsets.option1_image','questionsets.option2_image','questionsets.option3_image','questionsets.option4_image','questionsets.correct_answer','questionsets.status','labels.name as language_name')
            ->leftJoin('labels', 'questionsets.language_id', '=', 'labels.id')
            ->orderBy('questionsets.id', 'DESC')->get();
            return view('questionset.index', compact('datas'));
        }else{
            return redirect('login');
        }
    }

    public function create(){
        if(Auth::check()){
            $data['labels'] = Label::get(["name", "id"]);
            return view('questionset.create', $data);
        }else{
            return redirect('login');
        }
    }

    public function managequestioncreate($id){
        if(Auth::check()){
        //    $categories = Category::with('subcategories')->where('status' ,'=' , '1')->get();
            $categories = Category::with([
                'subcategories' => function ($query) {
                    $query->where('status', 1);
                }
            ])
            ->where('status', 1)
            ->get();
            $userId = $id;
            // $url = 'https://trms.karamportals.com/vr/module.php';
            // $response = Http::get($url);
            // $arrayDatas = $response->json();
            // $categories = collect($response->json());

            $selectedSubcategories = Questionmodule::where('questionset_id', $userId)->pluck('subcategory_id')->toArray();
            $sDatas = Questionmodule::select('category_id')->where('questionset_id', $userId)->groupBy('category_id')->get();
            $mdata = [];

            foreach($sDatas as $sData){
                $mdata[] = $sData->category_id;
            }
            $questions = Questionset::where('id',$id)->first();

            return view('questionset.managequestioncreate', compact('questions','categories', 'selectedSubcategories','userId','mdata'));
        }else{
            return redirect('login');
        }
    }

    public function getStatesByCountry($id){
        $states = Subcategory::where('cat_id', '=', $id)->orderBy('id','ASC')->get();
        return response()->json($states);
    }
    public function save(Request $request){
        if(Auth::check()){
            $request->validate([
                'question_text' => 'required|unique:questionsets,question_text',
                'question_image' => 'nullable|image|mimes:jpg,png,jpeg',
            ],
            [
                'question_text.unique' => 'This question already exists. Please enter a different question.',
            ]);
            if($request->hasfile('question_image')){
                $file = $request->file('question_image');
                $file_name =$file->getClientOriginalName();
                $dataFile =  $file->move('questionImage',$file_name);
            }
            if($request->hasfile('option1_image')){
                $file1 = $request->file('option1_image');
                $option1_file_name =$file1->getClientOriginalName();
                $option1_File =  $file1->move('optionImage',$option1_file_name);
            }
            if($request->hasfile('option2_image')){
                $file2 = $request->file('option2_image');
                $option2_file_name =$file2->getClientOriginalName();
                $option2_File =  $file2->move('optionImage',$option2_file_name);
            }
            if($request->hasfile('option3_image')){
                $file3 = $request->file('option3_image');
                $option3_file_name =$file3->getClientOriginalName();
                $option3_File =  $file3->move('optionImage',$option3_file_name);
            }
            if($request->hasfile('option4_image')){
                $file4 = $request->file('option4_image');
                $option4_file_name =$file4->getClientOriginalName();
                $option4_File =  $file4->move('optionImage',$option4_file_name);
            }

            $question = new Questionset();
            $question->question_text = $request->question_text;
            $question->option1_text = $request->option1_text;
            $question->option2_text = $request->option2_text;
            $question->option3_text = $request->option3_text;
            $question->option4_text = $request->option4_text;
            $question->option1_image = isset($option1_file_name) ? $option1_file_name : '';
            $question->option2_image = isset($option2_file_name) ? $option2_file_name : '';
            $question->option3_image = isset($option3_file_name) ? $option3_file_name : '';
            $question->option4_image = isset($option4_file_name) ? $option4_file_name : '';
            $question->correct_answer = $request->correct_answer;
            $question->language_id = $request->language_id;
            $question->question_image = isset($file_name) ? $file_name : '';
            $question->status = 1;
            $question->save();
            return redirect('questionset/index');
        }else{
            return redirect('login');
        }
    }
    public function edit(Request $request, $id){
        if(Auth::check()){
            $dataId = $id;
            $labels = Label::get();
            $datas = Questionset::find($id);
            return view('questionset/edit',compact('labels','datas','dataId'));
        }else{
            return redirect('login');
        }
    }
    // public function update(Request $request, $id){
    //     if(Auth::check()){
    //         $request->validate([
    //             'question_text' => 'required|unique:questionsets,question_text,'.$id,
    //             'language_id' => 'required',
    //             'status' => 'required|in:1,0',
    //         ],
    //         [
    //             'question_text.unique' => 'This question already exists. Please enter a different question.',
    //         ]);
    //         $datafetch = Questionset::find($id);
    //         if($datafetch->question_set == $request->question_set){
    //             $this->validate($request, [
    //                 'language_id' => 'required',
    //                 'status'  => 'required| in:1,0',
    //             ]);
    //         }else{
    //             $this->validate($request, [
    //                 'language_id' => 'required',
    //                 'status'  => 'required| in:1,0',
    //             ]);
    //         }

    //         $imagePath = public_path('questionImage/'.$datafetch->question_image);
    //         if($request->hasfile('question_image')){
    //             // if(File::exists($imagePath)){
    //             //     unlink($imagePath);
    //             // }
    //             if(!empty($datafetch->question_image) && File::exists($imagePath)){
    //                 unlink($imagePath);
    //             }
    //             $file = $request->file('question_image');
    //             $file_name =$file->getClientOriginalName();
    //             $dataFile =  $file->move('questionImage',$file_name);
    //         }
    //         $imagePath1 = public_path('optionImage/'.$datafetch->option1_image);
    //         if($request->hasfile('option1_image')){
    //             if(!empty($datafetch->option1_image) &&  File::exists($imagePath1)){
    //                 unlink($imagePath1);
    //             }
    //             $file1 = $request->file('option1_image');
    //             $option1_file_name =$file1->getClientOriginalName();
    //             $option1_File =  $file1->move('optionImage',$option1_file_name);
    //         }
    //         $imagePath2 = public_path('optionImage/'.$datafetch->option2_image);
    //         if($request->hasfile('option2_image')){
    //             if(!empty($datafetch->option2_image) && File::exists($imagePath2)){
    //                 unlink($imagePath2);
    //             }
    //             $file2 = $request->file('option2_image');
    //             $option2_file_name =$file2->getClientOriginalName();
    //             $option2_File =  $file2->move('optionImage',$option2_file_name);
    //         }

    //         $imagePath3 = public_path('optionImage/'.$datafetch->option3_image);
    //         if($request->hasfile('option3_image')){
    //             if(!empty($datafetch->option3_image) && File::exists($imagePath3)){
    //                 unlink($imagePath3);
    //             }
    //             $file3 = $request->file('option3_image');
    //             $option3_file_name =$file3->getClientOriginalName();
    //             $option3_File =  $file3->move('optionImage',$option3_file_name);
    //         }

    //         $imagePath4 = public_path('optionImage/'.$datafetch->option4_image);
    //         if(!empty($datafetch->option4_image) && $request->hasfile('option4_image')){
    //             if(File::exists($imagePath4)){
    //                 unlink($imagePath4);
    //             }
    //             $file4 = $request->file('option4_image');
    //             $option4_file_name =$file4->getClientOriginalName();
    //             $option4_File =  $file4->move('optionImage',$option4_file_name);
    //         }
    //         $data = Questionset::find($id);
    //         $data->question_text = $request->question_text;
    //         $data->option1_text = $request->option1_text;
    //         $data->option2_text = $request->option2_text;
    //         $data->option3_text = $request->option3_text;
    //         $data->option4_text = $request->option4_text;
    //         // Update images only if new image uploaded
    //         if(isset($file_name)){
    //             $data->question_image = $file_name;
    //         }

    //         if(isset($option1_file_name)){
    //             $data->option1_image = $option1_file_name;
    //         }

    //         if(isset($option2_file_name)){
    //             $data->option2_image = $option2_file_name;
    //         }

    //         if(isset($option3_file_name)){
    //             $data->option3_image = $option3_file_name;
    //         }

    //         if(isset($option4_file_name)){
    //             $data->option4_image = $option4_file_name;
    //         }
    //         $data->correct_answer = $request->correct_answer;
    //         $data->language_id = $request->language_id;
    //         //$data->question_image = isset($file_name) ? $file_name : '';
    //         $data->status = $request->status;
    //         $data->update();
    //         return redirect('questionset/index');
    //     }else{
    //         return redirect('login');
    //     }
    // }
    public function update(Request $request, $id){
        if (!Auth::check()) {
            return redirect('login');
        }
        $request->validate([
            'question_text' => 'required|unique:questionsets,question_text,' . $id,
            'language_id' => 'required',
            'status' => 'required|in:1,0',
        ], [
            'question_text.unique' => 'This question already exists. Please enter a different question.',
        ]);
        $data = Questionset::find($id);
        /* ----- Upload Question Image ----- */
        if ($request->hasFile('question_image')) {
            // delete old image
            if (!empty($data->question_image) && File::exists(public_path('questionImage/' . $data->question_image))) {
                unlink(public_path('questionImage/' . $data->question_image));
            }
            $file = $request->file('question_image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('questionImage'), $fileName);
            $data->question_image = $fileName;
        }
        /* ----- Upload Option Images (1-4) ----- */
        for ($i = 1; $i <= 4; $i++) {
            $field = "option{$i}_image";
            if ($request->hasFile($field)) {
                // delete old image
                if (!empty($data->$field) && File::exists(public_path('optionImage/' . $data->$field))) {
                    unlink(public_path('optionImage/' . $data->$field));
                }
                $file = $request->file($field);
                $name = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('optionImage'), $name);
                $data->$field = $name;
            }
        }
        /* ----- Update Text Values ----- */
        $data->question_text = $request->question_text;
        $data->option1_text = $request->option1_text;
        $data->option2_text = $request->option2_text;
        $data->option3_text = $request->option3_text;
        $data->option4_text = $request->option4_text;
        $data->correct_answer = $request->correct_answer;
        $data->language_id = $request->language_id;
        $data->status = $request->status;
        $data->save();
        return redirect('questionset/index');
    }
    public function managequestion($id){
        if (Auth::check()) {
            $dataId = $id;
            $categories = Category::with([
                'subcategories' => function ($query) {
                    $query->where('status', 1);
                }
            ])
            ->where('status', 1)
            ->get();
            $questions = Questionset::where('id', $id)->first();
            return view('questionset/managequestion', compact('categories', 'dataId', 'questions'));
        } else {
            return redirect('login');
        }
    }
    public function changeStatusqueset(Request $request){
        $user = Questionset::find($request->queset_id);
        $user->status = $request->status;
        $user->save();
        return response()->json(['success'=>'Status change successfully.']);
    }

    public function store(Request $request){
        $userId = $request->questionset_id;
        $selectedSubcategories = $request->input('subcategories', []);
        foreach ($selectedSubcategories as $subcategoryId) {
            Questionmodule::create([
                'questionset_id' => $userId,
                'subcategory_id' => $subcategoryId,
                'category_id' => Subcategory::find($subcategoryId)->category_id,
                //'category_id' => $request->category_id,
            ]);
        }
        return redirect()->route('questionset.index')->with('success', 'Module Mapping assigned to Subcategories successfully');
    }

    public function moduleupdate(Request $request,$id){
        $userId = $id;
        $selectedSubcategories = $request->input('subcategories', []);

        // First, delete the existing selections for the user
        Questionmodule::where('questionset_id', $userId)->delete();

        // Save the new selections
        foreach ($selectedSubcategories as $subcategoryId) {
            Questionmodule::create([
                'questionset_id' => $userId,
                'subcategory_id' => $subcategoryId,
                'category_id' => Subcategory::find($subcategoryId)->category_id,
                //'category_id' => $request->category_id,
            ]);
        }
        return redirect()->route('questionset.index')->with('success', 'Selections updated successfully!');
    }
}
