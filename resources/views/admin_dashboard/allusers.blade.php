@extends("layouts.master")


@section("hero")

 <!-- Products Hero Section -->
    <section class="products-hero py-2 bg-secondary text-white">
        <div class="container text-center">
            <div class="row g-4">
                <!-- recipe detail -->
                <div class="col-md-8 offset-md-2">
            <h1 class="display-4 fw-bold mb-3">  Admin Dashboard </h1>
            </div>
            </div>
        </div>
    </section>

@endsection


@section("content")

<!-- Dashboard Form -->
    <section class="py-5 bg-light">
        <div class="container">
            
            <div class="row g-4">
                <!-- recipe detail -->
                <div class="col-md-8 offset-md-2">
                    <div class="card h-100 product-card">
                        <div class="card-header">
                            <!-- User dashboard links -->
                            <x-admin-nav></x-admin-nav>
                        </div>
                        
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 class="card-tittle text-center text-primary py-4">Welcome Back, {{ auth()->user()->name }}
                                        {{ auth()->user()->role }}
                                    </h4>
                                    <h3 class="text-center py-4">
                                        All Users
                                    </h3>
                                </div>
                            </div>
                            <div class="row g-4 pb-5">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Full Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Role</th>
                                            <th scope="col" class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- User 1 -->
                                            <?php $counter = 1 ?>
                                             @foreach( $users as $user)
                                            <tr>
                                            <td> <?php echo $counter++ ?></td>
                                            <td> {{$user->name}}</td>
                                            <td>{{$user->email}}</td>
                                            <td>
                                                {{$user->role}}
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-primary me-1">
                                                <i class="fa fa-eye"></i> View
                                                </button>
                                            </td>
                                            </tr>
                                            @endforeach
                                            <!-- User 2 -->
                                            

                                            <!-- Add more users as needed -->
                                        </tbody>
                                    </table>
                                </div>
                                
                                 
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            
        </div>
    </section>


@endsection