<div class="quixnav">
            <div class="quixnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label first" style="color: white;">Main Menu</li>
                    <li><a href="{{route('admin.dashboard')}}" aria-expanded="false"><i class="fas fa-fw fa-desktop"></i><span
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
                    <li><a href="{{ route('criterias.index') }}" aria-expanded="false"><i class="fas fa-fw fa-sticky-note">
                    </i><span class="nav-text" style="margin-left: 15px;">Criteria</span></a>
                    </li>

                    <li><a href="{{ route('questions.index') }}" aria-expanded="false"><i class="fas fa-fw fa-edit">
                    </i><span class="nav-text" style="margin-left: 15px;">Questionnaire</span></a>
                    </li>

                    <li><a href="{{ route('evaluations.index') }}" aria-expanded="false"><i class="fas fa-fw fa-list">
                    </i><span class="nav-text" style="margin-left: 15px;">Evaluation</span></a>
                    </li>

                    <li><a href="{{ route('adds.index') }}" aria-expanded="false"><i class="fas fa-fw fa-folder">
                    </i><span class="nav-text" style="margin-left: 15px;">Evaluation Questionnaire</span></a>
                    </li>

                    <!-- <li><a href="{{ route('restrictions.index') }}" aria-expanded="false"><i class="fas fa-fw fa-times-circle">
                    </i><span class="nav-text" style="margin-left: 15px;">Assigning Evaluation</span></a>
                    </li> -->



                    <li class="nav-label" style="color: white;">People</li>
                    <li><a href="{{ route('faculties.index') }}" aria-expanded="false"><i class="fas fa-fw fa-user-tie">
                    </i><span class="nav-text" style="margin-left: 15px;">Faculty</span></a>
                    </li>
                    <li><a href="{{ route('students.index') }}" aria-expanded="false"><i class="fas fa-fw fa-user-graduate">
                    </i><span class="nav-text" style="margin-left: 15px;">Student</span></a>
                    </li>
                    <li><a href="{{ route('users.index') }}" aria-expanded="false"><i class="fas fa-fw fa-user">
                    </i><span class="nav-text" style="margin-left: 15px;">User</span></a>
                    </li>

                    <li class="nav-label" style="color: white;">Others</li>
                    <li><a href="{{ route('sentiment.index') }}" aria-expanded="false"><i class="fas fa-fw fa-comment">
                    </i><span class="nav-text" style="margin-left: 15px;">Sentiment Term</span></a>
                    </li>
                    <li><a href="{{ route('reports') }}" aria-expanded="false"><i class="fas fa-fw fa-file">
                    </i><span class="nav-text" style="margin-left: 15px;">Report</span></a>
                    </li>
                    <li><a href="{{ route('bin.criteria') }}" aria-expanded="false"><i class="fas fa-fw fa-trash">
                    </i><span class="nav-text" style="margin-left: 15px;">Recycle Bin</span></a>
                    </li>


                    <!-- <li class="nav-label" style="color: white;">Reports</li>
                    <li><a href="" aria-expanded="false"><i class="fas fa-fw fa-user">
                    </i><span class="nav-text" style="margin-left: 15px;">Evaluation Report</span></a>
                    </li> -->

            </div>


        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->