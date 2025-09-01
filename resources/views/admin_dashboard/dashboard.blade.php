@extends("layouts.master")

@section("hero")
<section class="products-hero py-5 bg-success text-white">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">  Admin Dashboard </h1>
           
        </div>
    </section>

@endsection


@section("content")
<section class="py-5 bg-light">
        <div class="container">
            
            <div class="row g-4">
                <!-- recipe detail -->
                <div class="col-md-8 offset-md-2">
                    <div class="card h-100 product-card">
                        <div class="card-header">
                            <!-- user dashboard links -->
                           
                            <x-admin-nav> </x-admin-nav>
                        </div>
                        
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                     <h4 class="card-title text-center text-success"> Hello, {{ auth()->user()->name }},  ({{ auth()->user()->role }})  </h4>
                                    <h3 class="text-center py-4">
                                        Site Statistics
                                    </h3>
                                </div>
                            </div>
                            <div class="row g-4 pb-5">
    
                                <!-- User Count -->
                                <div class="col-md-4">
                                    <div class="card stat-card p-4">
                                        <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fa fa-check stat-icon"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">Users </h5>
                                            <h3 class="mb-0">3</h3>
                                        </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recipe Count -->
                                <div class="col-md-4">
                                <div class="card stat-card p-4">
                                    <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fa-solid fa-bowl-food stat-icon"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Products </h5>
                                        <h3 class="mb-0">8</h3>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            
                                <!-- Category Count -->
                                <div class="col-md-4">
                                <div class="card stat-card p-4">
                                    <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fa-solid fa-eye-slash stat-icon"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Inactive</h5>
                                        <h3 class="mb-0">5</h3>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            
        </div>
    </section>

@endsection