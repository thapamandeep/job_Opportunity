<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('Css/style.css') }}">
</head>
<body>

    @if(Session::has('success_message'))
    <div id="change" ><em > {!! session('success_message') !!}</em></div>
@endif
@if(Session::has('error_message'))
    <div  ><em> {!! session('error_message') !!}</em></div>
@endif
    
    
    <form action="{{ route('dataStore',) }}" method="POST">@csrf
        <div id="borderForm">
      
      <a href="{{route('dataView')}}"><button id="viewbuton" type="button">Data View</button></a>
    
      
    <h1 id="title" >Job Opertunity</h1>
    <label id="secTitle">Title of Job:</label>
    <input id="inputBox" type="text" placeholder="Title of job" name="title"> <br>
      @error('title')
    <div class="error">{{ $message }}</div>
@enderror<br>

      <label id="secTitle">Discription:</label>
    <input id="inputBox" type="text" placeholder="enter your description" name="discription"> <br>
      @error('discription')
    <div class="error">{{ $message }}</div>
@enderror<br>

      <label id="secTitle">Experence Year:</label>
    <input id="expBox" type="text" placeholder="enter your experence year" name="experence"> <br>
      @error('experence')
    <div class="error">{{ $message }}</div>
@enderror<br>

  <label id="secTitle">Salary:</label>
    <input id="inputBox" type="text" placeholder="salary of month" name="salary"> <br>
      @error('salary')
    <div class="error">{{ $message }}</div>
@enderror<br>

      <label id="secTitle">Country:</label>
    <input id="inputBox" type="text" placeholder="enter your country" name="country"> <br>
      @error('country')
    <div class="error">{{ $message }}</div>
@enderror<br>

      <label id="secTitle">State:</label>
    <input id="inputBox" type="text" placeholder="enter your state" name="state"> <br>
      @error('state')
    <div class="error">{{ $message }}</div>
@enderror<br>

    <button id="buton" type="submit">submit</button>
      <a href="{{route('createBlogForm')}}"><button id="blogbuton" type="button">Create Blogs</button></a>
 
    </div>
     
    </form>
</body>
</html>