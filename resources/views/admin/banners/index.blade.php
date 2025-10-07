@extends('admin.index')
@push('custom-css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@section('content')
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                {{-- search part --}}
                @include('admin.partials.breadcrumb')
            </div>
            <div class="content">
                @include('admin.partials.search_part', ['route' => route($model.'.index')])
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            @lang('main.'.$model.'.'.$model)
                            <b>({{$result->total()}})</b>
                        </h3>
                    </div>
                    <div class="card-body px-0">
                        <div id="crud-table-container">
                        <form method="post" action="{{route('settings.updateLanding')}}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                         <div class="col-md-12">
                             <label for="banner_title_ar"> @lang('main.settings.banner_title') (@lang('main.ar'))</label>
                             <textarea type="text" name ="banner_title_ar" class="form-control" id="banner_title_ar" placeholder="@lang('main.settings.banner_title') (@lang('main.ar'))">{{old('banner_title_ar',$settings->banner_title_ar)}}</textarea>
                         </div>
    
                         <div class="col-md-12">
                             <label for="banner_title_en"> @lang('main.settings.banner_title') (@lang('main.en'))</label>
                             <textarea type="text" name ="banner_title_en" class="form-control" id="banner_title_en" placeholder="@lang('main.settings.banner_title') (@lang('main.en'))">{{old('banner_title_en',$settings->banner_title_en)}}</textarea>
                         </div>


                        <div class="col-md-12">
                             <label for="banner_text_ar"> @lang('main.settings.banner_text') (@lang('main.ar'))</label>
                             <textarea type="text" name ="banner_text_ar" class="form-control" id="banner_text_ar" placeholder="@lang('main.settings.banner_text') (@lang('main.ar'))">{{old('banner_text_ar',$settings->banner_text_ar)}}</textarea>
                         </div>
    
                         <div class="col-md-12">
                             <label for="banner_text_en"> @lang('main.settings.banner_text') (@lang('main.en'))</label>
                             <textarea type="text" name ="banner_text_en" class="form-control" id="banner_text_en" placeholder="@lang('main.settings.banner_text') (@lang('main.en'))">{{old('banner_text_en',$settings->banner_text_en)}}</textarea>
                         </div>



                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn btn-success">حفظ</button>
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        </div>
                      </form>
                        </div>         
                    </div>         
                </div>
            </div>
        </div>
    </div>
@endsection