@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/eval_quest.css') }}">

<div class="container-fluid py-4">
<div class="d-flex justify-content-end">
<button onclick="printPage()" class="btn btn-md btn-rounded btn-outline-danger" style="margin-bottom: 10px; margin-right: 15px;">Print / PDF</button>
</div>
<div class="col-12 printcontent" style="margin-top: 5px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="header-report" style="margin-bottom: 10px; text-align: center;">
                <div class="logo" style="display: flex; align-items: center;">
                    <!-- Logo on the left side -->
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 100px; height: auto; margin-right: 200px; margin-left: 50px;">
                
                    <div class="title_report">
                    <h5>Student's Assessment of Faculty Teaching Performance</h5>
                    <h6>Report</h6>
                    <h6>SY: {{ $school_yr->school_year }} - {{ $semester->semester }} semester</h6>
                    </div>
                </div>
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
                <div class="card-body" id="bargraph">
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
                            <div class="card-header" id="entry">
                                <h4 class="card-title">Evaluation Entry</h4>
                            </div>
                            <div class="card-body" id="entry">
                                <canvas id="pieChart"></canvas>
                            </div>
                            <hr>
                            <div class="details" style="margin-left: 20px; margin-bottom: 10px;">
                                <h6><a href="{{ route('sublists', ['sy' => $school_yr->school_year, 'sem' => $semester->semester]) }}">Submitted List ({{ $totalSubmitted }})</a></h6>
                                <h6><a href="{{ route('lists', ['sy' => $school_yr->school_year, 'sem' => $semester->semester]) }}">Non-Submitted List ({{ $totalnonSubmitted }})</a></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" id="entry">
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
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>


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
            labels: faculties.map((faculty, index) => faculty + ': ' + means[index].toFixed(2)),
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
            },
            plugins: {
                legend: {
                    display: false
                }
            },
            annotation: {
                annotations: faculties.map((faculty, index) => {
                    return {
                        type: 'line',
                        mode: 'vertical',
                        scaleID: 'x',
                        value: index,
                        borderColor: 'black',
                        borderWidth: 1,
                        label: {
                            content: means[index],
                            enabled: true,
                            position: 'top'
                        }
                    };
                })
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

<script>
    function printPage() {
        // Clone the printcontent div
        var printContent = document.querySelector('.printcontent').cloneNode(true);

        // Create a new div to hold the image of the bar chart
        var chartImageContainer = document.createElement('div');

        // Convert meanFacultyChart to image and append
        convertCanvasToImage('meanFacultyChart', chartImageContainer, 800, 400); // Set the desired width and height

        // Find the container where you want to insert the chart
        var targetContainer = printContent.querySelector('#bargraph');

        // Clear the content of the target container
        targetContainer.innerHTML = '';

        // Append the chart image to the target container
        targetContainer.appendChild(chartImageContainer);

        // Create a new window for printing
        var printWindow = window.open('', '_blank');

        // Set the HTML content of the new window to the modified print content
        printWindow.document.body.innerHTML = `
            <html>
            <head>
                <style>
                    /* Add your print styles here */
                    body {
                        font-size: 20px;
                    }

                    .logo-container {
                        display: block;
                        text-align: center;
                        margin-bottom: 10px;
                    }

                    .logo-container img {
                        width: 100px;
                    }

                    .title_report {
                        margin-left: -120px;
                    }

                    .title_report h5{
                        margin-bottom: -15px;
                    }
                    #entry{
                        display: none;
                    }

                    .details{
                        display: visible !important;
                        font-size: 20px;
                    }
                </style>
            </head>
            <body>${printContent.innerHTML}</body>
            </html>
        `;

        // Print the new window
        printWindow.print();
    }

    function convertCanvasToImage(chartId, container, width, height) {
        var canvas = document.getElementById(chartId);
        var image = new Image();
        image.src = canvas.toDataURL('image/png');
        
        // Set the width and height for the image
        image.width = width;
        image.height = height;

        container.appendChild(image);
    }

</script>

@endsection
