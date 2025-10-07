@extends('admin.index')
@push('custom-css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@section('content')
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                @include('admin.partials.breadcrumb')
            </div>
            <div class="content">
                @include('admin.partials.search_part', ['route' => route($model.'.index')])
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            مستخدمي نقاط ملعب {{$result->pending_vendor?->club_name}}
                        </h3>
                    </div>
                    <div class="card-body px-0">
                        <div id="crud-table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>المستخدم</th>
                                        <th>الملعب</th>
                                        <th> الحجز</th>
                                        <th>النسبة %</th>
                                        <th>حالة المكافأة</th>
                                        <th>تاريخ الإنتهاء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rewards as $reward)
                                        <tr>
                                            <td>{{ $reward->id }}</td>
                                            <td><a href="{{route('users.show',['account_type' => 'users',$reward->user_id])}}">{{ $reward->user?->name }}</a></td>
                                            <td><a href="{{route('pending_vendors.show',$reward->pending_vendor_id)}}">{{ $reward->pending_vendor?->club_name }}</a></td>
                                            <td><a href="{{route('reservations.show',$reward->reservation_id)}}">{{ $reward->reservation?->order_no }}</a></td>
                                            <td>{{ $reward->discount_percent }}</td>
                                            <td>{{ $reward->is_used_text }}</td>
                                            <td>{{ $reward->expires_at }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>         
                    </div>         
                </div>
            </div>
        </div>
    </div>
@endsection