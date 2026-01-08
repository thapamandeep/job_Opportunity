<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class SiteController extends Controller
{

    // for form view
    public function formView(){

        return view('Jobform.form');
    }

    // for data view
    public function dataView(){
        $alljobs = job::all();

        return view('Jobform.formDataview', compact('alljobs'));
    }

    // for data update

    // for data edit
    public function dataEdit(Job $job){
        
        return view('Jobform.formEdit', compact('job'));
    }
    // for data update
    public function dataUpdate(Job $job, Request $request){
        $job->update([
            'Title_Of_Job' => $request['title'],
            'Dscription' => $request['discription'],
            'Experence_Year' => $request['experence'],
            'salary' => $request['salary'],
            'Country' => $request['country'],
            'State' => $request['state'],
        ]);


      $alljobs = Job::all();
        
        return view('Jobform.formDataview', compact('alljobs'));
    }
}
