@extends('components.layout.home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
<link href="{{asset('assets/css/card.css')}}" rel="stylesheet">
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<!-- row -->
<div class="container-fluid">
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Total of Students</p>
                            <h4 class="my-1 text-info">{{ $totalStudents }}</h4>
                        </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="fa fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-danger">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Total of Faculty</p>
                            <h4 class="my-1 text-warning">{{ $totalFaculty }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto"><i class="fa fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-success">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Submitted Evaluation</p>
                        <a href="{{ route('list') }}"><h4 class="my-1 text-success">{{ $totalSubmitted }}</h4></a>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class="fa fa-book"></i>
                    </div>
                </div>
            </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-warning">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary" style="font-size: 14px;">Non-Submitted Evaluation</p>
                        <a href=""><h4 class="my-1 text-danger">{{ $totalnonSubmitted }}</h4></a>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto"><i class="fa fa-users-slash"></i>
                    </div>
                </div>
            </div>
        </div>
    </div> 
    <!-- /# card -->
</div>
    <!-- /# column -->
</div>
<div class="chart-container" style="margin-left: 30px; margin-right: 30px;">
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Number of Student in each courses Overview</h4>
                </div>
                <div class="card-body">
                    <div id="donut_chart_div" style="width: 100%; height: 400px;"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Number of Student in each courses Overview</h4>
                </div>
                <div class="card-body">
                    <div id="donut_chart_div" style="width: 100%; height: 400px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    google.charts.load('current', { 'packages': ['corechart'] });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable(<?php echo $jsonData; ?>);

        var options = {
            pieHole: 0.4,
            slices: {
                0: { color: 'yellow' },
                1: { color: 'maroon' },
                2: { color: 'blue' },
            }
        };

        var chart = new google.visualization.PieChart(document.getElementById('donut_chart_div'));

        chart.draw(data, options);
    }
</script>
@endsection
