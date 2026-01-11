<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Blog;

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
            'job_title' => $request['title'],
            'description' => $request['discription'],
            'experience_year' => $request['experence'],
            'salary' => $request['salary'],
            'country' => $request['country'],
            'state' => $request['state'],
        ]);


      $alljobs = Job::all();
        
        return view('Jobform.formDataview', compact('alljobs'));
    }

    // for delete data
    public function dataDelete(Job $job){
        $job->delete();
        $alljobs = Job::all();
        return redirect()->route('dataView', compact('alljobs'));
    }

    // for blogs
    public function blogs(){

    return view('file.blogs');
    }
}
