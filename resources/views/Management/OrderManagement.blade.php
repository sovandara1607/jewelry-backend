<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Management</title>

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

            <form action="{{route('order.search')}}" method="GET" ID="Searchbox">
            <button type="submit" ID="Searchbutton"></button>
            <input type="text" name="search"/>
            </form>

            <div class="container-fluid" ID="pink">
                <h3>ORDER MANAGEMENT</h3>
            </div>

            <div class="container-fluid" ID="F_header">
        <h6 align="left">FILTER</h6>
        <form action="{{ route('filter.order') }}" method="GET">
            <div class="dropdown">
                <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Dropdown link</a>
                <button type="submit">Apply</button>
                <ul class="dropdown-menu">
                    <input type="hidden" name="status" id="status">
                    <li><a class="dropdown-item" onclick="document.getElementById('status').value='All';">All</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('status').value='confirmed';">Confirmed</a></li>
                    <li><a class="dropdown-item" onclick="document.getElementById('status').value='processing';">Processing</a></li>
                   
                </ul>
            </div>
    </form>
    </div> 

            <div class="container-fluid" ID="middle" align="center">
            <table ID="P_table">
            <tr>
                <th>ORDER ID</th>
                <th>ORDER TOTAL</th>
                <th>DELIVERY ADDRESS</th>
                <th>DATE CREATED</th>
                <th>STATUS</th>
                <th>DETAILS</th>
            </tr>
            @foreach($vdata as $record)
            <tr>
                <td>{{$record->order_id}}</td>
                <td>{{$record->total_amount}}</td>
                <td>{{$record->delivery_address}}</td>
                <td>{{$record->date_created}}</td>
                <td>{{$record->status}}</td>
                <td><a href="/productOrder/{{$record->order_id}}">View</a></td>
            </tr>
             @endforeach
        </table>
    </div>

    </div>
    </div>
</body>
</html>