@extends('maindesign')

@section('viewcart_products')
<table style="width: 100%; border-collapse: colllapse; font-family: Ariel, sans-serif;">
  <thead>  
     <tr style="background-color: #f2f2f2;">
       <th style="padding: 12px;text-align: left; border-bottom: 1px solid #ddd;">Product Title</th>
       <th style="padding: 12px;text-align: left; border-bottom: 1px solid #ddd;">Product Price</th>
       <th style="padding: 12px;text-align: left; border-bottom: 1px solid #ddd;">Product Image</th>
       <th style="padding: 12px;text-align: left; border-bottom: 1px solid #ddd;">Action</th>
    </tr>
  </thead> 
  <tbody>
@php
  $price = 0;
@endphp
@foreach($cart as $cart_product)
<tr style="border-bottom: 1px solid #ddd;">
  <td style="padding 12px;">{{$cart_product->product->product_title}}</td>
  <td style="padding 12px;">{{$cart_product->product->product_price}}</td>
  <td style="padding 12px;"> <img style="width: 120px;" src="{{asset('products/'.$cart_product->product->product_image)}}"> </td>
  <td style="padding 12px;"><a href="{{route('removecartproducts',$cart_product->id)}}">Remove</a></td>
</tr>
@php
$price=$price+$cart_product->product->product_price;
@endphp

@endforeach
<tr style="border-bottom: 1px solid #ddd; background-color:gray">
  <td style="padding 12px;">Total Price=</td>
  <td style="padding 12px;">{{$price}}</td>
  <td style="padding 12px;">  </td>
  <td style="padding 12px;"> </td>

</tbody>
</table>
@if(session('confirm_order'))
  <div style="border: 1px solid rgba(251, 247, 247, 0.93); color:white; border-radius:4px rounded; padding: 10px; margin-bottom:10px; background-color: green"> {{session('confirm_order')}} </div>
@endif
<form action="{{route('confirm_order')}}" method="post" style="margin-top:20px;">
  @csrf
  <input type="text" name="receiver_address" id="" placeholder="Enter Your Address" required><br><br><br>
  <input type="text" name="receiver_phone" id="" placeholder="Enter Your Phone Number" required><br><br><br>
  <input class="btn btn-primary" type="submit" name="submit" value="Confirm order"><br><br><br>
  <a href="{{route('stripe', $price)}}" style="background:#28e1b0; color:white; text-align:center; padding:12px; border-radius:14px; text-decoration:none; font-weight:600;">Pay Now</a>
</form>
@endsection