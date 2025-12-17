<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;
use function Laravel\Prompts\error;
use Illuminate\Support\Facades\Storage;

use App\Http\Requests\CreateAgentRequest;
use App\Http\Requests\DeleteAgentRequest;
use App\Http\Requests\UpdateAgentRequest;

class Controller
{
    public function index()
    {
        $agents = Agent::orderByDesc("id")->paginate(10);
        
        return view("index", [
            "agents" => $agents
        ]);
    }
    
    public function search(Request $request)
    {
        $agents = Agent::where("name", "like", "%$request->keyword%")->orWhere("description", "like", "%$request->keyword%")->orderByDesc("id")->paginate(10);
     
        return view("index", [
            "agents" => $agents
        ]);
    }

    public function create(CreateAgentRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile("image")) {
            $file = $request->file("image");
            $filename = time() . $file->getClientOriginalName();

            Storage::putFileAs("images/", $file, $filename);
            $validated["image"] = $filename;
        }
        
        Agent::create($validated);
        
        return redirect(route("index"))->with("success", "Successfully added agent data");
    }
    
    public function update(UpdateAgentRequest $request)
    {
        $validated = $request->validated();
        
        if ($request->hasFile("image")) {
            $oldImage = Agent::where("id", $validated["id"])->value("image");
            Storage::delete("images/".$oldImage);

            $file = $request->file("image");
            $filename = time() . $file->getClientOriginalName();
            
            Storage::putFileAs("images/", $file, $filename);
            $validated["image"] = $filename;
        }
        
        Agent::where("id", $validated["id"])->update($validated);
        
        return redirect(route("index"))->with("success", "Successfully updated agent data");
    }
    
    public function delete(DeleteAgentRequest $request) 
    {
        $validated = $request->validated();
        
        $oldImage = Agent::where("id", $validated["id"])->value("image");
        Storage::delete("images/".$oldImage);
        
        Agent::where("id", $validated["id"])->delete();
        
        return redirect(route("index"))->with("success", "Successfully deleted agent data");
    }
}
