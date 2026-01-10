<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
    public function dataStore(Request $request){
       $data = $request->validate([
            'title'=>'required|string',
            'discription'=>'required|string',
            'experence'=>'required|string',
            'salary'=>'required|string',
            'country'=>'required|string',
            'state'=>'required|string',
        ]);
        
        $document = new Job();
        $document -> job_title  = $data['title'];
        $document -> description  = $data['discription'];
        $document -> experience_year = $data['experence'];
        $document -> salary  = $data['salary'];
        $document -> country  = $data['country'];
        $document -> state  = $data['state'];


        $document->save();
     

        return view('Jobform.form');

    }
}
