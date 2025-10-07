    @if(\Route::currentRouteName() == 'pending_vendors.create')
<input type="number" name="added_by" value="{{ Auth::guard('admin')->user()->id }}" class="form-control" hidden>
@else
<input type="hidden" name="added_by" value="{{$item->added_by}}">
@endif

<div class="row g-3">  
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.pending_vendors.full_name') <span class="text-danger">*</span></label>
            <input type="text" name="full_name" value="{{ old('full_name', $item->full_name) }}" class="form-control @error('full_name') is-invalid @enderror" id="full_name" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>

    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.pending_vendors.club_name') <span class="text-danger">*</span></label>
            <input type="text" name="club_name" value="{{ old('club_name', $item->club_name) }}" class="form-control @error('club_name') is-invalid @enderror" id="club_name" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.pending_vendors.city_name') <span class="text-danger">*</span></label>
            <select class="form-select" name="location_id">
                <option value="" hidden>@lang('main.pending_vendors.city_name')</option>
                @foreach(\App\Models\Location::get() as $value)
                    <option value="{{$value->id}}" @if($value->id == $item->location_id || $value->id == request('location_id')) selected @endif>{{$value->name}}</option>
                @endforeach
            </select>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.pending_vendors.sport_type') <span class="text-danger">*</span></label>
            <select class="form-control" name="sport_type" id="sport_type" required>
                <option value="">@lang('main.choose')</option>
                <option value="football" @if(old('sport_type', $item->sport_type) == 'football') selected @endif>@lang('main.pending_vendors.football')</option>
                <option value="paddle" @if(old('sport_type', $item->sport_type) == 'paddle') selected @endif>@lang('main.pending_vendors.paddle')</option>
                <option value="both" @if(old('sport_type', $item->sport_type) == 'both') selected @endif>@lang('main.pending_vendors.both')</option>
            </select>
            <div class="help-block with-errors"></div>
        </div>
        <div id="football_halls" style="display:none;" class="mt-2">
            <label>@lang('main.pending_vendors.football_halls_count')</label>
            <input type="number" min="1" step="1" name="football_halls_count" value="{{ old('football_halls_count', $item->football_halls_count ?? 1) }}" class="form-control">
        </div>
        <div id="paddle_halls" style="display:none;" class="mt-2">
            <label>@lang('main.pending_vendors.paddle_halls_count')</label>
            <input type="number" min="1" step="1" name="paddle_halls_count" value="{{ old('paddle_halls_count', $item->paddle_halls_count ?? 1) }}" class="form-control">
        </div>

    </div>

    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.pending_vendors.mobile') <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="text" name="mobile" value="{{ old('mobile', $item->mobile) }}" class="form-control @error('mobile') is-invalid @enderror" id="mobile" placeholder="91234567" pattern="^(9[0-9]{7}|7[0-9]{7})$" title="Enter a valid Omani mobile number (8 digits, starting with 7 or 9)" required>
                <button type="button" class="pass input-group-text" toggle="#mobile">
                    968+
                </button>
            </div>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.pending_vendors.another_mobile')</label>
            <div class="input-group">
                <input type="text" name="another_mobile" value="{{ old('another_mobile', $item->another_mobile) }}" class="form-control @error('another_mobile') is-invalid @enderror" id="another_mobile" placeholder="91234567" pattern="^(9[0-9]{7}|7[0-9]{7})$" title="Enter a valid Omani mobile number (8 digits, starting with 7 or 9)">
                <button type="button" class="pass input-group-text" toggle="#another_mobile">
                    968+
                </button>
            </div>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">

            <label class="float-start">@lang('main.pending_vendors.email') <span class="text-danger">*</span></label>
            <input type="email" name="email" value="{{ old('email', $item->email) }}" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" 
           name="shifts" 
           id="shifts" 
           value="1"
           {{ old('shifts', $item->shifts ?? 0) ? 'checked' : '' }}>
    <label class="form-check-label" for="shifts">
        هل تريد إضافة تسعير الوقت عبارة عن فترتين (نهار وليل)  ؟
    </label>

    @if($item->shifts == 1)
        <a href="{{route('settings.workingHours',['user_id' => $item->id])}}">اضغط هنا لمشاهدة أوقات العمل</a>
    @endif
</div>

   <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" 
           name="supports_products" 
           id="supports_products" 
           value="1"
           {{ old('supports_products', $item->supports_products ?? 0) ? 'checked' : '' }}>
    <label class="form-check-label" for="supports_products">
        هل تريد إضافة منتجات للملاعب؟
    </label>
</div>

<div class="col-md-12" id="products_section" style="display: none;">
    <div class="card statistic mb-3">
        <h5>اختر المنتجات الإضافية</h5>
        <div class="mb-2">
    @foreach(\App\Models\Category::get() as $product)
    @php
        $selectedProduct = collect(old('products', $item->products ?? []))
            ->firstWhere('title', $product->title);
    @endphp
    <div class="form-check mb-2">
        <input class="form-check-input product-checkbox"
               type="checkbox"
               name="products[{{ $product->id }}][checked]"
               id="product_{{ $product->id }}"
               @if($selectedProduct) checked @endif>

        <label class="form-check-label" for="product_{{ $product->id }}">
            {{ $product->title }} (السعر الأصلي: {{ $product->price }})
        </label>

        {{-- سعر مخصص --}}
        <input type="number"
               name="products[{{ $product->id }}][price]"
               class="form-control form-control-sm d-inline-block ms-2 product-price-input"
               style="width: 120px;"
               placeholder="سعر مخصص"
               value="{{ $selectedProduct['price'] ?? '' }}"
               @if(!$selectedProduct) disabled @endif>

        {{-- العنوان --}}
        <input type="hidden" name="products[{{ $product->id }}][title]" value="{{ $product->title }}">
    </div>
@endforeach

        </div>
    </div>
</div>
<div class="col-md-12">                      
                    <div class="form-group">
                        <label>@lang('main.products.map_location')</label>
                        <textarea rows="10" type="text" name="map_location" class="form-control @error('map_location') is-invalid @enderror" id="map_location">{{ old('map_location', $item->map_location) }}</textarea>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
<div class="col-md-12">                      
                    <div class="form-group">
                        <label>@lang('main.products.description_ar')</label>
                        <textarea rows="10" type="text" name="description_ar" class="form-control @error('description_ar') is-invalid @enderror" id="description_ar">{{ old('description_ar', $item->description_ar) }}</textarea>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>

<div class="col-md-12">                      
                    <div class="form-group">
                        <label>@lang('main.products.description_en')</label>
                        <textarea rows="10" type="text" name="description_en" class="form-control @error('description_en') is-invalid @enderror" id="description_en">{{ old('description_en', $item->description_en) }}</textarea>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                <div class="col-md-6">    
                    <div class="form-group">
                        <label class="float-start">@lang('main.pending_vendors.avg_price') <span class="text-danger">*</span></label>
                        <input type="number" min="1" step="0.1" name="avg_price" value="{{ old('avg_price', $item->avg_price) }}" class="form-control @error('avg_price') is-invalid @enderror" id="avg_price" placeholder="" required>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                 <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.pending_vendors.avg_rate') <span class="text-danger">*</span></label>
            <input type="number" min="1" step="0.1" max="5" name="avg_rate" value="{{ old('avg_rate', $item->avg_rate) }}" class="form-control @error('avg_rate') is-invalid @enderror" id="avg_rate" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
</div> 
                           
<div class="order-action mt-4 d-flex gap-3">                
    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm"><i class="fa-regular fa-floppy-disk"></i> @lang('main.save')</button>
    <button type="reset" class="btn btn-danger px-5 rounded-pill shadow-sm"><i class="fa-solid fa-rotate-left"></i> @lang('main.reset')</button>
</div>

@push('custom-js')
<script>
function toggleProductsSection() {
        if ($('#supports_products').is(':checked')) {
            $('#products_section').show();
        } else {
            $('#products_section').hide();
        }
    }

    $(document).ready(function() {
        toggleProductsSection(); 
        $('#supports_products').on('change', toggleProductsSection);
    });
    
function toggleHallsInputs() {
    const type = $('#sport_type').val();

    $('#football_halls').hide();
    $('#paddle_halls').hide();

    if (type === 'football') {
        $('#football_halls').show();
    } else if (type === 'paddle') {
        $('#paddle_halls').show();
    } else if (type === 'both') {
        $('#football_halls').show();
        $('#paddle_halls').show();
    }
}
$(document).on('change', '.product-checkbox', function() {
    let input = $(this).closest('.form-check').find('.product-price-input');
    if ($(this).is(':checked')) {
        input.prop('disabled', false);
    } else {
        input.prop('disabled', true).val('');
    }
});

$(document).ready(function() {
    toggleHallsInputs();
    $('#sport_type').on('change', toggleHallsInputs);
});
</script>
@endpush
