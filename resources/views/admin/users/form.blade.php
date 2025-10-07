
@if(request()->route()->getName() == 'users.edit')
<input type="number" name="user_id" value="{{ $user->id }}" class="form-control" hidden>
@endif
<input type="hidden" name="account_type" value="{{request('account_type')}}">
<input type="hidden" name="added_by" value="{{auth('admin')->user()->id}}">
<div class="card">
            <div class="card-header">
                <h4 class="card-title">المعلومات الشخصية</h4>
            </div> 
            <div class="card-body">
                <div class="row gy-3">
        
                    @if(! request('pending_vendor'))
                    <div class="col-7 col-lg-auto">
                        <div class="box-wrapper">
                            <label for="photo_profile" class="form-label">@lang('main.users.photo_profile')</label>
                            <div class="box">
                                <div class="js--image-preview">
                                    @if($user->getFirstMediaUrl('photo_profile','thumb'))
                                        <img src="{{$user->getFirstMediaUrl('photo_profile','thumb')}}">
                                    @endif
                                </div>
                                <div class="upload-options">
                                    <label>
                                        <input type="file" id="photo_profile" name="photo_profile" class="image-upload" accept="image/*" />
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-0 col-lg-6"></div>
                    @endif
                    <div class="col-md-6">
                        <label for="name"> @lang('main.'.request('account_type').'.name')</label><span class="text-danger">*</span>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="form-control  @error('name') is-invalid @enderror" id="name" placeholder="@lang('main.users.name')">
                    </div>
                    <div class="col-md-6">
                        <label for="mobile"> @lang('main.'.request('account_type').'.mobile')</label><span class="text-danger">*</span>
                        <div class="input-group">
                            <input type="text" name="mobile" value="{{ old('mobile', $user->mobile) }}" class="form-control @error('mobile') is-invalid @enderror" id="mobile" placeholder="91234567" pattern="^(9[0-9]{7}|7[0-9]{7})$" title="Enter a valid Omani mobile number (8 digits, starting with 7 or 9)" required>
                            <button type="button" class="pass input-group-text" toggle="#mobile">
                                968+
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="email"> @lang('main.'.request('account_type').'.email')</label>
                        @if(request('account_type') != 'users')
                        <span class="text-danger">*</span>
                        @endif
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror"
                            id="email" placeholder="@lang('main.users.email')">
                    </div>

                
                    @if(request('account_type') == 'admins')
                    @if($user->id != auth('admin')->user()->id)
                        <div class="col-md-6">
                            <label for="roles_name">@lang('main.AdminRole')</label><span class="text-danger">*</span>
                            <select name="roles_name[0]" class="form-select @error('roles_name') is-invalid @enderror" required>
                                <option value="">@lang('main.SelecteAdminRole')</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}"
                                        {{ isset($userRole) && $role->name == $userRole ? 'selected' : '' }}>{{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <input type="hidden" name="roles_name[0]" value="{{$userRole}}"/>
                        @endif
                    
        
                    @elseif(request('account_type') == 'users')
                    <input type="hidden" name="roles_name[0]" value="users"/>
                    @elseif(request('account_type') == 'vendors')
                    <input type="hidden" name="roles_name[0]" value="vendors"/>
                    @elseif(request('account_type') == 'subadmins')
                    <input type="hidden" name="roles_name[0]" value="subadmins"/>
                    <input type="hidden" readonly name="parent_id" value="{{auth('admin')->user()->id}}"/>
        
                    @endif
        
                    @if(!($user?->id == auth('admin')->id()))
                    <div class="col-md-6">
                        <label for="password"> @lang('main.password')</label><span class="text-danger">*</span>
                        <div class="input-group">
                            <input type="password" name="password" value=""
                                class="form-control @error('password') is-invalid @enderror" id="password"
                                placeholder="@lang('main.users.password')">
                            <button type="button" class="pass input-group-text" toggle="#password">
                                <i class="bi bi-lock"></i>
                            </button>
                        </div>
                    </div>
                    @endif
                   
                    
                </div>
        
                <div class="order-action mt-3 d-flex gap-3">                
                    <button type="submit" class="btn btn-primary px-5 shadow-sm"><i class="fa-regular fa-floppy-disk"></i> @lang('main.save')</button>
                </div>
            </div>
        </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let userTypeSelect = document.querySelector('[name="user_type"]');
        let agencyWrapper = document.getElementById('agency_number_wrapper');
        function toggleAgencyField() {
            if (userTypeSelect.value === 'agent') {
                agencyWrapper.style.display = 'block';
            } else {
                agencyWrapper.style.display = 'none';
            }
        }
        toggleAgencyField();
        userTypeSelect.addEventListener('change', toggleAgencyField);
    });
</script>

