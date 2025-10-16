@include('common-header')
</head>

<body id="page-top">
  <div id="wrapper">
    @include('common-sidebar')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('common-navbar')

<div class="container-fluid">
  <h1 class="mt-4">Dashboard</h1>


  <div class="row">

    <div class="col-xl-3 col-md-6">
      <div class="card bg-primary text-white mb-4">
        <div class="card-body">
          Total Categories
          <h2>{{ $categories }}</h2>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between">
          <a href="{{ url('/category') }}" class="small text-white stretched-link text-decoration-none">View Details</a>
          <div class="small text-white"><i class="fas fa-angle-right"></i></div>
        </div>
      </div>
    </div>  

    <div class="col-xl-3 col-md-6">
      <div class="card bg-info text-white mb-4">
        <div class="card-body">
          Total Post
          <h2>{{$posts}}</h2>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between">
          <a href="{{ url('/posts') }}" class="small text-white stretched-link text-decoration-none">View Details</a>
          <div class="small text-white"><i class="fas fa-angle-right"></i></div>
        </div>
      </div>
    </div>  

    <div class="col-xl-3 col-md-6">
      <div class="card bg-secondary text-white mb-4">
        <div class="card-body">
          Total users
          <h2>{{ $users }}</h2>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between">
          <a href="{{ url('/users') }}" class="small text-white stretched-link text-decoration-none">View Details</a>
          <div class="small text-white"><i class="fas fa-angle-right"></i></div>
        </div>
      </div>
    </div>  

    <div class="col-xl-3 col-md-6">
      <div class="card bg-success text-white mb-4">
        <div class="card-body">
          Total Admin
          <h2>{{ $admins }}</h2>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between">
          <a href="#" class="small text-white stretched-link text-decoration-none">View Details</a>
          <div class="small text-white"><i class="fas fa-angle-right"></i></div>
        </div>
      </div>
    </div>  

  </div>  















  @if (session('message'))
   <div class="alert alert-success">
    {{ session('message') }}
   </div>
  @endif

</div>

@include('common-footer')


