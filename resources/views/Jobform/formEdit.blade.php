<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('Css/style.css') }}">
</head>
<body>


    
    <form action="{{ route('updateData', $job->id) }}" method="post">@csrf
    
    @if(Session::has('success_message'))
    <div id="change" ><em > {!! session('success_message') !!}</em></div>
@endif
@if(Session::has('error_message'))
    <div  ><em> {!! session('error_message') !!}</em></div>
@endif


        <div id="borderForm">
      <a href="{{route('dataView')}}"><button id="viewbuton" type="button">Data View</button></a>
      
    <h1 id="title" >Job Opportunity</h1>
    <label id="secTitle">Title of Job:</label>
    <input id="inputBox" type="text" placeholder="Title of job" name="title" value="{{$job->job_title}}"> <br>
      @error('title')
    <div class="error">{{ $message }}</div>
@enderror<br>

      <label id="secTitle">Description:</label>
    <input id="inputBox" type="text" placeholder="enter your description" name="discription" value="{{ $job->description }}"> <br>
      @error('discription')
    <div class="error">{{ $message }}</div>
@enderror<br><br>

      <label id="secTitle">Experince Year:</label>
    <input id="expBox" type="text" placeholder="enter your experence year" name="experence" value="{{$job->experience_year}}"> <br>
      @error('experence')
    <div class="error">{{ $message }}</div>
@enderror<br><br>

  <label id="secTitle">Salary:</label>
    <input id="inputBox" type="text" placeholder="salary of month" name="salary" value="{{ $job->salary }}"> <br>
      @error('salary')
    <div class="error">{{ $message }}</div>
@enderror<br><br>

      <label id="secTitle">Country:</label>
    <input id="inputBox" type="text" placeholder="enter your country" name="country" value="{{ $job->country }}"> <br>
      @error('country')
    <div class="error">{{ $message }}</div>
@enderror<br><br>

      <label id="secTitle">State:</label>
    <input id="inputBox" type="text" placeholder="enter your state" name="state" value="{{ $job->state }}"> <br>
      @error('title')
    <div class="state">{{ $message }}</div>
@enderror<br><br>

    <button id="buton" type="submit">submit</button>
 


    </div>
    </form>
</body>
</html>