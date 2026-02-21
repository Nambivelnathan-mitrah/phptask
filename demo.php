<!--<!DOCTYPE html>
<html>
  <head>
    <link rel="stylesheet" type="text/css"
             href=
"https://cdn.datatables.net/v/dt/dt-1.10.22/datatables.min.css"/>
    <script type="text/javascript"
                src=
"https://code.jquery.com/jquery-3.6.0.min.js">
    </script>

    <script type="text/javascript"
                src=
"https://cdn.datatables.net/v/dt/dt-1.10.22/datatables.min.js">
    </script>
  </head>
  <body>
    <h2>Datatable Example</h2>
    <table id="datatable" class="display" style="width:100%">
      <thead>
        <tr>
          <th>Name</th>
          <th>Position</th>
          <th>Office</th>
          <th>Age</th>
          <th>Start date</th>
          <th>Salary</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Naruto</td>
          <td>System Architect</td>
          <td>Edinburgh</td>
          <td>61</td>
          <td>2021/04/25</td>
          <td>$320,800</td>
        </tr>
        
          <td>Elric</td>
          <td>System Architect</td>
          <td>Edinburgh</td>
          <td>61</td>
          <td>2021/04/25</td>
          <td>$320,800</td>
        </tr>
        <tr>
          <td>Uzumaki</td>
          <td>Accountant</td>
          <td>Tokyo</td>
          <td>63</td>
          <td>2021/07/25</td>
          <td>$170,750</td>
        </tr>
        <tr>
          <td>Guts</td>
          <td>System Architect</td>
          <td>Edinburgh</td>
          <td>61</td>
          <td>2021/04/25</td>
          <td>$320,800</td>
        </tr>
        <tr>
          <td>Eren</td>
          <td>Accountant</td>
          <td>Tokyo</td>
          <td>63</td>
          <td>2021/07/25</td>
          <td>$170,750</td>
        </tr>
        
      </tbody>
    </table>

    <br />
    <div id="resultID"></div>
    <script>
        $(document).ready(function() {
          $('#datatable').DataTable();
        } );
    </script>
  </body>
</html>


<html>
<head>
    <script src=
"https://code.jquery.com/jquery-3.5.1.js">
    </script>
    <style>
        table {
            margin: 0 auto;
            font-size: large;
            border: 1px solid black;
        }

        h1 {
            text-align: center;
            color: #006600;
            font-size: xx-large;
            font-family: 'Gill Sans', 
                'Gill Sans MT', ' Calibri', 
                'Trebuchet MS', 'sans-serif';
        }

        td {
            background-color: #E4F5D4;
            border: 1px solid black;
        }

        th,
        td {
            font-weight: bold;
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        td {
            font-weight: lighter;
        }
    </style>
</head>

<body>
    <section>
        <h1></h1>
        <table id='table'>
            <tr>
                <th>GFG UserHandle</th>
                <th>Practice Problems</th>
                <th>Coding Score</th>
                <th>GFG Articles</th>
            </tr>

            <script>
                $(document).ready(function () {
                    $.getJSON("gfgdetails.json", 
                            function (data) {
                        var student = '';
                        $.each(data, function (key, value) {
                            student += '<tr>';
                            student += '<td>' + 
                                value.GFGUserName + '</td>';

                            student += '<td>' + 
                                value.NoOfProblems + '</td>';

                            student += '<td>' + 
                                value.TotalScore + '</td>';

                            student += '<td>' + 
                                value.Articles + '</td>';

                            student += '</tr>';
                        });
                        
                        $('#table').append(student);
                    });
                });
            </script>
    </section>
</body>
</html>


<!DOCTYPE html>
<html>
<head>
<title>AJAX</title>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
body{
    font-family: Arial;
    padding:20px;
    background:#f4f4f4;
}

input{
    padding:6px;
    margin:5px;
}

table{
    width:100%;
    border-collapse: collapse;
    background:white;
}

th,td{
    padding:8px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:grey;
    color:white;
}
</style>

</head>
<body>

<h2>User Table</h2>


<input type="text" id="search" placeholder=" Search">


Start Date:
<input type="date" id="startDate">

End Date:
<input type="date" id="endDate">

<button type="submit" id="submit">submit</button>

<br><br>

<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Email</th>
<th>Mobile</th>
<th>City</th>
<th>Date</th>
</tr>
</thead>

<tbody id="tableData">
</tbody>
</table>

<script>

let originalData = [];

$(document).ready(function(){

    $.getJSON("data.json", function(data){
        originalData = data;
        renderTable(data);
    });

        //$('#tableData').DataTable({
       // order: [[0, 'asc'], [1, 'desc']] });

    //  search
    $("#search").on("keyup", filterData);

    // Date filter
   $("#startDate, #endDate").on("change", filterData);

   // $("#submit").on("keyup", filterData);

});


function renderTable(data){

    let rows = "";

    $.each(data, function(i, user){
        rows += `<tr>
            <td>${user.id}</td>
            <td>${user.name}</td>
             <td>${user.age}</td>
            <td>${user.email}</td>
            <td>${user.mobile}</td>
            <td>${user.city}</td>
            <td>${user.date}</td>
        </tr>`;
    });
    
    $("#tableData").html(rows);
}


function filterData(){

    let searchValue = $("#search").val().toLowerCase();
    let startDate = $("#startDate").val();
    let endDate = $("#endDate").val();
 // let submit = $("#submit").val();


    let filtered = originalData.filter(function(user){

        //  search
        let matchSearch =
            user.name.toLowerCase().includes(searchValue) ||
            user.age.includes(searchValue) ||
            user.email.toLowerCase().includes(searchValue) ||
            user.mobile.includes(searchValue) ||
            user.city.toLowerCase().includes(searchValue) ||
            user.id.toString().includes(searchValue);


        // Date filter
        let dateMatch = true;

        if(startDate && user.date < startDate){
            dateMatch = false;
        }

  
        if(startDate && user.date < startDate){
            dateMatch = false;
        }

        if(endDate && user.date > endDate){
            dateMatch = false;
        }

        return matchSearch && dateMatch;

    });

    renderTable(filtered);
}

</script>

------------------------------------------------------>
<?php
/*
$row = [
    "column1" => "Nambivelnadhan",
    "column2" => "9876543210"
];


$username =& $row["column1"];  
$phone    =& $row["column2"];   
?>

<!DOCTYPE html>
<html>
<head>
    <title>Alias Concept Demo</title>
</head>
<body>

<h2> Original Columns</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>column1</th>
        <th>column2</th>
    </tr>
    <tr>
        <td><?php echo $row["column1"]; ?></td>
        <td><?php echo $row["column2"]; ?></td>
    </tr>
</table>

<br><br>

<h2> Rename</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Username</th>
        <th>Phone</th>
    </tr>
    <tr>
        <td><?php echo $username; ?></td>
        <td><?php echo $phone; ?></td>
    </tr>
</table>

<br><br>



</body>
</html>
*/?>

<?php

$username="";
$servername="";
$password="";
$databasename="";


$conn=new mysqli($username,$servername,$password,$databasename);


$conn=mysqli_connect("localhost","root","","softdb")