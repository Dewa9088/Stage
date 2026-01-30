@extends('layouts.user')

@section('content')
<!-- Contact Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h5 class="mb-2 px-3 py-1 text-dark rounded-pill d-inline-block border border-primary">
                Get In Touch
            </h5>
            <h1 class="display-5 w-50 mx-auto">Contact for any query</h1>
        </div>

        <div class="row g-5 mb-5">
            <!-- Map -->
            <div class="col-lg-6">
                <div class="h-100">
                    <iframe
                        class="w-100 h-100 rounded"
                        src="https://www.google.com/maps?q=Douala,Cameroun&output=embed"
                        style="min-height: 350px; border:0;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                </div>
            </div>

            <!-- Form -->
            <div class="col-lg-6">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" class="rounded contact-form">
                    @csrf

                    <div class="mb-4">
                        <input type="text" name="name"
                               class="form-control p-3 @error('name') is-invalid @enderror"
                               placeholder="Your Name" value="{{ old('name') }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <input type="email" name="email"
                               class="form-control p-3 @error('email') is-invalid @enderror"
                               placeholder="Your Email" value="{{ old('email') }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <input type="text" name="subject"
                               class="form-control p-3 @error('subject') is-invalid @enderror"
                               placeholder="Subject" value="{{ old('subject') }}">
                        @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <textarea name="message" rows="6"
                                  class="form-control p-3 @error('message') is-invalid @enderror"
                                  placeholder="Message">{{ old('message') }}</textarea>
                        @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button class="btn btn-primary border-0 py-3 px-4 rounded-pill w-100" type="submit">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->
@endsection
