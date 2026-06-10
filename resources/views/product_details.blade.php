@extends('maindesign')
<base href="/public">

@section('product_details')

@if(session('cart_message'))
  <div style="border: 1px solid rgba(251, 247, 247, 0.93); color:white; border-radius:4px rounded; padding: 10px; margin-bottom:10px;"> {{session('cart_message')}} </div>
@endif
<div class="container" style="padding: 60px 15px;">
    <div class="row">
        <!-- Product Image -->
        <div class="col-md-5 text-center">
            <img src="{{asset('products/'.$product->product_image)}}" 
                 alt="{{$product->product_title}}"
                 style="width: 100%; max-width: 420px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.12);">
        </div>

        <!-- Product Info -->
        <div class="col-md-7" style="padding-left: 40px;">
            <h2 style="font-size: 2rem; font-weight: 700; color: #1a1a2e; margin-bottom: 10px;">
                {{$product->product_title}}
            </h2>

            <div style="display: inline-block; background: #28e1b0ff; color: white; padding: 4px 14px; border-radius: 20px; font-size: 0.85rem; margin-bottom: 20px;">
                {{$product->product_category}}
            </div>

            <h3 style="font-size: 1.8rem; color: #28e1b0ff; font-weight: 700; margin-bottom: 20px;">
                ${{$product->product_price}}
            </h3>

            <p style="font-size: 1rem; color: #555; line-height: 1.8; margin-bottom: 25px;">
                {{$product->product_description}}
            </p>

            <div style="margin-bottom: 25px; color: #444;">
                <span style="font-weight: 600;">Availability:</span>
                @if($product->product_quantity > 0)
                    <span style="color: #28a745; font-weight: 600;"> ✓ In Stock ({{$product->product_quantity}} left)</span>
                @else
                    <span style="color: #dc3545; font-weight: 600;"> ✗ Out of Stock</span>
                @endif
            </div>

            <!-- Quantity Picker -->
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 30px;">
                <label style="font-weight: 600; color: #333;">Quantity:</label>
                <div style="display: flex; align-items: center; border: 2px solid #ddd; border-radius: 8px; overflow: hidden;">
                    <button onclick="changeQty(-1)" style="width: 38px; height: 38px; border: none; background: #f5f5f5; font-size: 1.2rem; cursor: pointer;">−</button>
                    <input type="number" id="qty" value="1" min="1" max="{{$product->product_quantity}}"
                           style="width: 50px; height: 38px; border: none; text-align: center; font-size: 1rem; outline: none;">
                    <button onclick="changeQty(1)" style="width: 38px; height: 38px; border: none; background: #f5f5f5; font-size: 1.2rem; cursor: pointer;">+</button>
                </div>
            </div>

            <!-- Add to Cart Button -->
           
            <button style="background: linear-gradient(135deg, #28e1b0ff, #ffd200); color: #1a1a2e; border: none; padding: 14px 40px; font-size: 1.1rem; font-weight: 700; border-radius: 8px; cursor: pointer; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(247,151,30,0.4); transition: transform 0.2s; margin-bottom: 4px"
                    onmouseover="this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.transform='translateY(0)'"> 
            <a href="{{route('add_to_cart', $product-> id)}}" >🛒 Add to Cart</a>
            </button>

            <button style="display:block; background:#28e1b0; color:white; text-align:center; padding:8px; border-radius:4px; margin:8px; text-decoration:none; font-weight:600; border: none;">
            <a href="{{route('stripe',$product->product_price)}}">Pay Now</a>
            </button>

            <a href="{{route('index')}}" style="display: inline-block; margin-left: 15px; color: #888; font-size: 0.95rem; text-decoration: underline;">
                ← Back to Shop
</a>
        </div>
    </div>
</div>

<script>
function changeQty(change) {
    const input = document.getElementById('qty');
    const newVal = parseInt(input.value) + change;
    const max = parseInt(input.max);
    if (newVal >= 1 && newVal <= max) input.value = newVal;
}
</script>

@endsection