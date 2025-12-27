<!DOCTYPE html>
<html lang="en">
<head>
    <title>Shop Management</title>

    <meta charset="UTF-8">

    <link href="../bootstrap-5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Design.css">
    <script src="../bootstrap-5.3.3/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container-fluid" ID="BG">
        @include ('../Navigation_UI/SideBar')
            <div class="container-fluid" ID="right" align="right">
            @include ('../Navigation_UI/Header')
            <form action="{{route('shop.search')}}" method="GET" ID="Searchbox">
            <button type="submit" ID="Searchbutton"></button>
            <input type="text" name="search"/>
            </form>

            <div class="container-fluid" ID="pink">
                <h3>ALL SHOPS</h3>
            </div>
                                
    <div class="container-fluid" ID="F_header">
        <h6 align="left">FILTER</h6>
        <form action="{{ route('filter.shop') }}" method="GET">
            <div class="dropdown">
                <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Dropdown link</a>
                <button type="submit">Apply</button>
                <ul class="dropdown-menu">
                    <input type="hidden" name="Sname" id="Sname">
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='All';">All</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='A';">A</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='B';">B</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='C';">C</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='D';">D</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='E';">E</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='F';">F</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='G';">G</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='H';">H</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='I';">I</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='J';">J</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='K';">K</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='L';">L</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='M';">M</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='N';">N</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='O';">O</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='P';">P</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='Q';">Q</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='R';">R</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='S';">S</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='T';">T</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='U';">U</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='V';">V</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='W';">W</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='X';">X</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='Y';">Y</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('Sname').value='Z';">Z</a></li>
                </ul>
            </div>
        </form>
    </div>
            <div class="container-fluid" ID="middle" align="center">
                <table ID="P_table">
            <tr>
                <th>SHOP NAME</th>
                <th>EMAIL</th>
                <th>PHONE NUMBER</th>
                <th>ADDRESS</th>
            </tr>

             @foreach($vdata as $record)
            <tr>
                <td>{{$record->shop_name}}</td>
                <td>{{$record->shop_email}}</td>
                <td>{{$record->shop_phonenumber}}</td>
                <td>{{$record->shop_address}}</td>
            </tr>
             @endforeach
        </table></div>
          
    </div>
    </div>
</body>
</html>