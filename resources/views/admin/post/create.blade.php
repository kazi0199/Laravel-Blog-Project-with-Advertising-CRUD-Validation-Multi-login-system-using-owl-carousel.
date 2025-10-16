@include('common-header')
</head>

<body id="page-top">
  <div id="wrapper">
    @include('common-sidebar')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('common-navbar')



<div class="container-fluid">

  @if (session('message'))
    <div class="alert alert-success">
      {{ session('message') }}
    </div>
  @endif

  <div class="card">
   <div class="card-header">
        <h1>Add Post </h1>
   </div> 
   <div class="card-body">

    @if ($errors->any())
     <div class="alert alert-danger">
      @foreach ($errors->all() as $error)
       <div>{{ $error }}</div>
      @endforeach
     </div>
    @endif
    
    <form action="{{ url('add_post') }}" method="POST" enctype="multipart/form-data">
     @csrf
    
     <div class="mb-3">
      <label>Category</label>
      <select name="category_id" class="form-control">
        @foreach ($category as $cateitem)
          <option value="{{ $cateitem->id }}">{{$cateitem->name }}</option>
        @endforeach
      </select>
     </div>
    
     <div class="mb-3">
      <label>Post name</label>
      <input type="text" name="name" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Slug </label>
      <input type="text" name="slug" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Description </label>
      <input type="text" name="description" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Youtube Iframe link</label>
      <input type="text" name="yt_iframe" class="form-control">
     </div>
    
     <h6>SEO Tags</h6>
     <div class="mb-3">
      <label>Meta Title</label>
      <input type="text" name="meta_title" class="form-control">
     </div>

     <div class="mb-3">
      <label>Meta Description</label>
      <input type="text" name="meta_description" class="form-control">
     </div>

     <div class="mb-3">
      <label>Meta Keyword</label>
      <input type="text" name="meta_keyword" class="form-control">
     </div>

     <h6>Status Mode</h6> 
      <div class="col-md-3 mb-3">
       <label>Status</label>
       <input type="checkbox" name="status" class="form-control">
      </div>
     </div>

     <div class="mb-3">
      <input type="submit" class="btn btn-primary" value="Save Post">
     </div>
     
    </form>

   </div> 
  </div>
</div>




@include('common-footer')


