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
                        <form method="POST" action="{{ route('prices.store') }}" enctype="multipart/form-data"
                            id="form">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label>Name</label>
                                        <input class="form-control" type="text" name="name" placeholder="Enter Name"
                                            required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Price</label>
                                        <input class="form-control" type="number" name="price" placeholder="Enter Price"
                                            required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Points</label>
                                        <textarea class="form-control" id="content" name="points"></textarea>
                                    </div>
                                    <button type="submit"
                                        class="col-3 btn btn-primary btn-block btn-rounded mt-3">Create</button>
                                </div>
                            </div>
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
