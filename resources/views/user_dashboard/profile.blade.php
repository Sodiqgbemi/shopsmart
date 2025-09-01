
@extends("layouts.master")

@section("content")
    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row m-5">
            <div class="col-lg-10">
                <h2 class=" text-center mb-3"><span class="bg-success ">Update your profile</span></h2>
                <div class="bg-light p-30 mb-5">
                    <div class="row">
                         <form action="{{ route('/profile') }}" method="post">
                                @csrf
                                
                                 <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" />
                                     @error("name")
                                           <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>
                                 <div class="mb-3">
                                    <label for="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" />
                                     @error("email")
                                           <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                      <label for="contact">Contact</label>
                                    <input type="text" class="form-control" id="contact" name="contact" value="{{ old('contact', auth()->user()->contact) }}">
                                     @error("email")
                                           <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password"   />
                                     @error("password")
                                           <p class="alert alert-warning">
                                            {{ $message }}
                                            </p>
                                    @enderror
                                </div>
                               
                                <button type="submit" class="btn btn-primary w-100">Update</button>
                                <p class="mt-3 text-center">
                                    NOt yet a user?
                                    <a href="{{route('register')}}"> Login </a>
                                </p>
                            </form>
                    </div>
                </div>
                
            </div>
          
        </div>
    </div>
    <!-- Checkout End -->
@endsection