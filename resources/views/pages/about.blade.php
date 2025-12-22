@extends('layouts.app')

@section('title', 'About Us - TechFlow')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h1 class="display-4 mb-4 text-center">About TechFlow</h1>

            <p>
                <strong>TechFlow</strong> is a project currently being developed by a small team of developers
                with the goal of providing users interested in purchasing electronic devices with a secure
                and intuitive platform.
            </p>

            <p>
                Our objective is to enable users to browse, compare, and purchase products safely, ensuring
                a reliable and transparent online shopping experience. We are committed to building a platform
                that prioritizes usability, security, and trust, allowing users to make informed purchasing
                decisions with confidence.
            </p>

            <h2 class="mt-5 mb-3">Development Team</h2>

            <ul class="list-group mb-5">
                <li class="list-group-item">
                    <strong>João Henrique Teixeira da Silva</strong><br>
                    up202304217@g.uporto.pt 
                </li>
                <li class="list-group-item">
                    <strong>Jerson Narciso Amone</strong><br>
                    up202109252@g.uporto.pt
                </li>
                <li class="list-group-item">
                    <strong>João Francisco Campos Moreira</strong><br>
                    up201905212@g.uporto.pt
                </li>
                <li class="list-group-item">
                    <strong>Allan Dos Santos</strong><br>
                    up202109243@g.uporto.pt
                </li>
            </ul>

            <div class="text-center">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    Back to Shop
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
