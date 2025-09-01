@extends("layouts.master")

@section("content")
    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row m-5">
            <div class="col-lg-8">
                <h2 class=" text-center mb-3"><span class="bg-secondary ">Sign Up</span></h2>
                <div class="bg-light p-30 mb-5">
                    
                       <form action="/register" method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="fullname" class="form-label">Fullname</label>
                                    <input type="text" class="form-control" id="fullname" name="name" value="{{ old('name')}}" />
                                    @error("name")
                                    <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>


                                <div class="mb-3">
                                    <label for="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" />
                                     @error("email")
                                           <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" value="{{ old('email') }}"  />
                                     @error("password")
                                           <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="cpassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="cpassword" name="password_confirmation"  />
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Register</button>
                                <p class="mt-3 text-center">
                                    Already a user?
                                    <a href="{{ route('login') }}"> Login </a>
                                </p>
                            </form>
                    
                </div>
                
            </div>
          
        </div>
    </div>
    <!-- Checkout End -->

@endsection