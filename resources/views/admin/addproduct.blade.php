@extends('admin.maindesign')

@section('add_product')

@if(session('category_message'))
  <div style="border: 1px solid rgba(251, 247, 247, 0.93); color:white; border-radius:4px rounded; padding: 10px; margin-bottom:10px;"> {{session('category_message')}} </div>
@endif
<div class="container-fluid">
    <form action="{{route('admin.postaddproduct')}}" method="POST"enctype="multipart/form-data">
        @csrf
        <input type="text" name="product_title" placeholder="Enter Product Name!"> <br> </br>
        <textarea name="product_description">
            Product Description!...
        </textarea> <br> </br>
        <input type="number" name="product_quantity" placeholder="Enter Product Quantity!"> <br> </br>
        <input type="number" name="product_price" placeholder="Enter Product Price!"> <br> </br>
        <input type="file" name="product_image"> <br> </br>
        <select name="product_category">
            @foreach($categories as $category)
            <option value="{{$category->category}}">{{$category->category}}</option>
            @endforeach
        </select> <br> </br>
        <input type="submit" name="submit" value="Add Product">
    </form>
</div>

@endsection