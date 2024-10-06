@extends('components.layout.home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
<link href="{{asset('assets/css/card.css')}}" rel="stylesheet">

<!-- row -->
<div class="container-fluid">
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Total of Students</p>
                            <a href="{{ route('students.index') }}"><h4 class="my-1 text-info">{{ $totalStudents }}</h4></a>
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
                            <a href="{{ route('faculties.index') }}"><h4 class="my-1 text-warning">{{ $totalFaculty }}</h4></a>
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
                        <a href="{{ route('nonSubmitted') }}"><h4 class="my-1 text-danger">{{ $totalnonSubmitted }}</h4></a>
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
@if($evaluations)
<div class="chart-container" style="margin-left: 30px; margin-right: 30px;">
    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Insight</h4>
                </div>
                <div class="card-body">
                    <canvas id="meanFacultyChart" width="400" height="500"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card">
                <div class="card-header" style="background-color: #AFEEEE">
                    <span><i class="fas fa-solid fa-thumbtack"></i></span>
                </div>
                <div class="card-body" style="font-size: 18px; text-align: justify; text-indent: 20px;">
                    <p>In the school year of <strong style="font-style: italic;">{{ $evaluations->school_year }} - {{ $evaluations->semester }} Semester</strong> Student’s Assessment of Faculty Teaching Performance,
                    @if ($highestFaculty)
                    <strong style="font-style: italic; color: green;">{{ $highestFaculty->faculty }}</strong>
                    @endif
                    received the highest recognition for exceptional teaching methods and subject mastery. On the flip side,
                    @if ($lowestFaculty)
                    <strong style="font-style: italic; color: red;">{{ $lowestFaculty->faculty }}</strong>
                    @endif
                    was identified with areas for improvement in teaching strategies. These assessments guide our commitment to ongoing improvement and academic excellence.
                    </p>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Submitted vs. Non-Submitted Evaluation per Course</h4>
                </div>
                <div class="card-body">
                    <canvas id="comparisonChart" width="400" height="205"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Enrolled Students</h4>
                </div>
                <div class="card-body">
                    <canvas id="programChart" width="400" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Total Evaluation Entry</h4>
                </div>
                <div class="card-body">
                    <canvas id="pieChart" height="335"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
</div>
</div>

@if ($user->pass_stats === 0)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var myModal = new bootstrap.Modal(document.getElementById('form'), {
                backdrop: 'static',
                keyboard: false
            });

            myModal.show();
        });
    </script>
@endif

<div class="modal fade" id="form" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="icon-box">
                    <i class="fas fa-lock"></i>
                </div>
                <h4 class="modal-title w-100">Security Purposes</h4>
            </div>
            <div class="modal-body">
                <p>You are required to change your temporary password to secure your account.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.guidance') }}"><button type="submit" class="btn btn-danger">Change</button></a>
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
            labels: faculties.map((faculty, index) => faculty + ': ' + means[index].toFixed(2)),
            datasets: [{
                label: 'Total Average',
                data: means,
                backgroundColor: faculties.map(entry => getRandomColor()),
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            scales: {
                y: {
                    beginAtZero: true
                }
            },
        }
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
    var ctx = document.getElementById('comparisonChart').getContext('2d');
    var comparisonChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($program); ?>,
            datasets: [{
                label: 'Submitted',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                data: <?php echo json_encode($submittedData); ?>
            }, {
                label: 'Non-Submitted',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1,
                data: <?php echo json_encode($nonSubmittedData); ?>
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

@endsection
