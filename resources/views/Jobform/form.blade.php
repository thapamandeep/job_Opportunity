<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('Css/style.css') }}">
</head>
<body>
    
    <form action="{{ route('dataStore',) }}" method="post">@csrf
        <div id="borderForm">
      <a href="{{route('dataView')}}"><button id="viewbuton" type="button">Data View</button></a>
    <h1 id="title" >Job Opertunity</h1>
    <label id="secTitle">Title of Job:</label>
    <input id="inputBox" type="text" placeholder="Title of job" > <br><br>

      <label id="secTitle">Discription:</label>
    <input id="inputBox" type="text" placeholder="enter your description"> <br><br>

      <label id="secTitle">Experence Year:</label>
    <input id="expBox" type="text" placeholder="enter your experence year"> <br><br>

  <label id="secTitle">Salary:</label>
    <input id="inputBox" type="text" placeholder="salary of month"> <br><br>

      <label id="secTitle">Country:</label>
    <input id="inputBox" type="text" placeholder="enter your country"> <br><br>

      <label id="secTitle">State:</label>
    <input id="inputBox" type="text" placeholder="enter your state"> <br><br>

    <button id="buton" type="submit">submit</button>
 


    </div>
    </form>
</body>
</html>