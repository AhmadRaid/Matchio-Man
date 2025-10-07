<input type="hidden" name="added_by" value="{{ auth('admin')->id() }}">

<div class="row g-3"> 
    <div class="mb-3">
        <label>اختر الملعب</label>
        <select id="stadium" name="stadium_id" class="form-control">
            <option value="">-- اختر الملعب --</option>
            @foreach($stadiums as $stadium)
                <option value="{{ $stadium->id }}"
                    {{ old('stadium_id', $item->hall?->pending_vendor_id ?? '') == $stadium->id ? 'selected' : '' }}>
                    {{ $stadium->club_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>اختر الصالة</label>
        <select id="hall" name="hall_id" class="form-control">
            <option value="">-- اختر الصالة --</option>
                @if(\Route::currentRouteName() == 'hall_discounts.create')

            <option value="all" {{ old('hall_id', $item->hall_id ?? '') == 'all' ? 'selected' : '' }}>اختر الكل</option>
            @endif
            @if(isset($item) && $item->hall?->pending_vendor) 
                @foreach($item->hall?->pending_vendor->halls as $hall)
                    <option value="{{ $hall->id }}"
                        {{ old('hall_id', $item->hall_id ?? '') == $hall->id ? 'selected' : '' }}>
                        {{ $hall->name_ar }} ( {{ $hall->price_per_hour }} / ساعة )
                    </option>
                @endforeach
            @endif
        </select>
    </div>

    <div class="mb-3">
        <label>نوع الخصم</label>
        <select name="discount_type" class="form-control">
            <option value="amount" {{ old('discount_type', $item->discount_type ?? '') == 'amount' ? 'selected' : '' }}>مبلغ ثابت</option>
            <option value="percent" {{ old('discount_type', $item->discount_type ?? '') == 'percent' ? 'selected' : '' }}>نسبة مئوية</option>
        </select>
    </div>
    <div class="mb-3">
        <label>قيمة الخصم</label>
        <input type="number" step="1" min="1" name="discount_value" class="form-control"
               value="{{ old('discount_value', $item->discount_value ?? '') }}">
    </div>
    <div class="mb-3">
        <label>من تاريخ</label>
        <input type="date" name="start_date" class="form-control"
               value="{{ old('start_date', $item->start_date ?? date('Y-m-d')) }}">
    </div>
    <div class="mb-3">
        <label>إلى تاريخ</label>
        <input type="date" name="end_date" class="form-control"
               value="{{ old('end_date', $item->end_date ?? date('Y-m-d')) }}">
    </div>
</div>                            

<div class="order-action mt-4 d-flex gap-3">                
    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm">
        <i class="fa-regular fa-floppy-disk"></i> @lang('main.save')
    </button>
    <button type="reset" class="btn btn-danger px-5 rounded-pill shadow-sm">
        <i class="fa-solid fa-rotate-left"></i> @lang('main.reset')
    </button>
</div>


@push('custom-js')
<script>
    const stadiums = @json($stadiums);
    let hallSelect = document.getElementById('hall');
    function resetHallOptions() {
        hallSelect.innerHTML = `
            <option value="">-- اختر الصالة --</option>
            <option value="all">اختر الكل</option>
        `;
    }
    document.getElementById('stadium').addEventListener('change', function () {
        let stadiumId = this.value;
        resetHallOptions();
        if (stadiumId) {
            let stadium = stadiums.find(s => s.id == stadiumId);
            if (stadium && stadium.halls && stadium.halls.length > 0) {
                stadium.halls.forEach(hall => {
                    hallSelect.innerHTML += `<option value="${hall.id}">${hall.name_ar} ( ${hall.price_per_hour} / ساعة )</option>`;
                });
            } else {
                console.warn("لا توجد صالات لهذا الملعب.");
            }
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        let oldHallId = "{{ old('hall_id', $item->hall_id ?? '') }}";
        let oldStadiumId = "{{ old('stadium_id', $item->stadium_id ?? '') }}";

        if (oldStadiumId) {
            document.getElementById('stadium').value = oldStadiumId;
            let event = new Event('change');
            document.getElementById('stadium').dispatchEvent(event);
            setTimeout(() => {
                if (oldHallId) hallSelect.value = oldHallId;
            }, 300);
        }
    });
</script>
@endpush
