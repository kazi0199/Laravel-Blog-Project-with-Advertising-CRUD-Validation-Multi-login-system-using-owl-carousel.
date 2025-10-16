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
        <h1>Edit users </h1>
        <a href="{{ url('/users') }}" class="btn btn-secondary">Back</a>
   </div> 
   <div class="card-body">

    @if ($errors->any())
     <div class="alert alert-danger">
      @foreach ($errors->all() as $error)
       <div>{{ $error }}</div>
      @endforeach
     </div>
    @endif


     <div class="mb-3">
      <label>User name</label>
      <input type="text" value="{{ $user->name }}" name="name" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Email Id</label>
      <input type="text" value="{{ $user->email }}"  name="email" class="form-control">
     </div>
    
     <div class="mb-3">
      <label>Created at </label>
      <input type="text" value="{{ $user->created_at->format('d/m/Y') }}"  name="created_at" class="form-control">
     </div>
        
    <form action="{{ url('update_user',$user->id) }}" method="POST" >
     @csrf
     @method('PUT')
        
     <div class="mb-3">
      <label>Role As</label>
        <select name="role_as" class="form-control">
          <option value="">--Select--</option>
          <option value="1" {{ $user->role_as == '1' ? 'selected':'' }}>Admin</option>

          <option value="0" {{ $user->role_as == '0' ? 'selected':'' }}>User</option>

          <option value="2" {{ $user->role_as == '2' ? 'selected':'' }}>Blogger</option>
        </select>
      </div>
     
      
     <div class="mb-3">
      <input type="submit" class="btn btn-primary" value="Update User">
     </div>
     
    </form>

   </div> 
  </div>
</div>




@include('common-footer')


