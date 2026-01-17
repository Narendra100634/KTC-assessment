<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Task;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Activitymodule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Collection;
use DB;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::with('task')->select('activities.*', 'categories.name as category_name')
        ->Join('categories', 'activities.category_id', '=', 'categories.id')
        ->orderBy('activities.task_id', 'ASC')->get();    
        return view('practical.master.activities.index', compact('activities'));
    }

    public function create(Request $request)
    {
        $activity = new Activity();
        $categorys = Category::where('status' , 1)->orderBy('id', 'ASC')->get();
        $tasks = Task::where('status' , 1)->orderBy('id', 'ASC')->get();       
        return view('practical.master.activities.form', compact('activity','tasks','categorys'));
    }

    public function store(Request $request)
    {        
        $validated = $request->validate([
            'category_id' => 'required|integer',
            'task_id' => 'required|integer',
            'name' => 'required|string|max:255',
        ]);       
        $data = new Activity;       
        $data->category_id = $validated['category_id'];
        $data->task_id = $validated['task_id'];
        $data->name = $validated['name'];
        $data->save();
        return redirect()->route('activity.index')->with('success', 'Activity created successfully.');
    }

    public function edit(Activity $activity)
    {
        $tasks = Task::where('status' , 1)->orderBy('id', 'ASC')->get();
        $categorys = Category::where('status' , 1)->orderBy('id', 'ASC')->get();
        return view('practical.master.activities.form', compact('activity','tasks','categorys'));
    }

    public function update(Request $request, Activity $activity)
    {    
        $validated = $request->validate([
        'category_id' => 'required|integer|exists:categories,id',
        'task_id' => 'required|integer|exists:tasks,id',
        'name' => 'required|string|max:255',
        'status' => 'required|in:0,1',
        ]);  

        $activity->update([
            'category_id' => $validated['category_id'],
            'task_id' => $validated['task_id'],
            'task_id' => $validated['task_id'],
            'name' => $validated['name'],
            'status' => $validated['status'],
        ]);     
        return redirect()->route('activity.index')->with('success', 'Activity updated successfully.');
    }

    public function moduleMaping(Request $request, Activity $activity){ 
        // $categories = Category::with('subcategories')->where('status' ,'=' , '1')->get();             
        $url = 'https://trms.karamportals.com/vr/module.php';   
        $response = Http::get($url);  
        $arrayDatas = $response->json();
        $categories = collect($response->json()); 

        return view('practical.master.activities.activity_mapping', compact('activity','categories'));
    }

    public function moduleMapingSave(Request $request, Activity $activity){ 

        Activitymodule::where('activity_id', $activity->id)->delete();

        // $selectedSubcategories = $request->input('subcategories', []);
        // foreach ($selectedSubcategories as $subcategoryId) {
        //     Activitymodule::create([
        //         'activity_id' => $activity->id,
        //         'category_id' => $request->category,
        //         //'category_id' => $request->category[0],
        //         'subcategory_id' => $subcategoryId,
        //     ]);
        // }
        $categoryId = is_array($request->category) ? $request->category[0] : $request->category;
        $selectedSubcategories = $request->input('subcategories', []);
        foreach ($selectedSubcategories as $subcategoryId) {
            Activitymodule::create([
                'activity_id'   => $activity->id,
                'category_id'   => $categoryId,
                'subcategory_id'=> $subcategoryId,
            ]);
        }

        return redirect()->route('activity.index')->with('success', 'Module Mapping assigned to Subcategories successfully');
    }

    public function moduleMapingEdit(Request $request, Activity $activity){              
        $categories = Category::with('subcategories')->where('status' ,'=' , '1')->get();
        $url = 'https://trms.karamportals.com/vr/module.php';   
        $response = Http::get($url);  
        $arrayDatas = $response->json();
        $categories = collect($response->json()); 
        $activityId = $activity->id;
        $selectedSubcategories = Activitymodule::where('activity_id', $activityId)->pluck('subcategory_id')->toArray();
        $sDatas = Activitymodule::select('category_id')->where('activity_id', $activityId)->groupBy('category_id')->get();
        $mdata = [];
        foreach($sDatas as $sData){
            $mdata[] = $sData->category_id;
        }
        $questions = Activity::where('id',$activityId)->first();
        return view('practical.master.activities.activity_mapping_edit', compact('questions','categories', 'selectedSubcategories','activity','mdata'));
    }


    public function filter(Request $request, Task $task){

        $activities = Activity::with('task')->select('activities.*', 'categories.name as category_name')
        ->Join('categories', 'activities.category_id', '=', 'categories.id')
        ->where('activities.task_id', $task->id)
        ->orderBy('activities.task_id', 'ASC')->get(); 
        return view('practical.master.activities.index', compact('activities'));
    }

    public function modulemaster(){ 
        $url = 'https://trms.karamportals.com/vr/module.php';   
        $response = Http::get($url);  
        $categories = collect($response->json());
        return view('practical.master.modulemaster', compact('categories'));
    }

    public function activities($subcategory_id){
        // $activityIds = Activitymodule::where('subcategory_id', $subcategory_id)->pluck('activity_id');

        // $tasks = Task::whereHas('activities', function ($query) use ($activityIds) {
        //         $query->whereIn('id', $activityIds);
        //     })
        //     ->with(['activities' => function ($query) use ($activityIds) {
        //         $query->whereIn('id', $activityIds);
        //     }])
        // ->get();
        

        $url = 'https://trms.karamportals.com/vr/module.php';
        $response = Http::get($url);
        $categories = collect($response->json());

        $module = $categories->pluck('modules') ->flatten(1) ->firstWhere('id', $subcategory_id);
        if ($module) {
            $modulename =  $module['title'];
        }else{
            $modulename = '';
        }
        
        $activityIds = Activitymodule::where('subcategory_id', $subcategory_id)->orderBy('activity_sequence')->pluck('activity_id','id')->toArray();
        $tasks = Task::join('activitymodules', 'activitymodules.task_id', '=', 'tasks.id')
        ->where('activitymodules.subcategory_id', $subcategory_id)
        ->orderBy('activitymodules.task_sequence', 'ASC')
        ->select('tasks.*','activitymodules.subcategory_id')
        ->distinct()
        ->get()
        ->map(function($task) {
            $datasn = Activity::join('activitymodules', 'activitymodules.activity_id', '=', 'activities.id')
            ->where("activitymodules.task_id", $task->id)
            ->where('activitymodules.subcategory_id', $task->subcategory_id)
            ->orderBy("activitymodules.activity_sequence", "ASC")
            ->get();
            $task->activities =  $datasn; 

            return $task;
        });    
        return view('practical.master.activitymodulemap', compact('modulename','tasks'));
    }

    public function updateOrder(Request $request)
    {
        foreach ($request->order as $item) {           
            ActivityModule::where('task_id', $item['id'])
            ->where('subcategory_id', $item['subcategory_id'])
            ->update(['task_sequence' => $item['sequence']]);
        }
        return response()->json(['message' => 'Task order updated successfully.']);
    } 
    

    public function updateOrderActivity(Request $request)
    {            
        foreach ($request->order as $dataitem) {    
            ActivityModule::where('id', $dataitem['id'])->where('task_id', $dataitem['task_id'])->where('subcategory_id', $dataitem['subcategory_id'])->update(['activity_sequence' => $dataitem['activity_sequence'] ]);   
        }      
        return response()->json(['message' => 'Activity order updated successfully.']);
    }
}
