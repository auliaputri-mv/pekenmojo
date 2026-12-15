
@extends('admins.layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Tambah Data UMKM</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.umkms.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                @include('admins.umkms._form')
            </form>
        </div>
    </div>
</div>
@endsection
