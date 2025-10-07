<input type="number" name="added_by" value="{{ Auth::guard('admin')->user()->id }}" class="form-control" hidden>
<div class="row g-3 mb-4"> 
    <input type="hidden" name="page" value="{{ request('page') }}" class="form-control">

    @if(\Route::currentRouteName() == 'products.edit')
    <input type="hidden" class="product_id" value="{{$product->id}}">
    @endif
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title">@lang('main.products.product_values')</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-sm p-0 px-1 btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                </div>
            </div>
            <div class="card-body">   
                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="box-wrapper">
                            <label for="categorys_image" class="form-label">@lang('main.products.products_image') </label>
                            <div class="box">
                                <div class="js--image-preview">
                                    @if($product->getFirstMediaUrl('products_image','thumb'))
                                    <img loading="lazy" class="cursor-img" data-toggle="modal" data-target="#exampleModal{{ $product->id }}" id="image" src="{{$product->getFirstMediaUrl('products_image','thumb')}}" alt="@lang('main.NoImageUploaded')">
                                    @include('admin.components.modal_photo', [
                                    'image' => $product->getFirstMediaUrl('products_image','thumb'),
                                    'id' => $product->id,
                                    ])
                                    @endif
                                </div>
                                <div class="upload-options">
                                    <label>
                                        <input type="file" id="products_image" name="products_image" class="image-upload" accept="image/*" />
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                 
                    <div class="col-md-12">                      
                        <div class="form-group">
                            <label>@lang('main.products.status') </label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ $product->status == 'pending' ? 'selected' : '' }}>@lang('main.products.pending')</option>
                                <option value="shared_onsite" {{ $product->status == 'shared_onsite' ? 'selected' : '' }}>@lang('main.products.shared_onsite')</option>
                                <option value="rejected" {{ $product->status == 'rejected' ? 'selected' : '' }}>@lang('main.products.rejected')</option>
                            </select>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>  
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="is_in_home"> @lang('main.products.is_in_home')</label>
                            <select name="is_in_home" class="form-select">
                                <option value="yes" @if($product->is_in_home == 'yes') selected @endif>@lang('main.yes')</option>
                                <option value="no" @if($product->is_in_home == 'no') selected @endif>@lang('main.no')</option>
                            </select>
                        </div>
                    </div> 
                </div>
            </div>
        </div>                        
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title">@lang('main.products.product_informations')</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-sm p-0 px-1 btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                </div>
            </div>
            <div class="card-body row g-3">
                <div class="col-6">
                    <label>@lang('main.products.car_model_year')</label>
                    <select name="car_model_year" class="form-control form-select" required>
                        <option hidden="">اختر سنة الصنع</option>
                        @for($i = date('Y', strtotime('+1 year')); $i >= 1990; $i--)
                        <option value="{{ $i }}" @if ($i == old('car_model_year') or $product->car_model_year == $i ) selected @endif>
                        {{ $i }}</option>
                        @endfor
                    </select>
                </div> 

                <div class="col-6">
                    <label for="car_brand">@lang('main.products.car_brand')</label>
                    <select name="car_brand_id" class="form-control select2" id="brand_id"  required>
                        <option hidden>@lang('main.choose') @lang('main.products.car_brand')</option>
                        @foreach (\App\Models\CarBrand::where('brand_status','enable')->get() as $brand)
                            <option value="{{ $brand->id }}" @if ($brand->id == old('car_brand') or $product->car_brand_id == $brand->id) selected @endif>
                                {{ $brand->brand_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <label for="car_model">@lang('main.products.car_model')</label>
                    <select name="car_model_id" class="form-control form-select select2" required id="car_model_id">
                        @if ($product->car_model)
                        <option value="{{ $product->car_model_id }}" selected>
                                {{ $product->car_model?->model_name }}
                        </option>
                        @else
                        <option hidden="">اختر الموديل</option>
                        @endif
                    </select>
                </div>
                <div class="col-md-6">                      
                    <div class="form-group">
                        <label>@lang('main.products.type') </label>
                        <select name="type" class="form-select">
                            <option value="new" {{ $product->type == 'new' ? 'selected' : '' }}>@lang('main.products.new')</option>
                            <option value="used" {{ $product->type == 'used' ? 'selected' : '' }}>@lang('main.products.used')</option>
                        </select>
                        <div class="help-block with-errors"></div>
                    </div>
                </div> 
                <div class="col-md-6">                      
                    <div class="form-group">
                        <label>@lang('main.products.fuel_type') </label>
                        <select name="fuel_type" class="form-select">
                            <option value="gasoline" {{ $product->fuel_type == 'gasoline' ? 'selected' : '' }}>@lang('main.products.gasoline')</option>
                            <option value="diesel" {{ $product->fuel_type == 'diesel' ? 'selected' : '' }}>@lang('main.products.diesel')</option>
                            <option value="electric" {{ $product->fuel_type == 'electric' ? 'selected' : '' }}>@lang('main.products.electric')</option>
                            <option value="hybrid" {{ $product->fuel_type == 'hybrid' ? 'selected' : '' }}>@lang('main.products.hybrid')</option>
                        </select>
                        <div class="help-block with-errors"></div>
                    </div>
                </div> 
                <div class="col-md-12">                      
                    <div class="form-group">
                        <label>@lang('main.products.car_kilometers')<span class="text-danger">*</span></label>
                        <input type="text" name="car_kilometers" value="{{ old('car_kilometers', $product->car_kilometers) }}" class="form-control @error('car_kilometers') is-invalid @enderror" id="car_kilometers" placeholder="" >
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                <div class="col-md-12">                      
                    <div class="form-group">
                        <label>@lang('main.products.name_ar')<span class="text-danger">*</span></label>
                        <input type="text" name="name_ar" value="{{ old('name_ar', $product->name_ar) }}" class="form-control @error('name_ar') is-invalid @enderror" id="name_ar" placeholder="" >
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                <div class="col-md-12">                      
                    <div class="form-group">
                        <label>@lang('main.products.price') @lang('main.products.by riyal')<span class="text-danger">*</span></label>
                        <input type="number" min="1" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror" id="price" placeholder="" >
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                <div class="col-md-12">                      
                    <div class="form-group">
                        <label>@lang('main.products.description_ar')</label>
                        <textarea rows="10" type="text" name="description_ar" class="form-control @error('description_ar') is-invalid @enderror" id="description_ar">{{ old('description_ar', $product->description_ar) }}</textarea>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
               
            </div>
        </div>
        <div class="card my-3">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title">@lang('main.products.products_images')</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-sm p-0 px-1 btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                </div>
            </div>
            <div class="card-body">
                <div class="upload-wrapper mb-3">
                    <div class="upload__box">
                        <div class="upload__btn-box">
                            <button type="button" class="upload__btn d-inline-block">
                                <i class="bi bi-cloud-upload text-muted fs-1"></i>
                                <h5 class="upload__box_title">
                                Drag and Drop Your Files to Start Transfer
                                </h5>
    
                                <p class="upload__box_text text-muted m-0">Or click here</p>
                                <input type="file" accept="images/*" name="document[]" multiple="" data-max_length="20" class="upload__inputfile">
                            </button>
                        </div>
                        
                        <div class="upload__img-wrap row g-3 row-cols-lg-5">
                            @if($product->getFirstMediaUrl('document','thumb'))
                                @foreach($product->getMedia('document') as $key => $media)
                                <?php $imageUrl=url('/storage/products_images/'.$media->id.'/'.$media->file_name);?>
                                <div class="col">
                                    <div class='upload__img-box'>
                                        <div 
                                        data-number='{{$key+1}}' 
                                        data-file='{{$media->file_name}}' 
                                        class='img-bg'>
                                            <div class='upload__img-close'></div>
                                            <img src="{{$imageUrl}}" >
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="order-action mt-4 d-flex gap-3 justify-content-center">                
    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm"><i class="fa-regular fa-floppy-disk"></i> @lang('main.save')</button>
    <button type="reset" class="btn btn-danger px-5 rounded-pill shadow-sm"><i class="fa-solid fa-rotate-left"></i> @lang('main.reset')</button>
</div>