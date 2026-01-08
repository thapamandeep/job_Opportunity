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
        $document -> Title_of_Job  = $data['title'];
        $document -> Discription  = $data['discription'];
        $document -> Experence_Year = $data['experence'];
        $document -> Salary  = $data['salary'];
        $document -> Country  = $data['country'];
        $document -> State  = $data['state'];

      

        $document->save();

        return view('Jobform.form');

    }
}
