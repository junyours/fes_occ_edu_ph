@extends('registrar_dash.reg_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets1/css/eval.css') }}">


<div class="container-fluid py-4">
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="logo" style="display: flex; align-items: center; justify-content: center;">
                <!-- Logo on the left side -->
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 80px; height: auto; margin-right: 10px;">
                <div style="flex-direction: column;">
                    <h6>OPOL COMMUNITY COLLEGE</h6>
                    <h6 style="margin-left: 10px;">OPOL, MISAMIS ORIENTAL</h6>
                    <h6 style="margin-left: 35px;">Office of Registrar</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="text-align: center;">
            <h5 style="margin-top: 10px;">{{$sem . ' Semester' . ', ' . ' SY: ' . $sy}}</h5>
            <h5 style="margin-top: 10px;">GRADE SHEET</h5>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card_header" style="display: flex;">
                <div class="detail-item" style="display: flex;">
                    <h6>Subject:</h6>
                    <span style="margin-left: 10px; margin-bottom: 5px;"><u>{{$subcode . ' - ' . $subject}}</u></span>
                </div>
            </div>
            <div class="card_header" style="display: flex;">
                <div class="detail-item" style="display: flex;">
                    <h6>Year and Section:</h6>
                    <span style="margin-left: 10px; margin-bottom: 5px;"><u>{{$clcode}}</u></span>
                </div>
            </div>
            <div class="card_header" style="display: flex;">
                <div class="detail-item" style="display: flex;">
                    <h6>Instructor:</h6>
                    <span style="margin-left: 10px; margin-bottom: 5px;"><u>{{$faculty}}</u></span>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
            <div class="card-body">
              <table class="table table-bordered" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th scope="col" class="text-center">#</th>
                    <th scope="col">Student Name</th>
                    <th scope="col">Midterm</th>
                    <th scope="col">Final</th>
                    <th scope="col">Final Grade</th>
                    <th scope="col">Remarks</th>
                  </tr>
                </thead>
                <tbody>
                @foreach($data as $student)
                <tr>
                    <th scope="row" class="text-center">{{ $loop->iteration }}</th>
                    <td>{{ $student->stud_lastname }} {{ $student->stud_firstname }} {{ $student->stud_middlename }}</td>
                    <td style="color: {{ (float)$student->midterm === 0.0 ? 'red' : ((float)$student->midterm < 3.1 ? 'green' : 'red') }}">@if($student->status == 1) {{ number_format((float)$student->midterm, 1) }} @endif</td>
                    <td style="color: {{ (float)$student->final === 0.0 ? 'red' : ((float)$student->final < 3.1 ? 'green' : 'red') }}">@if ($student->final !== null ) {{ number_format((float)$student->final, 1) }} @endif</td>
                    <td style="color: {{ (float)$student->average_grade === 0.0 ? 'red' : ((float)$student->average_grade < 3.1 ? 'green' : 'red') }}">
                        @if ($student->average_grade == 0.0)
                            Dropped
                        @elseif ($student->final !== null )
                            {{ number_format((float)$student->average_grade, 1) }}
                        @endif
                    </td>
                    <td class="{{ $student->passOrFail == 'Passed' ? 'text-success' : 'text-danger' }}">
                        {{ $student->passOrFail }}
                    </td>
                </tr>
                @endforeach
                </tbody>
              </table>
              <div class="d-flex justify-content-end">
                @if(!$data->isEmpty() && $data->first() !== null)
                    @php
                    $sub = $data->every(function ($item) {
                        return $item->deploy == 1;
                    });

                        $not = $data->first()->verify == 0;
                        $deploy = $sub;
                    @endphp

                    @if($not)
                        <button type="button" class="btn btn-primary deploy" id="deployGradesBtn" data-cl-id="{{ $data->first()->cl_id }}" disabled>Grades is not yet verified by the Dean</button>
                    @elseif($deploy)
                        <button type="button" class="btn btn-primary deploy" id="deployGradesBtn" data-cl-id="{{ $data->first()->cl_id }}" disabled>Grade has been deployed</button>
                    @else
                        <button type="button" class="btn btn-primary deploy" id="deployGradesBtn" data-cl-id="{{ $data->first()->cl_id }}">Deploy Grades</button>
                    @endif
                @else
                    <p>No data available</p>
                @endif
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

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $("#deployGradesBtn").click(function () {
        var clId = $(this).data('cl-id');

        $.ajax({
            url: '/deploy-grades', // Replace with your actual route
            method: 'POST',
            data: {
                cl_id: clId,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                //console.log(response);
                // You can handle the response here if needed
                $("#request .alert-success").show().html("Grades deployed successfully!");

                setTimeout(function () {
                    // Redirect to the actual page
                    window.location.href = '/message-deploy';
                }, 1000);
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
                $("#request .alert-danger").show().html("An error occurred");
            }
        });
    });
});

</script>

@endsection
