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
     <h4 class="mt-4">View User 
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
      <th>User name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Edit</th>
      <th>Delete</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($users as $item)
      <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->name }}</td>
        <td>{{ $item->email }}</td>
        <td>{{ $item->role_as == '1' ? 'Admin' : 'User' }}</td>
        <td>
          <a href="{{ url('edit_user', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
        </td>
        <td>
          <a onclick="return confirm('Are you sure to delete this?')" href="{{ url('delete_user', $item->id) }}" class="btn btn-danger btn-sm">Delete</a>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>


    </div>
    

  </div>
</div>

@include('common-footer')


