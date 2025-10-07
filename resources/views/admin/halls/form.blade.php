<input type="number" name="added_by" value="{{ id('admin') }}" class="form-control" hidden>
<div class="row g-3"> 
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.categorys.title') (@lang('main.ar')) <span class="text-danger">*</span></label>
            <input type="text" name="title_ar" value="{{ old('title_ar', $item->title_ar) }}" class="form-control @error('title_ar') is-invalid @enderror" id="title_ar" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.categorys.title') (@lang('main.en')) <span class="text-danger">*</span></label>
            <input type="text" name="title_en" value="{{ old('title_en', $item->title_en) }}" class="form-control @error('title_en') is-invalid @enderror" id="title_en" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label for="status"> @lang('main.categorys.status')</label><span class="text-danger">*</span>
            <select name="status" class="form-select">
                <option value="show" @if($item->status == 'show') selected @endif>@lang('main.show')</option>
                <option value="hide" @if($item->status == 'hide') selected @endif>@lang('main.hide')</option>
            </select>
        </div>
    </div> 

    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.categorys.price') (@lang('main.riyal')) <span class="text-danger">*</span></label>
            <input type="text" name="price" value="{{ old('price', $item->price) }}" class="form-control @error('price') is-invalid @enderror" id="price" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.categorys.no_months_ads')<span class="text-danger">*</span></label>
            <input type="number" min="1" name="no_months_ads" value="{{ old('no_months_ads', $item->no_months_ads) }}" class="form-control @error('no_months_ads') is-invalid @enderror" id="no_months_ads" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label>
                @lang('main.categorys.features')
            </label>
            @php
                $selectedFeatures = old('features', $item->features ?? []);
            @endphp
            
            <div class="form-check">
              <input type="checkbox" name="features[]" value="1" id="features_1"
                     class="form-check-input @error('features') is-invalid @enderror"
                     {{ in_array("1", $selectedFeatures) ? 'checked' : '' }}>
              <label for="features_1" class="form-check-label">@lang('main.fixed_ad')</label>
            </div>
            
            <div class="form-check">
              <input type="checkbox" name="features[]" value="2" id="features_2"
                     class="form-check-input @error('features') is-invalid @enderror"
                     {{ in_array("2", $selectedFeatures) ? 'checked' : '' }}>
              <label for="features_2" class="form-check-label">@lang('main.banner_ad')</label>
            </div>
            @error('features')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>


    <div class="form-group col-md-6">
      <label for="description_ar">@lang('main.categorys.description') (@lang('main.ar'))</label>
      <textarea rows="5" name="description_ar" class="form-control summernote" id="description_ar" placeholder="">{{old('description_ar',$item->description_ar)}}</textarea>
  </div>
  <div class="form-group col-md-6">
      <label for="description_en">@lang('main.categorys.description') (@lang('main.en'))</label>
      <textarea rows="5" name="description_en" class="form-control summernote" id="description_en" placeholder="">{{old('description_en',$item->description_en)}}</textarea>
  </div>
</div>                            
<div class="order-action mt-4 d-flex gap-3">                
    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm"><i class="fa-regular fa-floppy-disk"></i> @lang('main.save')</button>
    <button type="reset" class="btn btn-danger px-5 rounded-pill shadow-sm"><i class="fa-solid fa-rotate-left"></i> @lang('main.reset')</button>
</div>