@extends('layouts/app')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800"><i class="fas fa-user-alt mr-2"></i>{{ $title }}</h1>
<!-- Earnings (Monthly) Card Example -->
           
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
        <div class="mb-1 mr-1">
            <a class="btn btn-sm btn-primary" href="{{ route('userCreate') }}">
                <i class="fas fa-plus mr-2"></i>
                Tambah Data
            </a>
        </div>
        <div>
            <a class="btn btn-sm btn-success" href="{{ route('userExcel') }}">
                <i class="fas fa-file-excel mr-2"></i>
                Excel
            </a>
            <a class="btn btn-sm btn-danger" target='_blank' href="{{ route('userPdf') }}">
                <i class="fas fa-file mr-2"></i>
                PDF
            </a>
        </div>


    </div>
    <div class="card-body">
        <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Jabatan</th>
                                            <th>Status</th>
                                            <th>
                                                <i class="fas fa-cog"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($user as $item )
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $item->nama }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-info">{{ $item->email }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if ($item->jabatan == 'Admin')
                                                        <span class="badge badge-dark">{{ $item->jabatan }}</span>
                                                    @else
                                                        <span class="badge badge-primary">{{ $item->jabatan }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($item->isi_tugas == false)
                                                        <span class="badge badge-danger">
                                                            Belum Ditugaskan
                                                        </span>
                                                    @else
                                                        <span class="badge badge-success">
                                                            Sudah Ditugaskan
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                <a class="btn btn-warning btn-sm" href="{{ route('userEdit', $item->id) }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#exampleModal">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @include('admin.user.modal')
                                                </td>
                                            </tr>
                                        @endforeach   
                                    </tbody>
                                </table>
                            </div>
    </div>
</div>
@endsection