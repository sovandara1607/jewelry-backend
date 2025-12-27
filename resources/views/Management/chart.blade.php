<html>
    <head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="../bootstrap-5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../Design.css">
    <script src="../bootstrap-5.3.3/js/bootstrap.bundle.min.js"></script>
</head>
@stack('scripts')
<body>
<div class="container"><canvas id="myChart"></canvas></div>
</body>

<script>
const data = {
    labels: @json($data->map(fn ($data) => $data->date)),
    datasets: [{
        label: 'Order Statistics',
        backgroundColor: 'rgba(70, 17, 218, 0.3)',
        borderColor: 'rgb(113, 40, 248)',
        data: @json($data->map(fn ($data) => $data->orders)),
    }]
};
const config = {
    type: 'bar',
    data: data
};
const myChart = new Chart(
    document.getElementById('myChart'),
    config
);
</script>
</html>