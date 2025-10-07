@extends('admin.index')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <div class="container-fluid">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <div>
                @include('admin.partials.breadcrumb')
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12 col-md-12 card">
            <ul class="nav nav-pills mb-3 user-pills" id="pills-tab" role="tablist">
              <li class="nav-item mt-3 ms-3 mb-3">
                <a class="nav-link active" id="pills-user_notifies-tab" data-bs-toggle="pill" data-bs-target="#pills-user_notifies" type="button" role="tab" aria-controls="pills-user_notifies" aria-selected="true">
                  <i class="fa fa-paperclip"></i> @lang('main.send user_notifies')
                </a>
              </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
              <div class="tab-pane fade active show" id="pills-user_notifies" role="tabpanel" aria-labelledby="pills-user_notifies-tab">
                <form method="post" action="{{ route('fcm_notifications.store', ['user_type' => 'user']) }}">
                  @csrf

                  <div class="form-group col-sm-10" id="user-choose">
                    <label>@lang('main.choose')</label><br/>

                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="choose_user" id="choose_all" value="0" checked>
                      <label class="form-check-label" for="choose_all">@lang('main.select all users')</label>
                    </div>

                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="choose_user" id="choose_specific" value="1">
                      <label class="form-check-label" for="choose_specific">@lang('main.select specific users')</label>
                    </div>

                    <div class="mt-3" id="users_select_box" style="display: none;">
                      <label for="show-case">@lang('main.users.users')</label>
                      <select name="user_id[]" multiple class="form-control select2" id="show-case">
                        @foreach($users as $user)
                          <option value="{{ $user->id }}">
                            @lang('main.users.name'): {{ $user->name }} / @lang('main.users.mobile'): {{ $user->mobile }}
                          </option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="form-group col-sm-10 mt-3">
                    <label for="title">عنوان البريد المرسل <span class="text-danger">*</span></label>
                    <input type="text" name="title" required value="{{ old('title') }}" class="form-control" id="title">
                  </div>

                  <div class="form-group col-sm-10 mt-3">
                    <label for="body">محتوى البريد</label>
                    <textarea name="body" class="form-control" id="body" placeholder="@lang('main.enter body')">{{ old('body') }}</textarea>
                  </div>

                  <div class="form-group col-sm-10 mt-3">
                    <button type="submit" class="btn btn-success">@lang('main.send')</button>
                  </div>
                </form>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>
  </div>
</div>
@push('custom-js')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const chooseAll = document.getElementById('choose_all');
    const chooseSpecific = document.getElementById('choose_specific');
    const selectBox = document.getElementById('users_select_box');

    function toggleSelectBox() {
      if (chooseSpecific.checked) {
        selectBox.style.display = 'block';
      } else {
        selectBox.style.display = 'none';
      }
    }
    chooseAll.addEventListener('change', toggleSelectBox);
    chooseSpecific.addEventListener('change', toggleSelectBox);
    toggleSelectBox();
  });
</script>
@endpush

@endsection
