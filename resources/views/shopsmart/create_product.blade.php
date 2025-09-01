@extends("layouts.master")

@section("content")
    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row m-5 ">
    <div class="col-lg-10 m-5">
                 @if(session('success'))
                     <x-alert type="success" message="{{session('success')}}"></x-alert>
                @endif
            <form action="{{route('product.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                  <label for="">Title</label>
                <input type="text" name="title" id="" class="form-control my-3" placeholder="Product Title" value="{{old('title')}}">

                    @error("title")
                            <p class="alert alert-warning my-3">
                                {{$message}}
                            </p>
                    @enderror

                        <label for="">Price</label>
                     <input type="number" name="amount" id=""
                 class="form-control my-3" placeholder="Amount" value="{{old('amount')}}">

                    @error("amount")
                            <p class="alert alert-warning my-3">
                                {{$message}}
                            </p>
                    @enderror

                  <div class="mb-3">
                    <label for="">Product Cover Image</label>
                      <input type="file" name="cover" id="cover"
                 class="form-control my-3"  >

                    @error("cover")
                            <p class="alert alert-warning my-3">
                                {{$message}}
                            </p>
                    @enderror
                  </div>

                   <div class="mb-3">
                      <label for="">Category</label><br><br>
                    <select name="category" id="category" class="form-select">
                        <option value="">Select Category</option>
                        @foreach ($cats as $ca)
                                <option value="{{$ca->id}}">{{ $ca->name }}


                                </option>
                        @endforeach
                    </select>
                    </div>
                  <label for="">Description of product</label>
                <textarea name="desc" id="desc" class="form-control my-3" 
                placeholder="Product description">{{old('desc')}}</textarea>
                    @error("desc")
                            <p class="alert alert-warning my-3">
                                {{$message}}
                            </p>
                    @enderror


                     <div class="mb-3">
                           <button class="btn btn-primary">Add Product</button>
                     </div>

            </form>
    </div>
</div>
    </div>
    <!-- Checkout End -->

@endsection