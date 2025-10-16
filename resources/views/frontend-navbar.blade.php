<div class="global-navbar">
  <div class="container">
    <div class="row">
      <div class="col-md-3">
       <img height="40px" width="40px" src="{{ asset('admin/img/undraw_rocket.svg') }}">
      </div>
      <div class="col-md-5 my-auto">
        <div class="border text-center p-2">
            <h5>Advertise Here</h5>
        </div>
      </div>

      {{-- Logout part --}}
      {{-- <div class="col-md-2">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Profile Details</span>
                <img height="30px" width="30px" class="img-profile rounded-circle"
                    src="{{ asset('admin/img/undraw_profile.svg') }}">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                <a class="dropdown-item" href="#">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile
                </a>
                <a class="dropdown-item" href="#">
                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                    Settings
                </a>
                <a class="dropdown-item" href="#">
                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                    Activity Log
                </a>
                <div class="dropdown-divider"></div>
              

            <form action="{{route('logout')}}" method="post">
                @csrf
            
                <input type="submit" class="btn btn-primary" value="Logout">
            </form>


            </div>
        </li>
      </div> --}}
      {{-- logout part --}}

      <div class="col-md-4 d-flex justify-content-end align-items-center gap-2">

          @if (Route::has('login'))
          @auth
              <form action="{{ route('logout') }}" method="POST" class="mb-0">
                  @csrf
                  <input type="submit" class="btn btn-danger" value="Logout">
              </form>
          @else
              <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
              <a class="btn btn-success" href="{{ route('register') }}">Register</a>
          @endauth
          @endif

      </div>

    </div>

      <nav class="navbar navbar-expand-lg navbar-light bg-warning ">
         <div class="container">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

              <li class="nav-item">
                <a class="nav-link" href="{{ url('/') }}">Home</a>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Dropdown
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="#">Action</a>
                  </li>
                    <li>
                        <a class="dropdown-item" href="#">Another action</a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#">Something else here</a>
                    </li>
                </ul>
              </li>

              <li class="nav-item">
                <a class="nav-link" href="#">Link</a>
              </li>

              @php
                use App\Models\Category;

                $categories = Category::where('navbar_status','0')->where('status','0')->get();
              @endphp

              @foreach ($categories as $cateitem)
              <li class="nav-item">
                
                <a class="nav-link" href="{{ url('tutorial/'.$cateitem->slug) }}">{{$cateitem->name}}</a>


              </li>
              @endforeach


            </ul>
        
            </div>
            </div>
      </nav>
    </div>
  </div>
</div>













