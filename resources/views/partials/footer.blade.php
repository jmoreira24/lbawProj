<footer class="bg-dark text-white mt-5 footer-organized">
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-md-5">
                <h5 class="mb-2">TechFlow</h5>
            
            </div>

            <div class="col-6 col-md-2">
                <h6 class="text-uppercase text-white-50 mb-2">Company</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('about') }}" class="text-white text-decoration-none">About Us</a></li>
                    <li><a href="{{ route('features') }}" class="text-white text-decoration-none">Main Features</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-2">
                <h6 class="text-uppercase text-white-50 mb-2">Support</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact Us</a></li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="row">
            <div class="col-12 text-center text-white-50">
                &copy; {{ date('Y') }} TechFlow. All rights reserved.
            </div>
        </div>
    </div>
</footer>

<style>
footer.footer-organized {
    margin-top: auto;
}

footer.footer-organized a:hover {
    text-decoration: underline !important;
}
</style>
