<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('Css/style.css') }}">
</head>
<body>
    
    <form action="{{ route('dataStore',) }}" method="POST">@csrf
        <div id="borderForm">
      <a href="{{route('dataView')}}"><button id="viewbuton" type="button">Data View</button></a>
     
    <h1 id="title" >Job Opertunity</h1>
    <label id="secTitle">Title of Job:</label>
    <input id="inputBox" type="text" placeholder="Title of job" name="title"> <br><br>

      <label id="secTitle">Discription:</label>
    <input id="inputBox" type="text" placeholder="enter your description" name="discription"> <br><br>

      <label id="secTitle">Experence Year:</label>
    <input id="expBox" type="text" placeholder="enter your experence year" name="experence"> <br><br>

  <label id="secTitle">Salary:</label>
    <input id="inputBox" type="text" placeholder="salary of month" name="salary"> <br><br>

      <label id="secTitle">Country:</label>
    <input id="inputBox" type="text" placeholder="enter your country" name="country"> <br><br>

      <label id="secTitle">State:</label>
    <input id="inputBox" type="text" placeholder="enter your state" name="state"> <br><br>

    <button id="buton" type="submit">submit</button>
    
    </div>
     <a href="{{route('createBlogForm')}}"><button id="viewbuton" type="button">Create Blogs</button></a>
 
    </form>
</body>
</html>