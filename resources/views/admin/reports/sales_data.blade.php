@if($sales['sales']->count() > 0)
<div class="card">
    <div class="card-header">
        <p class="m-0">
            <span>
                إجمالي الحجوزات : {{$sales['grand_total']}}
                {{__('main.'.$period)}}
            </span>
            <span>( {{$sales['sales']->count()}} )</span>
        </p>
    </div>
    <div class="card-body">
        <table class="table mb-0 tbl-server-info text-center">
                    <thead>
                        <tr>
                            <th>order_no</th>
                            <th>user_name</th>
                            <th>club_name</th>
                            <th>total</th>
                            <th>status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales['sales'] as $val)
                        <tr>
                            <td><a href="{{route('reservations.show', $val->id)}}">{{$val->order_no}}</a></td>
                            <td>{{$val->user?->name}}</td>
                            <td>{{$val->hall?->pending_vendor?->club_name}}</td>
                            <td>{{$val->total}} @lang('main.riyal')</td>
                            <td>{{$val->status}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
    </div>
</div>
@else
    <img>
    @lang('main.no recent result')
@endif