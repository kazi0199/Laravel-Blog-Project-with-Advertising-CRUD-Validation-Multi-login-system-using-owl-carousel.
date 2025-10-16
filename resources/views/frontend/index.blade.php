@extends('frontend')

@section('content')

<div class="bg-danger py-5">
 <div class="container">
  <div class="row">
   <div class="col-md-12">


<div class="owl-carousel category-carousel owl-theme"> 
    @foreach ($all_categories as $all_cate_item)
        <div class="item"> 
            <a href="{{ url('tutorial/'.$all_cate_item->slug) }}" class="text-decoration-none">
                <div class="card"> 
                <img 
                    src="{{ asset('storage/uploads/category/' . $all_cate_item->image) }}" 
                    alt="{{ $all_cate_item->name }}" 
                    class="img-fluid"
                >
                <div class="card-body text-center"> 
                    <h4 class="text-dark">{{ $all_cate_item->name }}</h4> 
                </div> 
            </div> 
            </a>
        </div> 
    @endforeach
</div>



   </div>
  </div>
 </div>
</div>

<div class="py-2 bg-gray">
    <div class="container">
       <div class="border text-center p-5">
         <h3>Advertise Here</h3>
       </div>
    </div>
</div>

<div class="py-5">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <h4>Code With SM</h4>
            <div class="underline">
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ullam error dolores cum sed odit quas magnam autem beatae nostrum expedita.Lorem ipsum dolor sit amet consectetur adipisicing elit. Ullam error dolores cum sed odit quas magnam autem beatae nostrum expedita.</p>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ullam error dolores cum sed odit quas magnam autem beatae nostrum expedita.Lorem ipsum dolor sit amet consectetur adipisicing elit. Ullam error dolores cum sed odit quas magnam autem beatae nostrum expedita.Lorem ipsum dolor sit amet consectetur adipisicing elit. Ullam error dolores cum sed odit quas magnam autem beatae nostrum expedita.</p>
            </div>
         </div>
      </div>
   </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>


<div class="py-5 bg-gray">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <h4>All Categories</h4>
            <div class="underline"></div>
         </div>
         
            @foreach ($all_categories as $all_cateitem)
            <div class="col-md-3">
                <div class="dark card-body mb-3">
                    <a href="{{ url('tutorial/'.$all_cateitem->slug) }}" class="text-decoration-none">
                    <h5 class="text-dark mb-0" >{{ $all_cateitem->name }}</h5>
                    </a>
                </div>
            </div>
            @endforeach 
         
      </div>
   </div>
</div>



<div class="py-5 bg-white">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <h4>Latest post</h4>
            <div class="underline"></div>
         </div>

         <div class="col-md-8">
            @foreach ($latest_posts as $latest_posts_item)
            <div class="col-md-12">
                <div class="dark card-body bg-gray shadow mb-3">
                    <a href="{{ url('tutorial/' . ($latest_posts_item->category->slug ?? '') . '/' . $latest_posts_item->slug) }}" class="text-decoration-none">
                        <h5 class="text-dark mb-0">{{ $latest_posts_item->name }}</h5>
                    </a>

                    <h6>Posted on: {{ $latest_posts_item->created_at->format('d-m-Y') }}</h6>

                </div>
            </div>
            @endforeach 
         </div>
         <div class="col-md-4">
            <h4>Advertise Here</h4>
         </div>
         
      </div>
   </div>
</div>

@endsection