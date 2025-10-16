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
        <h1>Edit Category </h1>
   </div> 
   <div class="card-body">

    @if ($errors->any())
     <div class="alert alert-danger">
      @foreach ($errors->all() as $error)
       <div>{{ $error }}</div>
      @endforeach
     </div>
    @endif
    
    <form action="{{ url('update_category',$category->id) }}" method="POST" enctype="multipart/form-data">
     @csrf
     @method('PUT')
    
     <div class="mb-3">
      <label>Category name</label>
      <input type="text" value="{{ $category->name }}" name="name" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Slug </label>
      <input type="text" value="{{ $category->slug }}"  name="slug" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Description </label>
      <input type="text" value="{{ $category->description }}"  name="description" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Old Image</label>
        <img src="{{ asset('storage/uploads/category/' . $category->image) }}" height="80px" width="100px">
     </div>
    
     <div class="mb-3">
      <label>Image</label>
      <input type="file" name="image" class="form-control">
     </div>
    
     <h6>SEO Tags</h6>
     <div class="mb-3">
      <label>Meta Title</label>
      <input type="text" value="{{ $category->meta_title }}"  name="meta_title" class="form-control">
     </div>

     <div class="mb-3">
      <label>Meta Description</label>
      <input type="text" value="{{ $category->meta_description }}"  name="meta_description" class="form-control">
     </div>

     <div class="mb-3">
      <label>Meta Keyword</label>
      <input type="text" value="{{ $category->meta_keyword }}"  name="meta_keyword" class="form-control">
     </div>

      <h6>Status Mode</h6>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label>Navbar Status</label>
                <!-- Checkbox: if checked, store 1 (hidden); if unchecked, store 0 (shown) -->
                <input type="checkbox" name="navbar_status" value="1" 
                    {{ $category->navbar_status == 1 ? 'checked' : '' }}>
            </div>

            <div class="col-md-3 mb-3">
                <label>Status</label>
                <input type="checkbox" name="status" value="1" 
                    {{ $category->status == 1 ? 'checked' : '' }}>
            </div>
        </div>




     <div class="mb-3">
      <input type="submit" class="btn btn-primary" value="Update Category">
     </div>
     
    </form>

   </div> 
  </div>
</div>




@include('common-footer')


