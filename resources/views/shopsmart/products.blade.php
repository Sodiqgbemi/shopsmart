@extends("layouts.master")

@section("content")
    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row m-5">
            <div class="col-lg-10">
                <h2 class=" text-center mb-3"><span class="bg-secondary ">Sign Up</span></h2>
                <div class="bg-light p-30 mb-5">
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label>First Name</label>
                            <input class="form-control" type="text" placeholder="John">
                        </div>
                        <div class="col-md-8 form-group">
                            <label>Last Name</label>
                            <input class="form-control" type="text" placeholder="Doe">
                        </div>
                        <div class="col-md-8 form-group">
                            <label>E-mail</label>
                            <input class="form-control" type="text" placeholder="example@email.com">
                        </div>
                        <div class="col-md-8 form-group">
                            <label>Mobile No</label>
                            <input class="form-control" type="text" placeholder="+123 456 789">
                        </div>
                          <div class="col-md-8 form-group">
                            <label>Password</label>
                            <input class="form-control" type="text" placeholder="+123 456 789">
                        </div>
                          <div class="col-md-8 form-group">
                            <label>Confirm Paasword</label>
                            <input class="form-control" type="text" placeholder="+123 456 789">
                        </div>
                      
                        <div class="col-md-12">
                           <div class="input-group-append">
                                    <button class="btn btn-primary">Sign Up</button>
                                </div>
                        </div>
                    </div>
                </div>
                
            </div>
          
        </div>
    </div>
    <!-- Checkout End -->

@endsection