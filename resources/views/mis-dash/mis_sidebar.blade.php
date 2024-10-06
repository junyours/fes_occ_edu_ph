<div class="quixnav">
            <div class="quixnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label first" style="color: white;">Main Menu</li>
                    <li><a href="{{ route('mis.dashboard') }}" aria-expanded="false"><i class="fas fa-fw fa-desktop"></i><span
                        class="nav-text" style="margin-left: 15px;">Dashboard</span></a>
                    </li>

                    <li class="nav-label" style="color: white;">People</li>
                    <!-- Student -->
                    <li><a href="{{ route('mis_student') }}" aria-expanded="false"><i class="fas fa-user-graduate">
                    </i><span class="nav-text" style="margin-left: 15px;">Student</span></a>
                    </li>
                    <li><a href="{{ route('mis_faculty') }}" aria-expanded="false"><i class="fas fa-user-tie">
                    </i><span class="nav-text" style="margin-left: 15px;">Faculty</span></a>
                    </li>

                    <li class="nav-label" style="color: white;">User</li>
                    <li><a href="{{ route('users.index') }}" aria-expanded="false"><i class="fas fa-users fa-folder">
                    </i><span class="nav-text" style="margin-left: 15px;">User</span></a>
                    </li>

                    <li class="nav-label" style="color: white;">Other</li>
                    <li><a href="{{ route('bin.criteria') }}" aria-expanded="false"><i class="fas fa-fw fa-trash">
                    </i><span class="nav-text" style="margin-left: 15px;">Recycle Bin</span></a>
                    </li>

            </div>


        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->
