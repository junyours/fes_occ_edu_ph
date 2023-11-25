@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/eval_quest.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js">

<div class="container-fluid py-4">

    <div class="col-12" style="margin-top: 5px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="header-report" style="margin-bottom: 10px; text-align: center;">
                <h5>Student's Assessment of Faculty Teaching Performance</h5>
                <h6>Report</h6>
                <h6>SY: {{ $school_yr->school_year }} - {{ $semester->semester }} semester</h6>
                <hr>
            </div>
            <div class="intro-report" style="text-align: justify; text-indent: 50px;">
                <h6>This report presents the consolidated results of the Student Assessment of Faculty Teaching Performance. Through a systematic analysis of student feedback, this document aims to provide a comprehensive overview of faculty teaching effectiveness.</h6>
                <hr>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="card-header">
                    <h4 class="card-title">Overall</h4>
                </div>
                <div class="card-body">
                    <canvas id="meanFacultyChart" width="400" height="200"></canvas>
                    <hr>
                    @if ($highestFaculty)
                    <h6>Heighest: <strong style="font-style: italic;">{{ $highestFaculty->faculty }}</strong></h6>
                    @endif
                    @if ($lowestFaculty)
                    <h6>Lowest: <strong style="font-style: italic; color: red;">{{ $lowestFaculty->faculty }}</strong></h6> 
                    @endif
                    <hr>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Evaluation Entry</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="pieChart"></canvas>
                            </div>
                            <hr>
                            <div style="margin-left: 20px; margin-bottom: 10px;">
                                <h6><a href="{{ route('sublists', ['sy' => $school_yr->school_year, 'sem' => $semester->semester]) }}">Submitted List</a></h6>
                                <h6><a href="{{ route('lists', ['sy' => $school_yr->school_year, 'sem' => $semester->semester]) }}">Non-Submitted List</a></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Enrolled Students</h4>
                            </div>
                            <div class="card-body" style="margin-bottom: 5px;">
                                <canvas id="programChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                            <div class="card">
                                <div class="card-header d-flex justify-content-space-between align-items-center">
                                    <h4 class="card-title" style="margin-left: 50px;">Total Faculty</h4>
                                    <h4 class="card-title" style="margin-right: 50px;">Total Student</h4>
                                </div>
                                <div class="row">
                                    <div class="card-body d-flex justify-content-center align-items-center">
                                        <div class="circle">
                                            <a href="{{ route('fac_list', ['sy' => $school_yr->school_year, 'sem' => $semester->semester]) }}">{{ $totalFaculty }}</a>
                                        </div>
                                    </div>
                                    <div class="card-body d-flex justify-content-center align-items-center">
                                        <div class="circle">
                                            <a href="{{ route('student_list', ['sy' => $school_yr->school_year, 'sem' => $semester->semester]) }}">{{ $totalStudents }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Extract data for labels and means
    var faculties = @json($meanFac->pluck('faculty'));
    var means = @json($meanFac->pluck('Mean'));

    function getRandomColor() {
        var letters = '0123456789ABCDEF';
        var color = '#';
        for (var i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }

    // Create a bar chart
    var ctx = document.getElementById('meanFacultyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: faculties,
            datasets: [{
                label: 'Total Average',
                data: means,
                backgroundColor: faculties.map(entry => getRandomColor()),
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<script>
    var ctx = document.getElementById('pieChart').getContext('2d');

    var data = {
        datasets: [{
            data: [{{ $totalSubmitted }}, {{ $totalnonSubmitted }}],
            backgroundColor: ['green', 'red'],
        }],
        labels: ['Submitted', 'Not Submitted']
    };

    var options = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: 'green'
                }
            },
        }
    };

    var pieChart = new Chart(ctx, {
        type: 'pie',
        data: data,
        options: options
    });
</script>

<script>
    // Extract data for labels and student counts
    var programs = @json($courses->pluck('program'));
    var students = @json($courses->pluck('student'));

    // Create an area chart
    var ctx = document.getElementById('programChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: programs,
            datasets: [{
                label: 'Student Enrolled',
                data: students,
                backgroundColor: programs.map(entry => getRandomColor()),
                borderColor: 'rgba(255, 99, 132, 1)',
                pointStyle: 'rectRot',
                borderWidth: 1,
                fill: false,
                pointRadius: 10
            }]
        },
        options: {
            scales: {
                x: {
                    type: 'category',
                    labels: programs
                },
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

@endsection
