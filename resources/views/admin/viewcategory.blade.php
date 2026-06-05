@extends('admin.maindesign')

@section('view_category')

@if(session('deletecategory_message'))
<div style="margn-bottom:10px; clor: black;background-color: orangere;">
    {{session('deletecategory_message')}}
</div>
@endif

<table style="width: 100%; border-collapse: colllapse; font-family: Ariel, sans-serif;">
  <thead>  
     <tr style="background-color: #f2f2f2;">
       <th style="padding: 12px;text-align: left; border-bottom: 1px solid #ddd;">Category ID</th>
       <th style="padding: 12px;text-align: left; border-bottom: 1px solid #ddd;">Category Name</th>
       <th colspan="2" style="padding: 12px;text-align: left; border-bottom: 1px solid #ddd;">Action</th> 
    </tr>
  </thead> 
  <tbody>
@foreach($categories as $category)
<tr style="border-bottom: 1px solid #ddd;">
  <td style="padding 12px;">{{$category->id}}</td>
  <td style="padding 12px;">{{$category->category}}</td>
  <td style="padding 12px;"><a href="{{route('admin.categoryupdate',$category->id)}}" style="color: #1f99d6ff;">Update</a></td>
  <td style="padding 12px;"><a href="{{route('admin.categorydelete',$category->id)}}" onclick="return confirm('Are you sure?')">Delete</a></td>
</tr>
@endforeach
</tbody>
</table>           
@endsection