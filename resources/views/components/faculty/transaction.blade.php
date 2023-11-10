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
                        @foreach($transactions as $transaction)
                        <div class="col-md-4" style="margin-top: 15px;">
                            <p class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7"><a href="{{ route('transaction.details', ['transactionNum' => $transaction->transaction_number]) }}">NMB-EVAL-{{ $transaction->transaction_number }}</a></p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')

@endsection