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
@section('styles')
    <style>
        @media print {
            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            td,
            th {
                padding: 8px;
                border: 1px solid #ddd;
                text-align: center;
            }

            h1 {
                text-align: center;
                margin-bottom: 20px;
            }
        }
    </style>
@endsection
@section('content')
    @include('layouts.admin_sidebar')
    <!-- =============== Left side End ================-->
    <div class="main-content-wrap sidenav-open d-flex flex-column">
        <!-- ============ Body content start ============= -->
        <div class="main-content">
            <div class="breadcrumb">
                <h1 class="mr-2">Bookings</h1>

                <div id="msg">
                    @if (session('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif
                    @if (session('message1'))
                        <div class="alert alert-danger">
                            {{ session('message1') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="card o-hidden mb-4">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="display table table-hover table-bordered" id="zero_configuration_table1"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>SR#</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Services</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Payment Mode</th>
                                                <th>Messaeg</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($bookings as $booking)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $booking->date }}</td>
                                                    <td>{{ $booking->time_slot }}</td>
                                                    <td>
                                                        @php
                                                            $services = json_decode($booking->service_names, true);
                                                        @endphp
                                                        @if (is_array($services))
                                                            {{ implode(', ', $services) }}
                                                        @else
                                                            {{ $booking->service_names }}
                                                        @endif
                                                    </td>

                                                    <td>{{ $booking->name }}</td>
                                                    <td>{{ $booking->email }}</td>
                                                    <td>{{ $booking->phone }}</td>
                                                    <td>{{ $booking->payment_type }}</td>
                                                    <td>{{ $booking->message }}</td>
                                                    <td>
                                                        <span class="dropdown">
                                                            <button
                                                                class="btn btn-{{ $booking->status == '1' ? 'success' : 'danger' }} product-btn dropdown-toggle btn-xs"
                                                                type="button" data-toggle="dropdown"
                                                                style="font-size: 11px; padding-top: 3px; padding-bottom: 3px; margin-bottom: -10px;">
                                                                {{ $booking->status == '1' ? 'Done' : 'Pending' }}
                                                                <span class="caret"></span>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('booking-st', ['id1' => $booking->id, 'id2' => 0]) }}">Pending</a>
                                                                </li>
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('booking-st', ['id1' => $booking->id, 'id2' => 1]) }}">Done</a>
                                                                </li>
                                                            </ul>
                                                        </span>
                                                    </td>



                                                    <td>
                                                        <a class="text-danger mr-2" href="#"><i
                                                                class="nav-icon i-Close-Window font-weight-bold"
                                                                data-toggle="modal"
                                                                data-target=".bd-example-modal-lg1{{ $booking->id }}"
                                                                data-toggle="tooltip" data-placement="top"
                                                                title="Delete"></i></a>
                                                    </td>
                                                </tr>
                                                <div class="modal fade bd-example-modal-lg1{{ $booking->id }}"
                                                    tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
                                                    aria-hidden="true">
                                                    <form method="POST"
                                                        action="{{ route('Booking.destroy', $booking->id) }}">
                                                        <input type="hidden" name="_method" value="DELETE">
                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content p-3">
                                                                <div class="card-title" id="todo-list-validate">Confirm
                                                                </div>
                                                                <div>
                                                                    <h1>Delete</h1>
                                                                    <p>Are you sure you want to delete your data?</p>
                                                                    <button class="btn btn-danger"
                                                                        type="submit">Delete</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>

                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
