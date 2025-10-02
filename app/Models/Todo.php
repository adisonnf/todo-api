<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class Todo extends Model
{
    protected $table = 'todo';
    protected $fillable = ['title','content'];
/**
 * Summary of createTodo
 * @param array $attributes
 * @return Todo
 */
public function createTodo(array $attributes){
    return self::create([
        'title' => $attributes['title'],
        'content' => $attributes['content'] ?? '',
    ]);
}
    /**
     * Summary of getTodo
     * @param mixed $id
     * @return Todo|null
     */
    public function getTodo(int $id){
        $todo = $this->where("id", $id)->first();
        return $todo;
    }
    /**
     * Summary of getsTodo
     * @return \Illuminate\Database\Eloquent\Collection<int, Todo>
     */
    public function getsTodo(){
        $todos = $this::all();
        return $todos;
    }
    /**
     * Summary of updateTodo
     * @param int $id
     * @param array $attributes
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     * @return mixed
     */
    public function updateTodo(int $id, array $attributes){
        $todo = $this->getTodo($id);
        if($todo == null){
            throw new ModelNotFoundException("Can't find todo");
        }
        $todo->title = $attributes["title"];
        $todo->content = $attributes["content"];
        $todo->save();
        return $todo;
    }
    /**
     * Summary of deleteTodo
     * @param mixed $id
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     * @return bool|null
     */
    public function deleteTodo($id){
        $todo = $this->getTodo($id);
        if($todo == null){
            throw new ModelNotFoundException("Todo item not found");
        } return $todo->delete();
    }
}
