<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('Css/style.css') }}">
    <style>
        .error{
            color: red;
        }
    </style>
</head>
<body>
    @if(Session::has('success_message'))
    <div id="change" ><em > {!! session('success_message') !!}</em></div>
@endif
@if(Session::has('error_message'))
    <div  ><em> {!! session('error_message') !!}</em></div>
@endif
    
    <form action="{{route('blog-store')}}" enctype="multipart/form-data" method="POST">@csrf
        <div id="borderForm">
     
    <h1 id="title" >Blogs</h1>
    <label id="secTitle">Title of Blogs:</label>
    <input id="inputBox" type="text" placeholder="Title of blogs" name="title"> <br>

     @error('title')
    <div class="error">{{ $message }}</div>
@enderror<br><br>


      <label id="secTitle">Description:</label>
    <input id="inputBox" type="text" placeholder="enter your description" name="description"> <br>

     @error('description')
    <div class="error">{{ $message }}</div>
@enderror<br><br>


      <label id="secTitle">Image</label>
    <input id="expBox" type="file" placeholder="enter your experence year" name="image"> <br>

     @error('image')
    <div class="error">{{ $message }}</div>
@enderror<br><br>


       <label id="secTitle">Status</label>
  <select name="status" id="status" style="margin: 20px;">
    <option value="">Select Status</option>
    <option value="active">Active</option>
    <option value="inActive">Inactive</option>
  </select>
<br>

 @error('status')
    <div class="error">{{ $message }}</div>
@enderror<br><br>


    <button id="buton" type="submit">submit</button>
 


    </div>
    </form>
</body>
</html>