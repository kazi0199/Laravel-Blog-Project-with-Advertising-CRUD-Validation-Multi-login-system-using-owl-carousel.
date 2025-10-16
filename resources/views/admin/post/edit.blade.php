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
        <h1>Edit Post </h1>
   </div> 
   <div class="card-body">

    @if ($errors->any())
     <div class="alert alert-danger">
      @foreach ($errors->all() as $error)
       <div>{{ $error }}</div>
      @endforeach
     </div>
    @endif
    
    <form action="{{ url('update_post',$post->id) }}" method="POST" enctype="multipart/form-data">
     @csrf
     @method('PUT')
    
     <div class="mb-3">
      <label>Category</label>
      <select name="category_id" class="form-control">
        <option value="">-- Select Item --</option>
        @foreach ($category as $cateitem)
          <option value="{{ $cateitem->id }}" 
            {{ $post->category_id == $cateitem->id ? 'selected':'' }}>{{$cateitem->name }}</option>
        @endforeach
      </select>
     </div>

    
     <div class="mb-3">
      <label>Post name</label>
      <input type="text" value="{{ $post->name }}" name="name" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Slug </label>
      <input type="text" value="{{ $post->slug }}"  name="slug" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Description </label>
      <input type="text" value="{{ $post->description }}"  name="description" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>You tube Iframe </label>
      <input type="text" value="{{ $post->yt_iframe }}"  name="yt_iframe" class="form-control">
     </div>
    
     <h6>SEO Tags</h6>
     <div class="mb-3">
      <label>Meta Title</label>
      <input type="text" value="{{ $post->meta_title }}"  name="meta_title" class="form-control">
     </div>

     <div class="mb-3">
      <label>Meta Description</label>
      <input type="text" value="{{ $post->meta_description }}"  name="meta_description" class="form-control">
     </div>

     <div class="mb-3">
      <label>Meta Keyword</label>
      <input type="text" value="{{ $post->meta_keyword }}"  name="meta_keyword" class="form-control">
     </div>

     <h6>Status Mode</h6>
     <div class="row">
      <div class="col-md-3 mb-3">
       <label>Navbar Status</label>
       <input type="checkbox" value="{{ $post->navbar_status == '1' ? 'checked':''}}"  name="navbar_status" class="form-control">
      </div>
      
     <div class="mb-3">
      <input type="submit" class="btn btn-primary" value="Update Category">
     </div>
     
    </form>

   </div> 
  </div>
</div>




@include('common-footer')


