@extends('layouts/app')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800"><i class="fas fa-tasks mr-2"></i>{{ $title }}</h1>
<!-- Earnings (Monthly) Card Example -->
           
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
        <div class="mb-1 mr-1">

        </div>
        <div>
            @if (auth()->user()->isi_tugas == true)
                <a class="btn btn-sm btn-danger" target='_blank' href="{{ route('tugasPdf') }}">
                <i class="fas fa-file mr-2"></i>
                PDF
            </a>
            @endif
            
        </div>


    </div>
    <div class="card-body">
        
        @if (auth()->user()->isi_tugas == true)
        <div class="row">
            <div class="col-6">
                Nama
            </div>
            <div class="col-6">
               : {{ $tugas->user->nama }}
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                Email
            </div>
            <div class="col-6">
                <span class="badge badge-primary"> :  {{ $tugas->user->email }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                Tugas
            </div>
            <div class="col-6">
                <span class="badge badge-primary"> :  {{ $tugas->tugas }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                Tanggal Mulai
            </div>
            <div class="col-6">
                <span class="badge badge-primary"> :  {{ $tugas->tanggal_mulai }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                Tanggal Selesai
            </div>
            <div class="col-6">
                <span class="badge badge-primary"> :  {{ $tugas->tanggal_selesai }}</span>
            </div>
        </div>
        @else
            <div class="row">
                <div class="col-6">
                    Status
                </div>
                <div class="col-6">
                    <span class="badge badge-danger">
                        Belum Ditugaskan
                    </span>
                </div>
            </div>
        @endif
        
</div>
@endsection