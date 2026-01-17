@extends('layouts.app')
@section('content')
<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">                  
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h4 class="mb-3 mt-1 header-title">Home Page</h4>                          
                        <div class="page-content">
                            <div class="page-container">
                                {{--<div class="row row-cols-xxl-4 row-cols-md-2 row-cols-1">
                                    <div class="col">
                                        <div class="card">
                                            <div class="d-flex card-header justify-content-between align-items-center">
                                                <div>
                                                    <h4 class="header-title">Total Question Written</h4>
                                                </div>
                                                <div class="dropdown">
                                                    <a href="#" class="dropdown-toggle drop-arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-2-fill fs-18"></i>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="card-body pt-0">
                                                <div class="d-flex align-items-end gap-2 justify-content-between">
                                                    <div class="text-end flex-shrink-0">
                                                        <div id="total-orders-chart" data-colors="#ff5b5b,#F6F7FB"></div>
                                                    </div>
                                                    <div class="text-end">
                                                        <h3 class="fw-semibold">{{isset($written)? $written :''}}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card">
                                            <div class="d-flex card-header justify-content-between align-items-center">
                                                <div>
                                                    <h4 class="header-title">Total Practical</h4>
                                                </div>
                                                <div class="dropdown">
                                                    <a href="#" class="dropdown-toggle drop-arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-2-fill fs-18"></i>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="card-body pt-0">
                                                <div class="d-flex align-items-end gap-2 justify-content-between">
                                                    <div class="text-end flex-shrink-0">
                                                        <div class="my-2" data-colors="#ff5b5b,#F6F7FB">Task</div>
                                                    </div>
                                                    <div class="text-end">
                                                        <h3 class="fw-semibold">{{isset($task) ? $task : ''}}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div> 
@endsection
