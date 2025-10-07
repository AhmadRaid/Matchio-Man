<div class="row g-3"> 
    <div class="col-md-6">                      
        <label>اختر الملعب</label>
        <select id="stadium" name="pending_vendor_id" class="form-control">
            <option value="">-- اختر الملعب --</option>
            @foreach($stadiums as $stadium)
                <option value="{{ $stadium->id }}"
                    {{ old('pending_vendor_id', $item->pending_vendor_id ?? '') == $stadium->id ? 'selected' : '' }}>
                    {{ $stadium->club_name }}
                </option>
            @endforeach
        </select>
    </div>
    
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.loyalty_rules.required_bookings') <span class="text-danger">*</span></label>
            <input type="number" min="0" name="required_bookings" value="{{ old('required_bookings', $item->required_bookings) }}" class="form-control @error('required_bookings') is-invalid @enderror" id="required_bookings" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.loyalty_rules.discount_percent') <span class="text-danger">*</span></label>
            <input type="number" min="0" name="discount_percent" value="{{ old('discount_percent', $item->discount_percent) }}" class="form-control @error('discount_percent') is-invalid @enderror" id="discount_percent" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.loyalty_rules.validity_days') <span class="text-danger">*</span></label>
            <input type="number" min="0" name="validity_days" value="{{ old('validity_days', $item->validity_days) }}" class="form-control @error('validity_days') is-invalid @enderror" id="validity_days" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
</div>

<div class="mt-4">
    <h5>📌 معاينة نظام الولاء</h5>
    <p id="loyaltyPreview" class="text-primary fw-bold"></p>
</div>

<div class="order-action mt-4 d-flex gap-3">                
    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm"><i class="fa-regular fa-floppy-disk"></i> @lang('main.save')</button>
    <button type="reset" class="btn btn-danger px-5 rounded-pill shadow-sm"><i class="fa-solid fa-rotate-left"></i> @lang('main.reset')</button>
</div>

@push('custom-js')
<script>
    function updatePreview() {
        let stadium   = $("#stadium option:selected").text();
        let required  = $("#required_bookings").val();
        let discount  = $("#discount_percent").val();
        let validity  = $("#validity_days").val();

        if(stadium && required && discount && validity) {
            $("#loyaltyPreview").text(
                `📍 عند حجز ${stadium} عدد ${required} مرات، يحصل العميل في المرة التالية على خصم ${discount}% من سعر الساعة الأصلي. 
                صالح للاستخدام لمدة ${validity} يوم من تاريخ الحصول عليه.`
            );
        } else {
            $("#loyaltyPreview").text("➡️ املأ الحقول لرؤية شكل نظام الولاء");
        }
    }
    $(document).on("input change", "#stadium, #required_bookings, #discount_percent, #validity_days", updatePreview);
    $(document).ready(updatePreview);
</script>
@endpush