@extends('admin.index')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="container-fluid">
            <div class="content-header">
                {{-- search part --}}
                @include('admin.partials.breadcrumb')
            </div>            
            <!-- Main content -->
            <section class="content">
                <div class="main-section row g-3">
                    <div class="sticky-side col-md-12">
                        <div class="card">
                          
                           <div id="calendar-{{ $hall->id }}"></div>

                        </div>
                    </div>
                    
                </div>
            </section>
        </div><!-- /.container-fluid -->

    </div>
@endsection
@push('custom-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar-{{ $hall->id }}');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        initialDate: '{{ $hall->created_at->format("Y-m-d") }}',
        validRange: {
            start: '{{ $hall->created_at->format("Y-m-d") }}'
        },
        locale: 'ar',
        slotDuration: '01:00:00',
        slotLabelFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },
        events: '{{ route('halls.bookings', $hall->id) }}',
        businessHours: @json($businessHours),
        hiddenDays: @json($hiddenDays),
        eventClick: function(info) {
            if (info.event.extendedProps.url) {
                window.location.href = info.event.extendedProps.url;
            }
        }
    });

    calendar.render();
});
</script>
@endpush