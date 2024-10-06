@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">

<div class="container-fluid py-4">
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
                <a href="{{ route('profile.guidance') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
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
    <div class="col-12" style="margin-bottom: 10px;">
        <div class="search-bar">
            <input type="search" class="form-control" placeholder="Find sentiment here" name="search" style="width: 25%; border-radius: 20px;">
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
                            <td scope="row" class='text-left text-secondary text-s font-weight-bold' id="word-{{ $good->word }}">{{ $good->word }}</td>
                            <td scope="row" class='text-center text-secondary text-s font-weight-bold'>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $good->word }}', '2')">- Negative</button>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $good->word }}', '0')">= Neutral</button>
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
                            <td scope="row" class='text-left text-secondary text-s font-weight-bold' id="word-{{ $bad->word }}">{{ $bad->word }}</td>
                            <td scope="row" class='text-center text-secondary text-s font-weight-bold'>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $bad->word }}', '1')">+ Positive</button>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $bad->word }}', '0')">= Neutral</button>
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
                            <td scope="row" class='text-left text-secondary text-s font-weight-bold' id="word-{{ $neut->word }}">{{ $neut->word }}</td>
                            <td scope="row" class='text-center text-secondary text-s font-weight-bold'>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $neut->word }}', '1')">+ Positive</button>
                                <button class="btn btn-sm btn-info ml-2" onclick="updateSentiment('{{ $neut->word }}', '2')">- Negative</button>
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


function updateSentiment(word, sentiment) {
    // Make an asynchronous request to update the sentiment
    $.ajax({
        url: `{{ route('sentiment.update') }}`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            wordId: word,
            sentiment: sentiment,
            updateAll: true // Set to true to update all instances
        },
        success: function (response) {
            // Update the displayed sentiment on success
            $('#word-' + word).text(response.updatedWord);
            $(".alert-success").show().html("Sentiment Term updated successfully!");
            location.reload();
        },
        error: function () {
            alert('Error updating sentiment');
        }
    });
}

$(document).ready(function () {
    // Handle the keyup event on the search input
    $('input[name="search"]').keyup(function () {
        var searchText = $(this).val().toLowerCase();

        // Loop through each table and filter rows
        $('.table').each(function () {
            var table = $(this);

            table.find('tbody tr').each(function () {
                var row = $(this);

                // Check if the row contains the search text
                var containsSearchText = row.text().toLowerCase().includes(searchText);

                // Show/hide the row based on the search result
                row.toggle(containsSearchText);
            });
        });
    });
});
</script>


@endsection
