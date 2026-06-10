@extends('maindesign')
@section('index')
 
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Latest Products
        </h2>
      </div>
      <div class="row">
        @foreach($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="box">
            <a href="{{route('product_details',$product->id)}}">
              <div class="img-box">
                <img src="{{asset('products/'.$product->product_image)}}" alt="">
              </div>
              <div class="detail-box">
                <h6>
                  {{$product->product_title}}
                </h6>
                <h6>
                  Price
                  <span>
                    ${{$product->product_price}}
                  </span>
                </h6>
              </div>
              <a href="{{route('add_to_cart', $product->id)}}" style="display:block; background:#28e1b0; color:white; text-align:center; padding:8px; border-radius:4px; margin:8px; text-decoration:none; font-weight:600;">Add to Cart</a>
              <a href="{{route('stripe',$product->product_price)}}" style="display:block; background:#28e1b0; color:white; text-align:center; padding:8px; border-radius:4px; margin:8px; text-decoration:none; font-weight:600;">Pay Now</a>
              <div class="new">
                <span>
                  New
                </span>
              </div>
            </a>
          </div>
        </div>
       @endforeach
      </div>
      <div class="btn-box">
        <a href="{{route('allproducts')}}">
          View All Products
        </a>
      </div>
    </div>
  
@endsection