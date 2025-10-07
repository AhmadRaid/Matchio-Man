@extends('admin.index')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-5 fw-bold" style="color: var(--main)">@lang('main.edit') @lang('main.workingHour') @if(request('user_id'))
                <span>ملعب: {{\App\Models\PendingVendor::where('id',request('user_id'))->first()->club_name}}</span>
                @endif </h1>
                
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-left">
                    <li class="breadcrumb-item"></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            @include('admin.layouts.alerts')
            <form method="post" action="{{ route('settings.updateWorkingHours', request('user_id') ?? auth('admin')->user()->id) }}">
                @csrf
                @method('put')
            @php
    $opening = '00:00';
    $closing = '23:59';
@endphp
                <div class="form-group mb-3">
                    <label for="days">@lang('main.select_days')</label>
                    <select name="days[]" id="days" class="form-select select2" multiple required>
                        @foreach(week_days() as $day)
                            <option value="{{ $day }}" 
                                {{ in_array($day, old('days', $user->workingDays() ?? [])) ? 'selected' : '' }}>
                                {{ __('main.'.$day) }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">@lang('main.hold_ctrl_select_multiple')</small>
                </div>
            <div id="daysAlert" class="alert alert-info mt-2" style="display: none;"></div>

                <div class="form-group mb-3">
                    <label for="from">@lang('main.start_time')/ (نهار)</label>
                    <input type="time" name="from" id="from" min="{{ $opening }}" max="{{ $closing }}"  step="3600" class="form-control" value="{{ old('from', $user->working_hours->where('type','periods')->first()?->morning_from) }}" required>
                </div>
            
                <div class="form-group mb-3">
                    <label for="to">@lang('main.end_time')/ (نهار)</label>
                    <input type="time" name="to" id="to" min="{{ $opening }}" max="{{ $closing }}"  step="3600" class="form-control" value="{{ old('to', $user->working_hours->where('type','periods')->first()?->morning_to) }}" required>
                </div>


                @if(\App\Models\PendingVendor::where('id',request('user_id'))->where('shifts',1)->first())
                <div class="form-group mb-3">
                    <label for="from">@lang('main.start_time') / (ليل)</label>
                    <input type="time" name="evening_from" id="from" min="{{ $opening }}" max="{{ $closing }}"  step="3600" class="form-control" value="{{ old('evening_from', $user->working_hours->where('type','periods')->first()?->evening_from) }}" required>
                </div>
            
                <div class="form-group mb-3">
                    <label for="to">@lang('main.end_time') / (ليل)</label>
                    <input type="time" name="evening_to" id="to" min="{{ $opening }}" max="{{ $closing }}"  step="3600" class="form-control" value="{{ old('evening_to', $user->working_hours->where('type','periods')->first()?->evening_to) }}" required>
                </div>
                @endif
                {{-- <div class="form-group mb-3">
                    <label for="shifts_count">عدد الشيفتات</label>
                    <input type="number" name="shifts_count" id="shifts_count" class="form-control" min="1" max="10" value="1">
                </div>
                
                <div id="shiftsContainer" class="mt-3"></div> --}}


                <button type="submit" class="btn btn-success">@lang('main.save')</button>
            </form>
        </div>
    </section>
</div>
@endsection

@push('custom-js')
<script>
    const weekDays = @json(week_days()); 
    const daysSelect = document.getElementById('days');
    const alertBox = document.getElementById('daysAlert');
const lang = {
	saturday:'السبت',
	sunday:'الأحد',
	monday:'الأثنين',
	tuesday:'الثلاثاء',
	wednesday:'الأربعاء',
	thursday:'الخميس',
	friday:'الجمعه',
};

    function updateAlert() {
        const selected = Array.from(daysSelect.selectedOptions).map(o => o.value);
        const offDays = weekDays.filter(d => !selected.includes(d));

       if (selected.length > 0) {
            alertBox.style.display = 'block';
            alertBox.innerHTML = `
                <strong>ملاحظة:</strong> 
                الأيام المختارة (${selected.map(d => lang[d] || d).join(', ')}) 
                هي <span class="text-success">أيام العمل</span>.
                والأيام (${offDays.map(d => lang[d] || d).join(', ')}) 
                تعتبر <span class="text-danger">إجازة</span>.
            `;
        } else {
            alertBox.style.display = 'none';
        }

    }

    daysSelect.addEventListener('change', updateAlert);
    updateAlert(); 
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const fromInput = document.getElementById('from');
    const toInput = document.getElementById('to');
    const shiftsInput = document.getElementById('shifts_count');
    const shiftsContainer = document.getElementById('shiftsContainer');

function generateShifts() {
    shiftsContainer.innerHTML = ""; 
    const from = fromInput.value;
    const to = toInput.value;
    const count = parseInt(shiftsInput.value);

    if (!from || !to || isNaN(count) || count < 1) return;

    const fromMinutes = timeToMinutes(from);
    const toMinutes = timeToMinutes(to);
    const totalMinutes = toMinutes - fromMinutes;
    const shiftDuration = Math.floor(totalMinutes / count);

    for (let i = 0; i < count; i++) {
        let start = fromMinutes + i * shiftDuration;
        let end = (i === count - 1) ? toMinutes : (fromMinutes + (i + 1) * shiftDuration);
        start = Math.ceil(start / 60) * 60; 
        end   = Math.floor(end / 60) * 60;  
        if (end <= start) continue;

        const shiftRow = document.createElement("div");
        shiftRow.classList.add("row", "mb-2");
        shiftRow.innerHTML = `
            <div class="col-md-5">
                <label>من</label>
                <input type="time" name="shifts[${i}][from]" class="form-control" value="${minutesToTime(start)}" step="3600" required>
            </div>
            <div class="col-md-5">
                <label>إلى</label>
                <input type="time" name="shifts[${i}][to]" class="form-control" value="${minutesToTime(end)}" step="3600" required>
            </div>
        `;
        shiftsContainer.appendChild(shiftRow);
    }
}

    function timeToMinutes(t) {
        const [h, m] = t.split(":").map(Number);
        return h * 60 + m;
    }

    function minutesToTime(mins) {
        const h = String(Math.floor(mins / 60)).padStart(2, "0");
        const m = String(mins % 60).padStart(2, "0");
        return `${h}:${m}`;
    }

    fromInput.addEventListener("change", generateShifts);
    toInput.addEventListener("change", generateShifts);
    shiftsInput.addEventListener("input", generateShifts);
});
</script>

@endpush
