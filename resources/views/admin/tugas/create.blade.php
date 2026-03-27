@extends('layouts/app')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800"><i class="fas fa-tasks mr-2"></i>{{ $title }}</h1>
<!-- Earnings (Monthly) Card Example -->
           
<div class="card">
    <div class="card-header bg-primary">
            <a class="btn btn-sm btn-success" href="{{ route('tugas') }}">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>


    </div>
    <div class="card-body">
        <form action="{{ route('tugasStore') }}" method="post">
        @csrf
        <div class="row">

            <div class="col-12 mb-2">
                <label for="form-label">
                    <span class="text-danger">*</span>
                    Nama :
                </label>
                <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                    <option selected disabled>--Pilih Nama--</option>
                    @foreach ($user as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
                @error('user_id')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <div class="col-12 mb-2">
                <label for="form-label">
                    <span class="text-danger">*</span>
                    Tugas :
                </label>
                <textarea name="tugas" rows="5" class="form-control @error('tugas') is-invalid @enderror"></textarea>
                @error('tugas')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <div class="col-6 mb-2">
                <label for="form-label">
                    <span class="text-danger">*</span>
                    Tanggal Mulai :
                </label>
                <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror">
                @error('tanggal_mulai')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <div class="col-6 mb-2">
                <label for="form-label">
                    <span class="text-danger">*</span>
                    Tanggal Selesai :
                </label>
                <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror">
                @error('tanggal_selesai')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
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