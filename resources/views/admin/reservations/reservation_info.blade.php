<div class="row g-3 my-4">
    <div class="col-12">
        <div class="card h-100">
            <div class="card-header d-flex gap-2">
                <h4 class="card-title">العميل</h4>
                <select name="client_options" id="client_options" class="select2 form-select w-auto">
                    <option value="">خيارات العميل</option>
                    <option value="1">طلبات العميل</option>
                    <option value="2">حظر العميل</option>
                </select>
            </div>
            <div class="card-body">
                <div class="d-flex gap-3">
                    <div class="user-img">
                        @if($reservation->user?->getFirstMediaUrl('photo_profile','thumb'))
                        <img loading="lazy" class="avatar" src="{{$reservation->user->getFirstMediaUrl('photo_profile','thumb')}}" alt="{{$reservation->user?->name}}" id="photo">
                        @else
                        <img loading="lazy" class="avatar" src="{{url('site/images/profile_user_avatar_icon.webp')}}" alt="{{$reservation->user?->name}}" id="photo">
                        @endif
                    </div>
                    <div class="user-date-wrapper d-flex flex-column gap-2">
                        <h5 class="user-name">{{$reservation->user?->name}}</h5>
                        @if ($reservation->user_address?->mobile)
                        <a href="tel:{{$reservation->user_address?->mobile}}" class="user-phone">+01{{$reservation->user_address?->mobile }}</a>
                        @endif
                        <div class="user-contacts d-flex  gap-3">
                        <div class="contant copy-text p-0 breservation-0">
                            <input type="hidden" class="text" value="david@stylus.co.za">
                            <button class="bg-transparent breservation-0 p-0"><i class="fa fa-clone text-dark"></i></button>
                        </div>
                        {{--<a href="https://api.whatsapp.com/send?phone={{$reservation->user_address?->mobile }}" class="contant">
                            <i class="bi bi-whatsapp"></i>
                        </a>--}}
                        <a href="{{url('/admin/chat/?user_id='.$reservation->user_id)}}" class="contant">
                            <i class="bi bi-chat-left-text"></i>
                        </a>
                        @if($reservation->user?->email)
                        <a href="mailto:{{$reservation->user?->email}}" class="contant">
                            <i class="bi bi-envelope"></i>
                        </a>
                        @endif
                        @if($reservation->user?->mobile)
                        <a href="tel:{{$reservation->user?->mobile}}" class="contant">
                            <i class="bi bi-telephone"></i>
                        </a>
                        @endif
                        </div>
                        <div class="user-completed-reservation">
                        <i class="bi bi-cart"></i>
                        <span>{{$reservation->user?->completed_reservation}} طلب مكتمل</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>