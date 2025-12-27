<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Management</title>

    <meta charset="UTF-8">

    <link href="../bootstrap-5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Design.css">
    <script src="../bootstrap-5.3.3/js/bootstrap.bundle.min.js"></script>
</head>


<body>
    <div class="container-fluid" ID="BG">
        @include ('../Navigation_UI/SideBar')
            <div class="container-fluid" ID="right" align="right">
            @include ('../Navigation_UI/Header')
            <form action="{{route('user.search')}}" method="GET" ID="Searchbox">
            <button type="submit" ID="Searchbutton"></button>
            <input type="text" name="search"/>

            </form>
            <div class="container-fluid" ID="pink">
                <h3>ALL USERS</h3>
            </div>
          
    <div class="container-fluid" ID="F_header">
        <h6 align="left">FILTER</h6>
        <form action="{{ route('filter.name') }}" method="GET">
            <div class="dropdown">
              <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Dropdown link</a>
              <button type="submit">Apply</button>
              <ul class="dropdown-menu">
                <input type="hidden" name="name" id="name">
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='All';">All</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='A';">A</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='B';">B</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='C';">C</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='D';">D</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='E';">E</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='F';">F</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='G';">G</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='H';">H</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='I';">I</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='J';">J</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='K';">K</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='L';">L</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='M';">M</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='N';">N</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='O';">O</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='P';">P</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='Q';">Q</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='R';">R</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='S';">S</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='T';">T</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='U';">U</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='V';">V</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='W';">W</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='X';">X</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='Y';">Y</a></li>
                <li><a class="dropdown-item" onclick="document.getElementById('name').value='Z';">Z</a></li>
              </ul>
            </div>
        </form>
    </div>



            <div class="container-fluid" ID="middle" align="center">
                <table ID="P_table">
            <tr>
                <th>USER</th>
                <th>EMAIL</th>
                <th>PHONE NUMBER</th>
            </tr>

            @foreach($vdata as $record)
            <tr>
                <td>{{$record->name}}</td>
                <td>{{$record->email}}</td>
                <td>{{$record->phonenumber}}</td>
            </tr>
             @endforeach
        </table></div>
           
    </div>
    </div>
</body>
</html>

