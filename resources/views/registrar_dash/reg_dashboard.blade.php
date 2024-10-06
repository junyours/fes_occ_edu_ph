@extends('registrar_dash.reg_home', ['class' => 'g-sidenav-show bg-gray-100'])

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
                            <p class="mb-0 text-secondary">Total of Student Enrolled</p>
                            <a href="{{ route('stud_index') }}"><h4 class="my-1 text-info">{{ $totalStudentEnrolled }}</h4></a>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="fa fa-users"></i></div>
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
                            <a href=""><h4 class="my-1 text-warning">{{ $totalFaculty }}</h4></a>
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
                            <p class="mb-0 text-secondary">Submitted Gradesheet</p>
                            <a href="{{ route('submittedFaculty') }}"><h4 class="my-1 text-success">{{ $totalSubmitted }}</h4></a>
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
                            <p class="mb-0 text-secondary" style="font-size: 14px;">Non-Submitted Gradesheet</p>
                            <a href="{{ route('nonsubmittedFaculty') }}"><h4 class="my-1 text-danger">{{ $totalnonSubmitted }}</h4></a>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto"><i class="fa fa-users-slash"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="chart-container" style="margin-left: 30px; margin-right: 30px;">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Enrolled Students</h4>
                </div>
                <div class="card-body">
                    <canvas id="enrollStuds" width="400" height="205"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Insight</h4>
                </div>
                <div class="card-body">
                    <canvas id="subnon" width="400" height="205"></canvas>
                </div>
            </div>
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
                <a href="{{ route('profile.registrar') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
@endsection


@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Extract data for labels and means
    var program = @json($courses->pluck('program'));
    var student = @json($courses->pluck('student'));

    function getRandomColor() {
        var letters = '0123456789ABCDEF';
        var color = '#';
        for (var i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }

    // Create a bar chart
    var ctx = document.getElementById('enrollStuds').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: program.map((program, index) => program + ': ' + student[index].toFixed(2)),
            datasets: [{
                label: 'Total Average',
                data: student,
                backgroundColor: program.map(entry => getRandomColor()),
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'x',
            scales: {
                y: {
                    beginAtZero: true
                }
            },
        }
    });

    var completedFaculty = <?php echo json_encode($completedFaculty); ?>;
    var totalSubmitted = <?php echo $totalSubmitted; ?>;
    var totalnonSubmitted = <?php echo $totalnonSubmitted; ?>;

    var ctx = document.getElementById('subnon').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Submitted', 'Non-Submitted'],
            datasets: [{
                label: 'Faculty Evaluation',
                data: [totalSubmitted, totalnonSubmitted],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 99, 132, 0.5)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                display: true,
                position: 'bottom'
            }
        }
    });
</script>

@endsection
