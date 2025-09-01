@extends("layouts.master")


@section("hero")
    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
               
                    <a class="breadcrumb-item text-dark" href="{{route('myproduct')}}">My products</a>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Detail Start -->
    <div class="container-fluid pb-5">
        <div class="row px-xl-5">

        <div class="col-lg-5 mb-30">
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner bg-light">
                        <div class="carousel-item active">
                            <img class="w-100 h-100" src="/storage/uploads/{{$product->image}}" alt="Image">
                        </div>
                        
                    </div>
                </div>
            </div>






          <div class="col-lg-7 h-auto mb-30">
                <div class="h-100 bg-light p-30">
                <h3 >Details for {{$product->title}}</h3><span></span>
                   
                    <div class="d-flex mb-3">
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star-half-alt"></small>
                            <small class="far fa-star"></small>
                        </div>
                        
                    </div>
    
                    <p class="mb-4"> {{ $product->description }}</p>
                    <div class="d-flex mb-3">
                        <strong class="text-dark mr-3">Category: {{ $product->category->name }}</strong>
                       
                    </div>
                    <div class="d-flex mb-4">
                        <strong class="text-dark mr-3">Posted by: {{ $product->user->name }}</strong>
                       
                    </div>
                    <div class="d-flex mb-3">
                        <strong class="text-dark mr-3">Contact: {{ $product->user->contact }}</strong>
                       
                    </div>

                    <div class="d-flex mb-4">
                        <strong class="text-dark mr-3">Email: {{ $product->user->email }}</strong>
                
                    </div>
                    <div class="d-flex mb-3">
                        <strong class="text-dark mr-3">Price: &#8358 {{ $product->amount }}</strong>
                       
                    </div>
                     
                    <div class="d-flex align-items-center mb-4 pt-2">
                        <div class="input-group quantity mr-3" style="width: 130px;">
                           
                                
                            </div>
                        </div>
                    
                    </div>
                    
                    </div>
                </div>
            </div>



        
          
        </div>
       
    </div>
    <!-- Shop Detail End -->

@endsection

