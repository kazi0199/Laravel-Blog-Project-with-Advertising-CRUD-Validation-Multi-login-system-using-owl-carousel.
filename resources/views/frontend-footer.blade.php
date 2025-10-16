<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row">

            <!-- About -->
            <div class="col-md-4 mb-3">
                <h5 class="text-uppercase">About Us</h5>
                <p class="small">
                    Welcome to <strong>Code With SM Blog</strong> — your daily source of web development tutorials, 
                    Laravel guides, and tech tips to help you grow your skills.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 mb-3">
                <h5 class="text-uppercase">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="text-light text-decoration-none">Home</a></li>
                    <li><a href="{{ url('/about') }}" class="text-light text-decoration-none">About</a></li>
                    <li><a href="{{ url('/contact') }}" class="text-light text-decoration-none">Contact</a></li>
                    <li><a href="{{ url('/tutorials') }}" class="text-light text-decoration-none">Tutorials</a></li>
                </ul>
            </div>

            <!-- Contact / Social -->
            <div class="col-md-4 mb-3">
                <h5 class="text-uppercase">Contact</h5>
                <p class="small mb-1"><i class="bi bi-envelope"></i> codewithsm@gmail.com</p>
                <p class="small mb-1"><i class="bi bi-telephone"></i> +880 1XXXXXXXXX</p>
                <div class="mt-2">
                    <a href="#" class="text-light me-2"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-light me-2"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-light me-2"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-light"><i class="bi bi-github"></i></a>
                </div>
            </div>

        </div>

        <hr class="border-light">

        <div class="text-center small">
            © {{ date('Y') }} <strong>Code With SM</strong>. All Rights Reserved.
        </div>
    </div>
</footer>
