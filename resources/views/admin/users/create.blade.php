@extends('admin.index')
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                @include('admin.partials.breadcrumb')
            </div><!-- /.content-header -->
            <!-- Main content -->
            <section class="content">
                @include('admin.layouts.alerts')
                <form method="post" action="{{ route('users.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('admin.users.form')
                </form>
            </section>
        </div><!-- /.container-fluid -->
    </div>
@endsection
@push('custom-js')
<script type="text/javascript">
   $(document).ready(function () {
             $(document).on('change','#category-dd',function(e){
                var idcategory = $(e.target).val();
                $("#gate-dd").html('');
                $.ajax({
                    url: "{{url('admin/user-fetch-gate')}}",
                    type: "POST",
                    data: {
                        category_id: idcategory,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (data) {
                        $(".gates").html('');
                        $(".gates").html(data.options);
                    }
                });
            });
    });
</script>
@endpush