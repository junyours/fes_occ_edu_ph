@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">

<div class="container-fluid py-4">
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="logo" style="display: flex; align-items: center; justify-content: center;">
                <!-- Logo on the left side -->
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 80px; height: auto; margin-right: 10px;">
                <div style="flex-direction: column;">
                    <h6>OPOL COMMUNITY COLLEGE</h6>
                    <h6 style="margin-left: 25px;">Opol, Misamis Oriental</h6>
                    <h6 style="margin-left: 7px;">OFFICE OF THE REGISTRAR</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="text-align: center;">
            <h5 style="margin-top: 10px;">DETAILS OF GRADES SUBMISSION</h5>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>ID Number:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{ $info->faculty_id }}</u></span>
                </div>
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Faculty Name:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{ $info->faculty }}</u></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-bordered" id="table" style="width: 100%">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Subject Code</th>
                            <th scope="col">Subject Name</th>
                            <th scope="col">Section</th>
                            <th scope="col">Status</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($submission as $detail)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{$detail->subject_code}}</td>
                            <td>{{$detail->subject}}</td>
                            <td>{{$detail->class_code}}</td>
                            <td>
                                @if($detail->status == 0)
                                    <span style="color: red;">Not Yet Submitted</span>
                                @elseif($detail->status == 1 && $detail->verify == 0)
                                    <span style="color: blue;">For Verification - Dean</span>
                                @elseif($detail->status == 1 && $detail->verify == 1 && $detail->deploy == 0)
                                    <span style="color: orange;">For Verification - Registrar</span>
                                @elseif($detail->status == 1 && $detail->verify == 1 && $detail->deploy == 1)
                                    <span style="color: green;">Deployed</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>


@endsection

@section('scripts')
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection
