@extends('student_dash.stud_home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')

<div class="pagetitle">
    <h1>Profile</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item">Users</li>
            <li class="breadcrumb-item active">Profile</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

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

<section class="section profile">
    <div class="row">
        <div class="col-xl-4">
            <div class="card">
                <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/images/avatar/1.png') }}" alt="Default Profile" class="rounded-circle" style="margin-bottom: 10px;">
                    @if($info && $info->evaluation && $info->evaluation->status == 1)
                        <h6>{{ $info->program }} - {{ $info->year_level }}</h6>
                        <h6>Section: {{ $info->section }}</h6>
                    @else
                        <h6>No information</h6>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body pt-3">
                    <!-- Bordered Tabs -->
                    <ul class="nav nav-tabs nav-tabs-bordered">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
                        </li>
                        <li class="nav-item">
                           <button class="nav-link" data-bs-toggle="tab" data-bs-target="#change-password">Change Password</button>
                        </li>
                        <!-- Add other tab buttons here -->
                    </ul>
                    <div class="tab-content pt-2">
                        <div class="tab-pane fade show active profile-overview" id="profile-overview">
                            <h5 class="card-title">Profile Details</h5>
                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Full Name:</div>
                                <div class="col-lg-9 col-md-8">
                                @if(isset($info->stud_firstname))
                                    {{ $info->stud_firstname }}
                                @endif
                                @if(isset($info->stud_middlename))
                                    {{ $info->stud_middlename }}
                                @endif
                                @if(isset($info->stud_lastname))
                                    {{ $info->stud_lastname }}
                                @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Email:</div>
                                <div class="col-lg-9 col-md-8">
                                @if(isset($info->email_add))
                                    {{ $info->email_add }}
                                @endif
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade pt-3" id="change-password">
                            <!-- Change Password Form -->
                            <form method="POST" action="{{ route('profile.changepass') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <label for="current_password" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="current_password" type="password" class="form-control" id="current_password">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="newpassword" type="password" class="form-control" id="newPassword">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="newpassword_confirmation" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="newpassword_confirmation" type="password" class="form-control" id="newpassword_confirmation">
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Change Password</button>
                                </div>
                            </form><!-- End Change Password Form -->

                        </div>

                    </div><!-- End Bordered Tabs -->

                </div>
            </div>

        </div>

        <div class="col-xl-12">
            <div class="card">
            <div class="card-body">
              <h5 class="card-title">Enrolled Subjects</h5>

              <!-- Table with stripped rows -->
              <table class="table table-hover" id="table" style="width: 100%">
                <thead>
                  <tr>
                    <th scope="col" class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">#</th>
                    <th scope="col" class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Subject</th>
                    <th scope="col" class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Instructor</th>
                  </tr>
                </thead>
                <tbody>
                @if ($subs)
                    @foreach ($subs as $row)
                        <tr>
                            <td class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                            <td class='text-left text-secondary text-s font-weight-bold'>
                                {{ $row->subject }}
                            </td>
                            <td class='text-center text-secondary text-s font-weight-bold'>
                                {{ $row->faculty }}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="text-center">No enrolled subjects found.</td>
                    </tr>
                @endif
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
        </div>

        </div>

    </div>
</section>

@endsection

@section('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 1000);

    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);
</script>

@endsection
