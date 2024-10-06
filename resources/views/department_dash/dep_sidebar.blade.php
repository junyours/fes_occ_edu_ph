<div class="quixnav">
    <div class="quixnav-scroll">
        <ul class="metismenu" id="menu">
            <li class="nav-label first" style="color: white;">Main Menu</li>
            <li><a href="{{ route('ph.dashboard')}}" aria-expanded="false"><i class="fas fa-fw fa-desktop"></i><span
                        class="nav-text" style="margin-left: 15px;">Dashboard</span></a></li>

            <!-- <li class="nav-label" style="color: white;">Academic</li>
            <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                        class="icon icon-app-store"></i><span class="nav-text">Academic Courses</span></a>
                <ul aria-expanded="false">
                    <li><a href="">Department</a></li>
                    <li><a href="">Course</a></li>
                    <li><a href="">Semester</a></li>
                    <li><a href="">Year Level</a></li>
                    <li><a href="">Section</a></li>
                    <li><a href="">Subject</a></li>
                </ul>
            </li> -->

            <!-- <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                        class="icon icon-chart-bar-33"></i><span class="nav-text">Charts</span></a>
                <ul aria-expanded="false">
                    <li><a href="./chart-flot.html">Flot</a></li>
                    <li><a href="./chart-morris.html">Morris</a></li>
                    <li><a href="./chart-chartjs.html">Chartjs</a></li>
                    <li><a href="./chart-chartist.html">Chartist</a></li>
                    <li><a href="./chart-sparkline.html">Sparkline</a></li>
                    <li><a href="./chart-peity.html">Peity</a></li>
                </ul>
            </li> -->

            <li class="nav-label" style="color: white;">Evaluation</li>
            <li><a href="{{ route('facultyList.faculty')}}" aria-expanded="false"><i class="fas fa-fw fa-folder">
            </i><span class="nav-text" style="margin-left: 15px;">Faculty Evaluation</span></a>
            </li>
            <li class="nav-label" style="color: white;">Record</li>
            {{-- <li><a href="{{ route('subjects')}}" aria-expanded="false"><i class="fas fa-fw fa-chalkboard">
            </i><span class="nav-text" style="margin-left: 15px;">Subject</span></a>
            </li>
            <li><a href="{{ route('curriculum_index') }}" aria-expanded="false"><i class="fas fa-fw fa-thumbtack">
            </i><span class="nav-text" style="margin-left: 15px;">Curriculum</span></a>
            </li> --}}
            <li><a href="{{ route('enrollement')}}" aria-expanded="false"><i class="fas fa-fw fa-file">
            </i><span class="nav-text" style="margin-left: 15px;">Enrollment Record</span></a>
            </li>
            <li class="nav-label" style="color: white;">Grade</li>
            <li><a href="{{ route('fac.list')}}" aria-expanded="false"><i class="fas fa-fw fa-user-tie">
            </i><span class="nav-text" style="margin-left: 15px;">Faculty</span></a>
            </li>
            <li><a href="{{ route('ph.request')}}" aria-expanded="false"><i class="fas fa-fw fa-bullhorn">
            </i><span class="nav-text" style="margin-left: 15px;">Request</span></a>
            </li>
            <li><a href="{{ route('faclistsub')}}" aria-expanded="false"><i class="fas fa-fw fa-scroll">
            </i><span class="nav-text" style="margin-left: 15px;">Submission Report</span></a>
            </li>
            <li class="nav-label" style="color: white;">People</li>
            <li><a href="{{ route('ph.studentlist')}}" aria-expanded="false"><i class="fas fa-fw fa-users">
            </i><span class="nav-text" style="margin-left: 15px;">Student List</span></a>
            </li>
            <li><a href="{{ route('deanlistindex')}}" aria-expanded="false"><i class="fas fa-fw fa-medal">
            </i><span class="nav-text" style="margin-left: 15px;">Dean Lister List</span></a>
            </li>
            <li class="nav-label" style="color: white;">Report</li>
            <li><a href="{{ route('gradesub')}}" aria-expanded="false"><i class="fas fa-fw fa-users">
            </i><span class="nav-text" style="margin-left: 15px;">Grades Submission</span></a>
            </li>
            <!-- <li><a href="userlist" aria-expanded="false"><i class="fas fa-fw fa-user">
            </i><span class="nav-text" style="margin-left: 15px;">User</span></a>
            </li> -->
            <!-- <li class="nav-label" style="color: white;">Other</li>
            <li><a href="school_index" aria-expanded="false"><i class="fas fa-fw fa-calendar">
            </i><span class="nav-text" style="margin-left: 15px;">School Year</span></a>
            </li> -->

    </div>


</div>
        <!--**********************************
            Sidebar end
        ***********************************-->
