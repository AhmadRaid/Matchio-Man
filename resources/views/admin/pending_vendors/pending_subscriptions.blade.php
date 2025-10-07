@extends('admin.index')
@section('title', 'الاشتراكات المعلقة')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid add-form-list">
        <div class="content-header">
            @include('admin.partials.breadcrumb')
        </div>
        <div class="content">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">الاشتراكات المعلقة</h3>
                </div>
                <div class="card-body px-0">
                    <div class="table-responsive">
                        <table class="table">
        <thead>
            <tr>
                <th>المستخدم</th>
                <th>الملعب</th>
                <th>الولاية</th>
                <th>تاريخ طلب الانضمام</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pendingSubscriptions as $subscription)
                <tr>
                    <td>{{ $subscription->full_name ?? '-' }}</td>
                    <td>{{ $subscription->club_name ?? '-' }}</td>
                    <td>{{ $subscription->location?->name }}</td>
                    <td>{{$subscription->created_at }}</td>
                    <td>
                        <a href="{{route('pending_vendors.show',$subscription->id)}}" class="btn btn-sm btn-success">عرض التفاصيل</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">لا توجد اشتراكات معلقة حالياً</td>
                </tr>
            @endforelse
        </tbody>
    </table>
                    </div>
                    {{ $pendingSubscriptions->links() }}
                </div>
            </div>
        </div>


</div>
</div>

@endsection
