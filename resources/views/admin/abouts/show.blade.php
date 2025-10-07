@extends('admin.index')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-5 fw-bold" style="color: var(--main)">@lang('main.Showitem') {{ $item->item_name }}</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('items.index') }}"
                                    class="btn btn-primary">@lang('main.ShowAllitems')</a></li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-group col-sm-10">
                                    <label for="name"> @lang('main.AdminName')</label>
                                    <span>{{ $item->admin->name }}</span>
                                </div>

                                <div class="form-group col-sm-10">
                                    <label for="name"> @lang('main.itemName')</label>
                                    <input type="text" name="name" value="{{ $item->item_name }}"
                                        class="form-control" id="name" readonly>
                                </div>

                                <div class="form-group col-sm-10">
                                    <label for="email">@lang('main.itemImage')</label>
                                    <img class="cursor-img" data-toggle="modal" data-target="#exampleModal{{$item->id}}" src="{{ url("$item->item_image") }}" width="7%">
                                      <!-- Modal -->
                            @include('admin.components.modal_photo',['image' => url("$item->item_image"), 'id' => $item->id])
    
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
