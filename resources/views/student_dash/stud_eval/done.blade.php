@extends('student_dash.stud_home')

@section('content')

<link rel="stylesheet" href="{{ asset('assets1/css/questionnaire.css') }}">

<div class="container-fluid py-4">

<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="txt-title" style="text-align: center; font-weight: bold; font-size: 20px;">Student's Assessment of Faculty Teaching Performance</div>
        <div class="card-header" style="margin-bottom: 20px;">
        </div>
        <div class="gif-header text-center">
            <img src="{{ asset('assets1/img/email-sent.gif') }}" alt="">
        </div>
        <div class="response" style="text-align: center;">
            <h2>Your response has been submitted.</h2>
                <a type="button" class="btn btn-lg btn-rounded btn-outline-info" style="margin-top: 20px;"
                    href="{{ route('studeval.index') }}">
                    <span class="btn-icon-center text-danger"></span>
                    Back to Evaluation
                </a>
        </div>
    </div>
</div>

@endsection



@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/stichoza/google-translate-php/translate.js"></script>

@endsection
