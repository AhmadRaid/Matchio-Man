<input type="number" name="added_by" value="{{ Auth::guard('admin')->user()->id }}" class="form-control" hidden>
                    <div class="col-7 col-lg-auto">
                        <div class="box-wrapper">
                            <label for="logo" class="form-label">@lang('main.abouts.abouts_image') <span class="text-danger">*</span></label>
                            <div class="box">
                                <div class="js--image-preview">
                                    @if($item->getFirstMediaUrl('abouts_image','thumb'))
                                        <img src="{{$item->getFirstMediaUrl('abouts_image','thumb')}}">
                                    @endif
                                </div>
                                <div class="upload-options">
                                    <label>
                                        <input type="file" id="abouts_image" name="abouts_image" class="image-upload" accept="image/*" />
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-0 col-lg-6"></div>

 <div class="col-md-6">
                        <label for="title_ar"> @lang('main.abouts.title') @lang('main.ar')</label><span class="text-danger">*</span>
                        <input type="text" name="title_ar" value="{{ old('title_ar', $item->title_ar) }}"
                            class="form-control @error('title_ar') is-invalid @enderror" id="title_ar" placeholder="">
                    </div>
                    <div class="col-md-6">
                        <label for="title_en"> @lang('main.abouts.title') @lang('main.en')</label><span class="text-danger">*</span>
                        <input type="text" name="title_en" value="{{ old('title_en', $item->title_en) }}"
                            class="form-control @error('title_en') is-invalid @enderror" id="title_en" placeholder="">
                    </div>
<div class="form-group col-md-12">
  <label for="description_ar">@lang('main.abouts.description') (@lang('main.ar'))</label>
  <textarea rows="5" name="description_ar" class="form-control summernote" id="description_ar" placeholder="">{{old('description_ar',$item->description_ar)}}</textarea>
</div>
<div class="form-group col-md-12">
  <label for="description_en">@lang('main.abouts.description') (@lang('main.en'))</label>
  <textarea rows="5" name="description_en" class="form-control summernote" id="description_en" placeholder="">{{old('description_en',$item->description_en)}}</textarea>
</div><div class="col-sm-6">
    <div class="form-group">
        <label for="status"> @lang('main.abouts.status')</label><span class="text-danger">*</span>
        <select name="status" class="form-select">
            <option value="show" @if($item->status == 'show') selected @endif>@lang('main.show')</option>
            <option value="hide" @if($item->status == 'hide') selected @endif>@lang('main.hide')</option>
        </select>
    </div>


     <div class="form-group">
        <label for="in_home"> @lang('main.abouts.in_home')</label><span class="text-danger">*</span>
        <select name="in_home" class="form-select">
            <option value="yes" @if($item->in_home == 'yes') selected @endif>@lang('main.yes')</option>
            <option value="no" @if($item->in_home == 'no') selected @endif>@lang('main.no')</option>
        </select>
    </div>
</div> 
<div class="form-group col-sm-10">
    <button type="submit" class="btn btn-success">@lang('main.save')</button>
</div>
