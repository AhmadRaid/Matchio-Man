 <!-- reservation notes -->
                <div class="card my-3">
                    <div class="card-header">
                        <h4 class="card-title">ملاحظات العميل</h4>
                    </div>
                    <div class="card-body">
                        @if($reservation->notes)
                        <p class="mb-2">{{$reservation->notes}}</p>
                        @else
                        <p class="mb-2">لا توجد ملاحظات</p>
                        @endif
                        <form method="post" action="{{route('reservations.updateNotesToOrder')}}">
                            @csrf
                            <input type="hidden" name="reservation_id" value="{{$reservation->id}}">
                            <textarea class="form-control" id="reservation_notes" placeholder="" required name="add_notes"></textarea>
                            <button type="submit" class="btn btn-primary mt-2">@lang('main.save changes')</button>
                        </form>
                    </div>
                </div>
                @if(\Route::currentRouteName() == 'reservations.show')
                <!-- reservation history -->
                <div class="card reservation_history">
                    <div class="card-header">
                        <h4 class="card-title">سجل الطلب</h4>
                    </div>
                    <div class="card-body">
                        <div class="steps">
                            <ol>
                                @forelse($reservation_logs as $log)
                                <li>
                                    <div class="status-icon">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                    <div class="history-step">
                                        <div>
                                            <h5>{{$log->description}}</h5>
                                            @if ($log->properties)
                                            @php
                                                $properties = json_decode($log->properties, true);
                                            @endphp
                                            @if (is_array($properties))
                                                @foreach ($properties as $key => $value)
                                            @if ($key == 'attributes' && isset($value['assign_to']))
                                                <p class="m-0">Attributes assign_to: {{ $value['assign_to'] }}</p>
                                            @elseif ( $key == 'old' && isset($value['assign_to']))
                                                <p class="m-0">old assign_to: {{ $value['assign_to'] }}</p>

                                            @elseif ($key == 'attributes' && isset($value['status']))
                                                <p class="m-0">Attributes status: {{ $value['status'] }}</p>
                                            @elseif ( $key == 'old' && isset($value['status']))
                                                <p class="m-0">old status: {{ $value['status'] }}</p>
                                            @elseif ($key == 'attributes' && isset($value['notes']))
                                                <p class="m-0">Attributes notes: {{ $value['notes'] }}</p>
                                            @elseif ( $key == 'old' && isset($value['notes']))
                                                <p class="m-0">old notes: {{ $value['notes'] }}</p>

                                            @endif
                                
                                            @endforeach
                                            @else
                                                <p class="m-0">{{ $log->properties }}</p> <!-- In case it's not a valid JSON -->
                                            @endif
                                            @else
                                                <p class="m-0">No properties available</p>
                                            @endif
                                            <p>{{ $log->created_at }}</p>
                                        </div>
                                        @if(optional($properties['attributes'])['status'])
                                        <div class="status-tag {{$properties['attributes']['status']}}">
                                            <i class="highlight"></i>
                                            <p class="status-tag__txt">{{ __('main.reservations.'.$properties['attributes']['status'])}}</p>
                                        </div>
                                        @else
                                        <div class="status-tag {{$reservation->status}}">
                                            <i class="highlight"></i>
                                            <p class="status-tag__txt">{{ __('main.reservations.'.$reservation->status)}}</p>
                                        </div>
                                        @endif
                                    </div>
                                </li>                    
                                @empty
                                <span>@lang('main.no logs')</span>
                                @endforelse
                                {!! $reservation_logs->links() !!}
                            </ol>
                        </div>
                    </div>
                </div>
                @endif
