<!DOCTYPE html>
<html lang="en">
<head>
    <title>DASHBOARD</title>

    <meta charset="UTF-8">
   
    <link href="../bootstrap-5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Design.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../bootstrap-5.3.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
</head>

<body>
<div class="container-fluid" ID="BG">
    @include ('../Navigation_UI/SideBar')
    <div class="container"  align="left">
        <div class="container" ID="blank"></div>
         <hr>
         <h1 align="left">DASHBOARD</h1>
         <h5>ORDER STATISTICS</h5>
         <div class="container" ID="Dash">
          <div class="col-6"><div class="container"><canvas id="myChart"></canvas></div></div>
          <div class="col-6" ID="DashCol">
          <h5>THIS WEEK</h5>
          <hr>
          <p>Number of Orders : {{$v_orders[0]->c_orders}} orders</p>
          
          <hr>
          </div>
        </div>
         <hr>
         <h5>SHOPS' STATISTICS</h5>
         <div class="container" ID="Dash">
          <div class="col-6"><canvas id="myChartShop"></canvas></div>
         <div class="col-6" ID="DashCol">
          <h5>THIS WEEK</h5>
          <hr>
          <p>Shops available : {{$v_shops[0]->c_shops}} shops</p>
         
          <hr>     
         </div>
         </div>
         <hr>
         <h5>PRODUCTS' STATISTICS</h5>
         <div class="container" ID="Dash">
          <div class="col-6" ID="DashCol"><canvas id="myChartProduct"></canvas></div>
          <div class="col-6" ID="DashCol">
          <h5>THIS WEEK</h5>
          <hr>
          <p>Products available : {{$v_products[0]->c_products}}</p>
          
          <hr>     
          </div>
         </div>
         <hr>
</div>

</body>
</html>
@stack('scripts')
<script>
data = {
    labels: @json($dataOrder->map(fn ($dataOrder) => $dataOrder->date)),
    datasets: [{
        label: 'Recent Order Statistics',
        backgroundColor: 'rgba(247, 213, 121, 0.94)',
        borderColor: 'rgb(252, 194, 87)',
        data: @json($dataOrder->map(fn ($dataOrder) => $dataOrder->orders)),
    }]
};
config = {
    type: 'bar',
    data: data
};
myChart = new Chart(
    document.getElementById('myChart'),
    config
);
</script>

@stack('scripts')
<script>
const S = {
    labels: @json($dataShop->map(fn ($dataShop) => $dataShop->date)),
    datasets: [{
    label: 'Recent Shop Statistics',
    backgroundColor: 'rgba(247, 192, 121, 0.94)',
    borderColor: 'rgb(252, 194, 87)',
    data: @json($dataShop->map(fn ($dataShop) => $dataShop->shops)),
    }]
};
config = {
    type: 'bar',
    data: S
};
myChartS = new Chart(
    document.getElementById('myChartShop'),
    config
);
</script>

<script>
const P = {
    labels: @json($dataProduct->map(fn ($dataProduct) => $dataProduct->date)),
    datasets: [{
      label: 'Recent Product Statistics',
      backgroundColor: 'rgba(233, 137, 11, 0.94)',
      borderColor: 'rgb(252, 194, 87)',
      data: @json($dataProduct->map(fn ($dataProduct) => $dataProduct->product)),
    }]
};
config = {
    type: 'bar',
    data: P
};
myChartP = new Chart(
    document.getElementById('myChartProduct'),
    config
);
</script>



