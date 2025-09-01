
@extends("layouts.master")

@section("content")
    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row m-5">
            <div class="col-lg-10">
                <h2 class=" text-center mb-3"><span class="bg-success ">Login</span></h2>
                <div class="bg-light p-30 mb-5">
                    <div class="row">

                        @section('content')
                        <div class="container">
                            <h2>Edit Profile</h2>

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form method="POST" action="{{ route('profile.update') }}">
                                 @method('patch')
                                @csrf
                              

                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="name" value="{{ $user->name }}" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Contact</label>
                                    <input type="text" name="contact" value="{{ $user->contact }}" class="form-control">
                                </div>

                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </form>
                        </div>
                        @endsection












                    </div>
                </div>
                
            </div>
          
        </div>
    </div>
    <!-- Checkout End -->
@endsection