@extends('layouts.home')

@section('content')
    <style>
        .bg-kuning {
            background-color: #dca73a;
        }

        .text-kuning {

            color: #dca73a;
        }
    </style>
    <!-- Hero Section Start -->
    <div class="slider-area">
        <div class="single-slider hero-overly slider-height2 d-flex align-items-center"
            data-background="{{ asset('foto/bg.png') }}">
            <div class="container">
                <div class="row">
                    <div class="col-md-11 offset-xl-1 offset-lg-1 offset-md-1">
                        <div class="hero-caption">
                            <span>Profile</span>
                            <h2>Edit Profile</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->

    <section class="room-area py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <!-- Profile Card -->
                    <div class="card border-0 shadow-lg">
                        <!-- Card Header -->
                        <div class="card-header bg-kuning text-white text-center py-4 border-0">
                            <div class="d-flex justify-content-center align-items-center">
                                <div class="bg-white rounded-circle p-3 mr-3">
                                    <i class="fa fa-user-edit text-kuning" style="font-size: 2rem;"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0 font-weight-bold">Edit Profile</h3>
                                    <p class="mb-0 text-white-50">Keep your information up to date</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-5">
                            <!-- Alert Messages -->
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm"
                                    role="alert">
                                    <i class="fa fa-check-circle mr-2"></i>
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm"
                                    role="alert">
                                    <i class="fa fa-exclamation-triangle mr-2"></i>
                                    {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <form action="{{ url('profileupdate') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Personal Information Section -->
                                <div class="mb-4">
                                    <h5 class="text-kuning font-weight-bold mb-3">
                                        <i class="fa fa-user mr-2"></i>Personal Information
                                    </h5>
                                    <hr class="border-primary">
                                </div>

                                <div class="row">
                                    <!-- Full Name -->
                                    <div class="col-md-6 mb-4">
                                        <label for="name" class="form-label font-weight-semibold mb-2">
                                            <i class="fa fa-user text-kuning mr-1"></i>Full Name
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">
                                                    <i class="fa fa-user text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="text" name="name" class="form-control border-left-0"
                                                id="name" value="{{ old('name', $user->name) }}" required
                                                placeholder="Enter your full name">
                                        </div>
                                        @error('name')
                                            <small class="text-danger mt-1 d-block">
                                                <i class="fa fa-exclamation-circle mr-1"></i>{{ $message }}
                                            </small>
                                        @enderror
                                    </div>

                                    <!-- Username -->
                                    <div class="col-md-6 mb-4">
                                        <label for="username" class="form-label font-weight-semibold mb-2">
                                            <i class="fa fa-id-card text-kuning mr-1"></i>Username
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">
                                                    <i class="fa fa-at text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="text" name="username" class="form-control border-left-0"
                                                id="username" value="{{ old('username', $user->username) }}" required
                                                placeholder="Enter username">
                                        </div>
                                        @error('username')
                                            <small class="text-danger mt-1 d-block">
                                                <i class="fa fa-exclamation-circle mr-1"></i>{{ $message }}
                                            </small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Contact Information Section -->
                                <div class="mb-4 mt-4">
                                    <h5 class="text-kuning font-weight-bold mb-3">
                                        <i class="fa fa-address-book mr-2"></i>Contact Information
                                    </h5>
                                    <hr class="border-primary">
                                </div>

                                <div class="row">
                                    <!-- Email -->
                                    <div class="col-md-6 mb-4">
                                        <label for="email" class="form-label font-weight-semibold mb-2">
                                            <i class="fa fa-envelope text-kuning mr-1"></i>Email Address
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">
                                                    <i class="fa fa-envelope text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="email" name="email" class="form-control border-left-0"
                                                id="email" value="{{ old('email', $user->email) }}" required
                                                placeholder="Enter email address">
                                        </div>
                                        @error('email')
                                            <small class="text-danger mt-1 d-block">
                                                <i class="fa fa-exclamation-circle mr-1"></i>{{ $message }}
                                            </small>
                                        @enderror
                                    </div>

                                    <!-- Phone Number -->
                                    <div class="col-md-6 mb-4">
                                        <label for="nohp" class="form-label font-weight-semibold mb-2">
                                            <i class="fa fa-phone text-kuning mr-1"></i>Phone Number
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">
                                                    <i class="fa fa-phone text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="text" name="nohp" class="form-control border-left-0"
                                                id="nohp" value="{{ old('nohp', $user->nohp) }}"
                                                placeholder="Enter phone number">
                                        </div>
                                        @error('nohp')
                                            <small class="text-danger mt-1 d-block">
                                                <i class="fa fa-exclamation-circle mr-1"></i>{{ $message }}
                                            </small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="mb-4">
                                    <label for="alamat" class="form-label font-weight-semibold mb-2">
                                        <i class="fa fa-map-marker-alt text-kuning mr-1"></i>Address
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend align-items-start">
                                            <span class="input-group-text bg-light border-right-0 h-100">
                                                <i class="fa fa-map-marker-alt text-muted"></i>
                                            </span>
                                        </div>
                                        <textarea name="alamat" id="alamat" class="form-control border-left-0" rows="4"
                                            placeholder="Enter your complete address">{{ old('alamat', $user->alamat) }}</textarea>
                                    </div>
                                    @error('alamat')
                                        <small class="text-danger mt-1 d-block">
                                            <i class="fa fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                <!-- Security Section -->
                                <div class="mb-4 mt-4">
                                    <h5 class="text-kuning font-weight-bold mb-3">
                                        <i class="fa fa-shield-alt mr-2"></i>Security Settings
                                    </h5>
                                    <hr class="border-primary">
                                </div>

                                <!-- Password -->
                                <div class="mb-4">
                                    <label for="password" class="form-label font-weight-semibold mb-2">
                                        <i class="fa fa-lock text-kuning mr-1"></i>New Password
                                        <small class="text-muted ml-2">(Leave empty if you don't want to change)</small>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0">
                                                <i class="fa fa-lock text-muted"></i>
                                            </span>
                                        </div>
                                        <input type="password" name="password" class="form-control border-left-0"
                                            id="password" placeholder="Enter new password">
                                    </div>
                                    @error('password')
                                        <small class="text-danger mt-1 d-block">
                                            <i class="fa fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-between align-items-center mt-5">
                                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg px-4">
                                        <i class="fa fa-arrow-left mr-2"></i>Back
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                                        <i class="fa fa-save mr-2"></i>Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
