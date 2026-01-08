<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}



tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<link rel="stylesheet" href="{{ asset('Css/style.css') }}">
<body>
   <table>
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Experince year</th>
        <th>salary</th>
        <th>Country</th>
        <th>State</th>
        <th>Edition</th>
    </tr>
    <h1>Data View</h1>
       @foreach($alljobs as $job)
    <tr>
        <td>{{$job->Title_Of_Job}}</td>
        <td>{{$job->Discription}}</td>
        <td>{{$job->Experence_Year}}</td>
        <td>{{$job->Salary}}</td>
        <td>{{$job->Country}}</td>
        <td>{{$job->State}}</td>
        <td><a href="{{route('editData', $job->id)}}"><button>Edit</button></a></td>
    </tr>
    @endforeach
    </table>
</body>
</html>