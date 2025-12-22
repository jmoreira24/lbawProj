<footer class="bg-dark text-white mt-5">
    <div class="container py-4">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-3">TechFlow</h5>
            </div>
            
            <div class="col-md-3">
                <ul class="list-unstyled">
                    <li><a href="{{ route('about') }}" class="text-white text-decoration-none">About Us</a></li>
                </ul>
            </div>
            
            <div class="col-md-3">
                <ul class="list-unstyled">
                    <li>
                        <a href="{{ route('contact') }}" class="text-white text-decoration-none">
                            Contact Us
                        </a>
                    </li>
                </ul>
            </div>

            </div class="col-md-3">
                <ul class="list-unstyled">
                    <li>
                        <a href="{{ route('features') }}" class="text-white text-decoration-none">
                            Main Features
                        </a>
                    </li>
                </ul>
            </div>
        <hr class="bg-secondary my-3">
        
        <div class="row">
            <div class="col-12 text-center">
                <p class="text-white mb-0">&copy; {{ date('Y') }} TechFlow. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<style>
footer {
    margin-top: auto;
}

footer a:hover {
    text-decoration: underline !important;
}
</style>
