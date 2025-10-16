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
        <h1>Add Category </h1>
   </div> 
   <div class="card-body">

    @if ($errors->any())
     <div class="alert alert-danger">
      @foreach ($errors->all() as $error)
       <div>{{ $error }}</div>
      @endforeach
     </div>
    @endif
    
    <form action="{{ url('add_category') }}" method="POST" enctype="multipart/form-data">
     @csrf
    
     <div class="mb-3">
      <label>Category name</label>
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
      <label>Image</label>
      <input type="file" name="image" class="form-control">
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
     <div class="row">
      <div class="col-md-3 mb-3">
       <label>Navbar Status</label>
       <input type="checkbox" name="navbar_status" class="form-control">
      </div>
 
      <div class="col-md-3 mb-3">
       <label>Status</label>
       <input type="checkbox" name="status" class="form-control">
      </div>
     </div>

     <div class="mb-3">
      <input type="submit" class="btn btn-primary" value="Save Category">
     </div>
     
    </form>

   </div> 
  </div>
</div>




@include('common-footer')


