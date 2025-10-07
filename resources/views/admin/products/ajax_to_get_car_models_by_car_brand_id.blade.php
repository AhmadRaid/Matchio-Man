@push('custom-js')
    <!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>-->

    <script>
        $(document).ready(function() {
            $('#brand_id').change(function() {
                let brand_id = $(this).val();
                $("#car_model_id").html('');
                // alert(brand_id);
                $.ajax({
                    url: '{{URL("/admin/ajax_to_get_car_models_by_car_brand_id")}}',
                    type: 'post',
                    data: 'brand_id=' + brand_id + '&_token={{ csrf_token() }}',
                    success: function(result) {
                        $('#car_model_id').html(
                            '<option hidden="" value="">أختر موديل السياره</option>'
                        );
                        $('#car_model_id').append(result)
                    }
                });
                // alert(result)
            });
        });
    </script>
@endpush