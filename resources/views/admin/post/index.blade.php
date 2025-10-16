@include('common-header')
</head>

<body id="page-top">
  <div id="wrapper">
    @include('common-sidebar')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('common-navbar')

<div class="container-fluid">

  <div class="card mt-4">

    <div class="card-header">
     <h4 class="mt-4">View Post 
       <a href="{{ url('add_post') }}" class="btn btn-primary btn-sm">Add Post</a>
     </h4>
    </div> 
    <div class="card-body">
     @if (session('message'))
      <div class="alert alert-success">
       {{ session('message') }}
      </div>
     @endif

      <table id="myTable" class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Category name</th>
      <th>Post name</th>
      <th>Status</th>
      <th>Edit</th>
      <th>Delete</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($posts as $item)
      <tr>
        <td>{{ $item->id }}</td>
        <td>{{ optional($item->category)->name ?? 'No Category' }}</td>

        <td>{{ $item->name }}</td>
        <td>{{ $item->status == '1' ? 'Hidden' : 'Visible' }}</td>
        <td>
          <a href="{{ url('edit_post', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
        </td>
        <td>
          <a onclick="return confirm('Are you sure to delete this?')" href="{{ url('delete_post', $item->id) }}" class="btn btn-danger btn-sm">Delete</a>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>


    </div>
    

  </div>
</div>

@include('common-footer')


