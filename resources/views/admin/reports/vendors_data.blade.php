@if($sales['sales']->count() > 0)
    @include('admin.partials.search_part', ['route' => route('reports.index') ,'type' => 'vendors', 'report_period' => $period])
    <div class="card">
        <div class="card-header">
            <p class="m-0">
                <span>
                    إجمالي المبيعات علي المنتحات المباعة بالفعل
                    {{__('main.'.$period)}}
                </span>
                <span>( {{$sales['sales']->count()}} )</span>
            </p>
        </div>
        <div class="card-body">
            <table class="table mb-0 tbl-server-info text-center">
                    <thead>
                        <tr>
                            <th>vendor_name</th>
                            <th>store_name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales['sales'] as $val)
                        <tr>
                            <td>{{$val->full_name}}</td>
                            <td>{{$val->club_name}}</td>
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