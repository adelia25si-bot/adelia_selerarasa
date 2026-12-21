@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <h3>Multiple File Upload</h3>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Upload Multiple Files</h4>
                </div>

                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('uploads.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="filename">Pilih File</label>
                            <input type="file" name="filename[]" id="filename" class="form-control" multiple>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">
                            Upload Files
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
