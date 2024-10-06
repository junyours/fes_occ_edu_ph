@extends('registrar_dash.reg_home')

@section('content')

<link rel="stylesheet" href="{{ asset('assets1/css/questionnaire.css') }}">

<div class="container-fluid py-4">

<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="txt-title" style="text-align: center; font-weight: bold; font-size: 20px;">Student Grades</div>

        <div class="gif-header text-center">
            <img src="{{ asset('assets1/img/email-sent.gif') }}" alt="">
        </div>
        <div class="response" style="text-align: center;">
            <h2>Grades have been deployed.</h2>
                <a type="button" class="btn btn-lg btn-rounded btn-outline-info" style="margin-top: 20px;"
                    href="{{ route('fac_list_sub', ['faculty' => Session::get('selected_faculty'), 'schoolYr' => Session::get('selected_sy'), 'sems' => Session::get('selected_sem')]) }}">
                    <span class="btn-icon-center text-danger"></span>
                    Back to Faculty's Subject List
                </a>
        </div>
    </div>
</div>
</div>
</div>
</div>
</div>

@endsection



@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/stichoza/google-translate-php/translate.js"></script>

@endsection
