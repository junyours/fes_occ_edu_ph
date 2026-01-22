<div class="quixnav">
            <div class="quixnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label first" style="color: white;">Main Menu</li>
                    <li><a href="{{ route('reg.dashboard') }}" aria-expanded="false"><i class="fas fa-fw fa-desktop"></i><span
                        class="nav-text" style="margin-left: 15px;">Dashboard</span></a>
                    </li>

                    <li class="nav-label" style="color: white;">Upload</li>
                    <li><a href="{{ route('reg_index') }}" aria-expanded="false"><i class="fas fa-fw fa-calendar">
                    </i><span class="nav-text" style="margin-left: 15px;">School Year</span></a>
                    </li>
                    <li class="nav-label" style="color: white;">Grade</li>
                    <li><a href="{{ route('reg.index') }}" aria-expanded="false"><i class="fas fa-fw fa-file-excel">
                    </i><span class="nav-text" style="margin-left: 15px;">Grade</span></a>
                    </li>
                    <li><a href="{{ route('listofenrolled') }}" aria-expanded="false"><i class="fas fa-fw fa-folder">
                    </i><span class="nav-text" style="margin-left: 15px;">Enrollment Record</span></a>
                    </li>
                    <li><a href="{{ route('promotional') }}" aria-expanded="false"><i class="fas fa-fw fa-file">
                    </i><span class="nav-text" style="margin-left: 15px;">Promotional Report</span></a>
                    </li>

                    <li><a href="{{ route('studList') }}" aria-expanded="false"><i class="fas fa-fw fa-folder">
                    </i><span class="nav-text" style="margin-left: 15px;">Student Record</span></a>
                    </li>

                    <li class="nav-label" style="color: white;">Request</li>
                    <li><a href="{{ route('change_grade') }}" aria-expanded="false"><i class="fas fa-fw fa-bullhorn">
                    </i><span class="nav-text" style="margin-left: 15px;">Change Grade</span></a>
                    </li>
                    <li class="nav-label" style="color: white;">People</li>
                    <li><a href="{{ route('stud_index') }}" aria-expanded="false"><i class="fas fa-fw fa-users">
                    </i><span class="nav-text" style="margin-left: 15px;">Enrolled Student</span></a>
                    </li>
                    <li><a href="{{ route('deanlistindexes') }}" aria-expanded="false"><i class="fas fa-fw fa-medal">
                    </i><span class="nav-text" style="margin-left: 15px;">Dean Lists</span></a>
                    </li>
                    <li class="nav-label" style="color: white;">Other</li>
                    {{-- <li><a href="{{ route('reg.faclistsub') }}" aria-expanded="false"><i class="fas fa-fw fa-scroll">
                    </i><span class="nav-text" style="margin-left: 15px;">Submission Grade Report</span></a>
                    </li> --}}
                    <li><a href="{{ route('gradesubs') }}" aria-expanded="false"><i class="fas fa-fw fa-scroll">
                    </i><span class="nav-text" style="margin-left: 15px;">Submission Grade Report</span></a>
                    </li>
                    <li><a href="{{ route('gbincriteria') }}" aria-expanded="false"><i class="fas fa-fw fa-trash">
                    </i><span class="nav-text" style="margin-left: 15px;">Recycle Bin</span></a>
                    </li>

            </div>


        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->
