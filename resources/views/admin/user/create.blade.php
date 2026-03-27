@extends('layouts/app')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800"><i class="fas fa-user-alt mr-2"></i>{{ $title }}</h1>
<!-- Earnings (Monthly) Card Example -->
           
<div class="card">
    <div class="card-header bg-primary">
            <a class="btn btn-sm btn-success" href="{{ route('user') }}">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>


    </div>
    <div class="card-body">
        <form action="{{ route('userStore') }}" method="post">
        @csrf
        <div class="row">
            <div class="col-xl-6 mb-2">
                <label for="form-label">
                    <span class="text-danger">*</span>
                    Nama :
                </label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
                @error('nama')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>
            <div class="col-xl-6 mb-2">
                <label for="form-label">
                    <span class="text-danger">*</span>
                    Email :
                </label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror">
                @error('email')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>
            <div class="col-12 mb-2">
                <label for="form-label">
                    <span class="text-danger">*</span>
                    Jabatan :
                </label>
                <select name="jabatan" class="form-control @error('jabatan') is-invalid @enderror">
                    <option selected disabled>--Pilih Jabatan--</option>
                    <option value="Admin">Admin</option>
                    <option value="Karyawan">Karyawan</option>
                </select>
                @error('jabatan')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>
            <div class="col-xl-6 mb-2">
                <label for="form-label">
                    <span class="text-danger">*</span>
                    Password :
                </label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>
            <div class="col-xl-6 mb-2">
                <label for="form-label mb-2">
                    <span class="text-danger">*</span>
                    Password Konfirmasi :
                </label>
                <input type="password" name="password_confirmation" class="form-control @error('nama') is-invalid @enderror">
                @error('password')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="fas fa-save mr-2"></i>
                Simpan
            </button>
        </div>
        </form>
    </div>
</div>
@endsection