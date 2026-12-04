<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentsController extends Controller
{
    //
    public function store(Request $request)
    {
        // $name = $request->name;
        // $email =$request->email;
        // $topic= $request ->topic;
        // $message=$request->message;
    

        $data =$request-> validate([
            'name'=>'required |string|regex:/^[a-zA-Z\s]+$/|min:5|max:20',
            'email'=>'required|email',
            'topic'=>'required',
            'message'=>'required|max:50',
        ]);
        
        // return $name;
        // return dd($request);
        // return $request->all();
        return view('pages.contact_info',compact('data'));
        
    
    }
}
