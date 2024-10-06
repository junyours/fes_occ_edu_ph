<div class="quixnav">
            <div class="quixnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label first" style="color: white;">Main Menu</li>
                    <li><a href="{{ route('student.dashboard')}}" aria-expanded="false"><i class="fas fa-fw fa-desktop"></i><span
                                class="nav-text" style="margin-left: 15px;">Dashboard</span></a></li>


                    <li class="nav-label" style="color: white;">Evaluation</li>
                    <li><a href="{{ route('studeval.index')}}" aria-expanded="false"><i class="fas fa-fw fa-sticky-note">
                    </i><span class="nav-text" style="margin-left: 15px;">Faculty Evaluation</span></a>
                    </li>

                    <li class="nav-label" style="color: white;">Grade</li>
                    {{-- <li><a href="{{ route('prospectus')}}" aria-expanded="false"><i class="fas fa-fw fa-scroll">
                    </i><span class="nav-text" style="margin-left: 15px;">Prospectus</span></a>
                    </li> --}}
                    <li><a href="{{ route('enrollment_record')}}" aria-expanded="false"><i class="fas fa-fw fa-folder">
                    </i><span class="nav-text" style="margin-left: 15px;">Enrollment Record</span></a>
                    </li>

            </div>


        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->