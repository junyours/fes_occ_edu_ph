@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">

<div class="container-fluid py-4">

@if(session('success'))
<div class="alert alert-success" id="success-alert">
    {{ session('success') }}
</div>
@endif

<!-- Show error message -->
@if(session('error'))
<div class="alert alert-danger" id="error-alert">
    {{ session('error') }}
</div>
@endif

    <div class="row">
        <div class="col-6" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <div class="card-header pb-0" style="margin-bottom: 20px;">
                    <h6>Manage Sentiment Terms</h6> 
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                <form action="{{ route('sentiment.store') }}" method="POST">
                    @csrf
                    <textarea name="word" id="word" cols="65" rows="5"></textarea>
                    <button type="submit" class="btn btn-primary" id="addBtn">Submit</button>
                </form>
                </div>
            </div>
        </div>
        <div class="col-6" style="margin-top: 10px;">
            <img src="{{asset('assets/images/analysis.jpg')}}" alt="" style="width: 50%; height: 100%; margin-left: 130px;">
        </div>
    </div>
    <div class="row">
        <div class="col-4" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <div class="card-header pb-0" style="margin-bottom: 20px;">
                    <h6>Positive</h6> 
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <table class="table table-hover" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Word</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Operation</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                        @foreach($positive as $good)
                        <tr>
                            <td scope="row" class='text-left text-secondary text-s font-weight-bold' id="word-{{ $good->sentiment_id }}">{{ $good->word }}</td>
                            <td scope="row" class='text-center text-secondary text-s font-weight-bold'>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $good->sentiment_id }}', '2')">- Negative</button>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $good->sentiment_id }}', '0')">= Neutral</button>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-4" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <div class="card-header pb-0" style="margin-bottom: 20px;">
                    <h6>Negative</h6> 
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <table class="table table-hover" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Word</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Operation</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                        @foreach($negative as $bad)
                        <tr>
                            <td scope="row" class='text-left text-secondary text-s font-weight-bold' id="word-{{ $bad->sentiment_id }}">{{ $bad->word }}</td>
                            <td scope="row" class='text-center text-secondary text-s font-weight-bold'>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $bad->sentiment_id }}', '1')">+ Positive</button>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $bad->sentiment_id }}', '0')">= Neutral</button>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-4" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <div class="card-header pb-0" style="margin-bottom: 20px;">
                    <h6>Neutral</h6> 
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <table class="table table-hover" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Word</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Operation</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                        @foreach($neutral as $neut)
                        <tr>
                            <td scope="row" class='text-left text-secondary text-s font-weight-bold' id="word-{{ $neut->sentiment_id }}">{{ $neut->word }}</td>
                            <td scope="row" class='text-center text-secondary text-s font-weight-bold'>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $neut->sentiment_id }}', '1')">+ Positive</button>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $neut->sentiment_id }}', '2')">- Negative</button>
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


@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>

//SUCCESS & ERROR ALERT TO FADEOUT
setTimeout(function () {
    $("#success-alert").fadeOut("slow");
}, 3000);

setTimeout(function () {
    $("#error-alert").fadeOut("slow");
}, 5000);

//RELOAD THE PAGE
function reloadPage() {
    location.reload();
}


function updateSentiment(wordId, sentiment) {
    // Make an asynchronous request to update the sentiment
    $.ajax({
        url: `{{ route('sentiment.update') }}`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            wordId: wordId,
            sentiment: sentiment
        },
        success: function (response) {
            // Update the displayed sentiment on success
            $('#word-' + wordId).text(response.updatedWord);
            location.reload();
        },
        error: function () {
            alert('Error updating sentiment');
        }
    });
}
</script>


@endsection
