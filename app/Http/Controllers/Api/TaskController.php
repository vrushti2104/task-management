<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tasks;
use App\Http\Requests\StoreTaskRequest;
class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Tasks::latest('created_at')->withTrashed()->paginate(5));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $task = Tasks::create([
            ...$request->validated(),
            'status' => $request->status ?? 'todo'
        ]);

        return response()->json([
            'message' => 'Task Created',
            'data' =>  $task
        ],201);
    }

    public function isValidTransition($old , $new)
    {
        return match($old){
            'todo' => $new == 'in_progress',
            'in_progress' => $new == 'done',
            'done' => false,
        };
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Tasks::findOrFail($id);
        if( $request->has('status') ){
            if(! $this->isValidTransition( $task->status, $request->input('status'))){
                {
                    return response()->json([
                        'error' => 'Invalid Status.'
    
                    ]);
                }
            }
        }
        $task->update($request->all());

         return response()->json([
            'message' => 'Task Updated',
            'data' =>  $task
        ]);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $task = Tasks::findOrFail($id);
          $task->delete();

          return response()->json([
            'message' => 'Task Deleted'
          ]);
    }

    public function recover(string $id)
    {
         $task = Tasks::withTrashed()->findOrFail($id)->restore();

         return response()->json([
            'message' => 'Task Recoverd'
         ]);
    }
}
