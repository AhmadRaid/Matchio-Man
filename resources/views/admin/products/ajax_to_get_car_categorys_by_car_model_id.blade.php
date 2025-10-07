@push('custom-js')
    <!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>-->

    <script>
        $(document).ready(function() {
            $('#car_model_id').change(function() {
                let model_id = $(this).val();
                $("#car_category_id").html('');
                // alert(model_id);
                $.ajax({
                    url: '{{URL("/admin/ajax_to_get_car_categorys_by_car_model_id")}}',
                    type: 'post',
                    data: 'model_id=' + model_id + '&_token={{ csrf_token() }}',
                    success: function(result) {
                        $('#car_category_id').html(
                            '<option hidden="" value="">أختر موديل السياره</option>'
                        );
                        $('#car_category_id').append(result)
                    }
                });
                // alert(result)
            });
        });
    </script>
@endpush