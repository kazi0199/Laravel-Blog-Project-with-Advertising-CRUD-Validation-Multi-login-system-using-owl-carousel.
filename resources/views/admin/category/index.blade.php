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
    <h4 class="mt-4">View Category 
      <a href="{{ url('add_category') }}" class="btn btn-primary btn-sm">Add Category</a>
    </h4>
   </div>

   <div class="card-body">
     @if (session('message'))
      <div class="alert alert-success">
       {{ session('message') }}
      </div>
     @endif

      <table  id="myTable"  class="table table-bordered">
        <thead>
          <tr>
          <th>ID</th>
          <th>Category name</th>
          <th>Image</th>
          <th>Status</th>
          <th>Edit</th>
          <th>Delete</th>

        </tr>
        </thead>

        <tbody>
          @foreach ($category as $item)
         <tr>
          <td>{{$item->id}}</td>
          <td>{{$item->name}}</td>
          <td>
            <img src="{{ asset('storage/uploads/category/' . $item->image) }}" height="80px" width="100px">
          </td>
          <td>{{$item->status =='1' ? 'Hidden':'Shown' }}</td>
          <td>
            <a href="{{ url('edit_category',$item->id) }}" class="btn btn-success btn-sm">Edit</a>
          </td>

          <td>
            <a onclick="return confirm('Are you sure to delete this?')" href="{{ url('delete_category',$item->id) }}" class="btn btn-danger btn-sm">Delete</a>
          </td>
         </tr>
        @endforeach
        </tbody>
      </table>

   </div>
  </div>

</div>

@include('common-footer')


