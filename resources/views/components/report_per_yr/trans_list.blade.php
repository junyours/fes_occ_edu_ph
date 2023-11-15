@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="analytics card-body px-0 pt-0 pb-2">
                    <div class="card-header" style="justify-content: space-between;">
                        <h6>Transactions List</h6>
                        <p style="font-size: 13px;"><strong>NOTE: </strong>Click the transaction number to view its details.</p>
                    </div>
                    <div class="row">
                        @forelse ($transactions as $transaction)
                            <div class="col-md-4" style="margin-top: 15px;">
                                <p class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">
                                    <a href="{{ route('trans_details', ['transactionNum' => $transaction->transaction_number, 'evaluation' => $transaction->evaluation_id, 'faculty' => $transaction->faculty, 'sub' => $transaction->subject, 'program' => $transaction->program, 'sy' => $transaction->school_year, 'sem' => $transaction->semester]) }}">
                                        {{ $transaction->transaction_number }}
                                    </a>
                                </p>
                                <!-- Add other transaction details here if needed -->
                            </div>
                        @empty
                        <div class="row d-flex align-items-center justify-content-center">
                            <div class="col-md-4" style="margin-top: 10px;">
                                <img src="{{ asset('assets/images/nodata.jpg') }}" alt="No Data" style="width: 100%; height: 100%;">
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')

@endsection