<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    protected $todo;
    public function __construct(Todo $todo){
        $this->todo = $todo;
    }
    /**
     * Summary of store
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request){
        $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'nullable|string',
    ]);
        $todo = $this->todo->createTodo($request->only(['title','content']));
        return response()->json($todo, 201);
    }
    /**
     * Summary of update
     * @param mixed $id
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update($id, Request $request){
        try{
            $todo = $this->todo->updateTodo($id, $request->all());
            return response()->json($todo);
        } catch(ModelNotFoundException $exception){
            return response()->json(["msg"=>$exception->getMessage()], 404);
        }
    }
    /**
     * Summary of get
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function get($id){
        $todo = $this->todo->getTodo($id);
        if ($todo){
            return response()->json($todo);
        } return response()->json(["msg"=>"Todo item not found"],404);
    }
    /**
     * Summary of gets
     * @return \Illuminate\Http\JsonResponse
     */
    public function gets(){
        $todos = $this->todo->getsTodo();
        return response()->json($todos);
    }
    /**
     * Summary of delete
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($id){
        try{
            $this->todo->deleteTodo($id);
            return response()->json(["msg" => "Deleted successfully"], 200);
        } catch (ModelNotFoundException $exception){
            return response()->json(["msg"=>$exception->getMessage()], 404);
        }
    }
}
