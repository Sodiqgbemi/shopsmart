
@extends("layouts.master")

@section("content")
    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row m-5 ">
            <div class="col-lg-8 m-5">
                <h2 class=" text-center mb-3"><span >Login</span></h2>
                <div class="bg-light p-30 mb-5">
                    
                         <form action="{{ route('action.login') }}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" >Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" />
                                     @error("email")
                                           <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" >Password</label>
                                    <input type="password" class="form-control" id="password" name="password" value="{{ old('email') }}"  />
                                     @error("password")
                                           <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>
                               
                                <button type="submit" class="btn btn-primary w-100">Login</button>
                                <p class="mt-3 text-center">
                                    Not yet a user?
                                    <a href="{{route('register')}}"> Sign up </a>
                                </p>
                            </form>
                    
                </div>
                
            </div>
          
        </div>
    </div>
    <!-- Checkout End -->
@endsection