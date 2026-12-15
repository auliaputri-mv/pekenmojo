
@extends('admins.layouts.app')

@section('title', 'Tambah Subkategori')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">Tambah Subkategori</h3>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.subkategoris.store') }}"
                  method="POST">

                @csrf

                @include('admins.subkategoris._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Subkategori
                    </button>

                    <a href="{{ route('admin.subkategoris.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
