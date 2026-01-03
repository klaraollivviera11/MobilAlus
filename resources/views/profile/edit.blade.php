<!-- edit.blade.php -->

@extends('layouts.app')

@section('content')
<section id="features-details" class="features-details section">
        <div class="container">
            <div class="row gy-4 justify-content-center features-item">
                <div class="col-lg-10 d-flex align-items-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-box d-flex">
                            <div class="card">
                                    <div class="card-header">{{ __('Edit Profile') }}</div>
                                        <div class="card-body">
                                            <form method="POST" action="{{ route('profile.update') }}">
                                                @csrf
                                                @method('PUT')

                                                <div class="form-group row" style="margin-bottom: 10px;">
                                                    <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name') }}</label>

                                                    <div class="col-md-6">
                                                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', Auth::user()->name) }}" required autocomplete="name" autofocus>

                                                        @error('name')
                                                            <span class="invalid-feedback" role="alert" style="margin-bottom: 10px;">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row" style="margin-bottom: 10px;">
                                                    <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                                                    <div class="col-md-6">
                                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', Auth::user()->email) }}" required autocomplete="email">

                                                        @error('email')
                                                            <span class="invalid-feedback" role="alert" style="margin-bottom: 10px;">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row" style="margin-bottom: 10px;">
                                                    <label for="telepon" class="col-md-4 col-form-label text-md-right">{{ __('Phone Number') }}</label>

                                                    <div class="col-md-6">
                                                        <input id="telepon" type="text" class="form-control @error('telepon') is-invalid @enderror" name="telepon" value="{{ old('telepon', Auth::user()->telepon) }}" required>

                                                        @error('telepon')
                                                            <span class="invalid-feedback" role="alert" style="margin-bottom: 10px;">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row mb-0" style="margin-bottom: 10px;">
                                                    <div class="col-md-6 offset-md-4">
                                                        <button type="submit" class="btn btn-primary">
                                                            {{ __('Update') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
