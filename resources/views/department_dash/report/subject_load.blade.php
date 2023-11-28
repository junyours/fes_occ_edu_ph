@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">


<div class="container-fluid py-4">
    <div class="card">
            <div class="card-body">
              <h5 class="card-title">Subject List (SY: {{ $sy }} - {{ $sem }} Semester)</h5>
              <!-- Table with stripped rows -->
              <table class="table table-hover" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th scope="col" class="text-center">#</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($subjects as $subject)
                <tr>
                    <th scope="row" class="text-center">{{ $loop->iteration }}</th>
                    <td>{{ $subject->subject }}</td>
                    <td>
                    <a type="button" class="btn btn-sm btn-rounded btn-outline-danger"
                        href="{{ route('subject_report', ['facultyName' => $subject->faculty, 'subjectName' => $subject->subject, 'program' => $subject->program, 'sy' => $subject->school_year, 'sem' => $subject->semester]) }}">
                        <span class="btn-icon-center text-danger"></span>
                        Result
                    </a>
                    </td>
                </tr>
                @endforeach
                </tbody>
              </table>
              <!-- End Table with stripped rows -->
            </div>
          </div>
          <div class="row">
          <div class="col-md-6" style="margin-top: 5px;">
            <div class="card">
                <div class="card-header pb-0" style="margin-bottom: 20px;">
                    <h6>Mean Per Subject</h6>
                </div>
                <div class="card-body">
                    <canvas id="donutChart" width="400" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6" style="margin-top: 5px;">
            <div class="card">
                <div class="card-header pb-0" style="margin-bottom: 10px;">
                    <h6>Subject Tabulation</h6>
                </div>
                <div class="card-body">
                        <div class="table card-body px-0 pt-0 pb-2">
                            <div class="mean-table">
                                <table class="table table-bordered" style="margin-top: 20px;">
                                    <thead>
                                        <tr class="table-secondary">
                                            <th class="text-center" scope="col">Subject</th>
                                            <th class="text-center" scope="col">Mean</th>
                                            <th class="text-center" scope="col">Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($meanPerSub as $subject)
                                            <tr>
                                                <td class="table-info" style="font-weight: bold;">{{ $subject->subject }}</td>
                                                <td class="text-center" style="font-weight: bold;">
                                                    {{ number_format($subject->Mean, 2) }}
                                                </td>
                                                <td class="text-center" style="font-weight: bold;">
                                                @if ($subject->Mean >= 4.21 && $subject->Mean <= 5.00)
                                                    This subject is excelling brilliantly!
                                                @elseif ($subject->Mean >= 3.41 && $subject->Mean <= 4.20)
                                                    This subject is performing very well!
                                                @elseif ($subject->Mean >= 2.61 && $subject->Mean <= 3.40)
                                                    This subject is doing a good job!
                                                @elseif ($subject->Mean >= 1.81 && $subject->Mean <= 2.60)
                                                    This subject is showing improvement!
                                                @elseif ($subject->Mean >= 1.00 && $subject->Mean <= 1.80)
                                                    This subject has areas for improvement, keep working!
                                                @else
                                                    Invalid Range
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="2" class="table-info" style="font-weight: bold; color: red;">OverAll Average</td>
                                        <td class="text-center" style="font-weight: bold; color: green;">
                                            {{ number_format($overall, 2) }}%
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                </div>
            </div>
        </div>
        </div>
          </div>
</div>

@endsection

@section('scripts')
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
  //DATA TABLE
$(document).ready(function () {
    $('#table').DataTable({
        "language": {
            "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Extract data for labels and means
        var subjects = @json($meanPerSub->pluck('subject')->toArray());
        var means = @json($meanPerSub->pluck('Mean')->toArray());

        // Function to generate random RGBA color
        function randomColor() {
            var o = Math.round,
                r = Math.random,
                s = 255;
            return 'rgba(' + o(r() * s) + ',' + o(r() * s) + ',' + o(r() * s) + ', 0.6)';
        }

        // Generate random gradient colors
        var backgroundColors = subjects.map(function () {
            return randomColor();
        });

        // Generate random hover gradient colors
        var hoverBackgroundColors = subjects.map(function (color) {
            // Darken the color for hover effect
            return color.replace('0.6', '0.8');
        });

        // Create a donut chart
        var ctx = document.getElementById('donutChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: subjects,
                datasets: [{
                    data: means,
                    backgroundColor: backgroundColors,
                    hoverBackgroundColor: hoverBackgroundColors,
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                    },
                },
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
            }
        });
    });
</script>


@endsection