@extends('department_dash.dep_home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
<link href="{{asset('assets/css/card.css')}}" rel="stylesheet">

<!-- row -->
<div class="container-fluid">
    @if($request->isNotEmpty() && $request->first())
    <div class="alert alert-warning alert-dismissible">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <strong>Request Change Grade!</strong> <a href="{{ route('ph.request')}}">Click this.</a>
    </div>
    @endif
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Uploading of Grades</p>
                            <h4 class="my-1 text-info">{{ $start }} to {{ $end }}</h4>
                        </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="fa fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @foreach($evals as $eval)
        @if ($eval->status == 1)
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-danger">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary"><span>| @if ($eval->school_year)
                                {{ $eval->school_year }} - {{ $eval->semester }} Semester
                                @else
                                No evaluation in this school year
                                @endif
                            </span></p>
                            <h4 class="my-1 text-warning">On-going</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto"><i class="fa fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    @endforeach
    @if ($evals->where('status', 1)->isEmpty())
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-danger">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="detail" style="margin-top: 10px;">
                            <p class="mb-0 text-secondary">No Evaluation</p>
                            <h6 class="my-1 text-warning">There is no active evaluation available at the moment.</h6>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto"><i class="fa fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Insight</h4>
                </div>
                <div class="card-body">
                    <canvas id="meanFacultyChart" width="400" height="600"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Submitted vs. Non-Submitted Evaluation</h4>
                </div>
                <div class="card-body">
                    <canvas id="comparisonChart" width="400" height="500"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>


@if($user->pass_stats === 0)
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
                <p>You are required to change your temporary password to secure your account and set your information.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.department') }}"><button type="submit" class="btn btn-danger">Change</button></a>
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
            indexAxis: 'y',
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<script>
    var ctx = document.getElementById('comparisonChart').getContext('2d');
    var comparisonChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($yearLevels); ?>,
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
