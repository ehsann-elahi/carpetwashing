@push('admin_footer')
    @if (session('message'))
        <script>
            setTimeout(function() {
                let msg = document.getElementById('msg');
                msg.style.display = 'none';
            }, 9000);
        </script>
    @endif
@endpush
@extends('layouts.admin_app')
@section('content')
    @include('layouts.admin_sidebar')
    <!-- =============== Left side End ================-->
    <div class="main-content-wrap sidenav-open d-flex flex-column">
        <!-- ============ Body content start ============= -->
        <div class="main-content">
            <div class="breadcrumb">
                <h1 class="mr-2">ADD Price</h1>
                <div id="msg">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="POST" action="{{ route('prices.update', $prices->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                        
                            <div class="form-group">
                                <label>Name</label>
                                <input class="form-control" type="text" name="name" value="{{ $prices->name }}" required>
                            </div>
                        
                            <div class="form-group">
                                <label>Price</label>
                                <input class="form-control" type="number" name="price" value="{{ $prices->price }}" required>
                            </div>
                        
                            <div class="form-group">
                                <label>Points</label>
                                <textarea class="form-control" id="content" name="points">{{ $prices->points }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('scripts')
        <script>
             CKEDITOR.replace('content', {
                fullPage: true
            });
        </script>
    @endsection
