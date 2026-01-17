<!-- ========== Left Sidebar Start ========== -->
    <div class="left-side-menu">
        <div class="h-100" data-simplebar>
            <!-- User box -->
            <div class="user-box text-center">
                <div class="dropdown">
                    <div class="dropdown-menu user-pro-dropdown">
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <i class="fe-user me-1"></i>
                            <span>My Account</span>
                        </a>
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <i class="fe-settings me-1"></i>
                            <span>Settings</span>
                        </a>
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <i class="fe-lock me-1"></i>
                            <span>Lock Screen</span>
                        </a>
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <i class="fe-log-out me-1"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>             
            </div>

            <!--- Sidemenu -->
            <div id="sidebar-menu">
                <ul id="side-menu">            
                    <li>
                        <a href="{{route('home')}}">
                            <i class="mdi mdi-view-dashboard-outline"></i>
                            <span> Dashboard </span>
                        </a>
                    </li>     
                    @if(Auth::user()->hasRole('Admin'))      
                        <li>
                            <a href="#Master" data-bs-toggle="collapse">
                                <i class="mdi mdi-email-outline"></i>
                                <span>Written</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="Master">
                                <ul class="nav-second-level">
                                    <li>
                                        <a href="{{route('label.index')}}">Language</a>
                                    </li>
                                    <li>
                                        <a href="{{route('contract.index')}}">Assessment Contract</a>
                                    </li>
                                    <li>
                                        <a href="{{route('health.index')}}">Health Decalaration</a>
                                    </li>
                                    <li>
                                        <a href="{{route('instruction.index')}}">Instructions</a>
                                    </li> 
                                     <li>
                                        <a href="{{route('times.index')}}">Set Timers</a>
                                    </li>
                                    <li>
                                        <a href="{{route('questionset.index')}}">Question Bank</a>
                                    </li> 
                                    <li>
                                        <a href="{{route('subcategory.index')}}">Question based Module Mapped Count</a>
                                    </li>                                 
                                </ul>                            
                            </div>                        
                        </li>
                        <li>
                            <a href="#Practical" data-bs-toggle="collapse">
                                <i class="mdi mdi-email-outline"></i>
                                <span>Practical</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="Practical">
                                <ul class="nav-second-level">
                                    <li>
                                        <a href="{{route('task.index')}}">Task</a>
                                    </li>  
                                    <li>
                                        <a href="{{route('activity.index')}}">Activity</a>
                                    </li>    
                                    <li>
                                        <a href="{{route('modulemaster')}}">Activity Module Mapped Count</a>
                                    </li>                        
                                </ul>                            
                            </div>                        
                        </li>
                    @endif
                </ul>
            </div>
            <!-- End Sidebar -->
            <div class="clearfix"></div>
        </div>
        <!-- Sidebar -left -->
    </div>
<!-- Left Sidebar End -->