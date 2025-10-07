<!-- reservation products -->
<div class="all-products">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">المنتجات</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table m-0">
                  
                </table>
            </div>
        </div>
    </div>
    
</div>
<!-- reservation summary -->
<div class="card mt-3">
    <div class="card-header"> 
        <h4 class="card-title">
            @lang('main.reservations.reservation summary')
        </h4>
    </div>
    <div class="card-body">
        <div class="d-flex gap-2 align-items-center justify-content-between breservation-bottom m-0 pb-3">
            <span>@lang('main.reservations.payment_type') </span>
            <span>{{__('main.reservations.'.$reservation->payment_type)}}</span>
        </div>
        <div class="d-flex gap-2 align-items-center justify-content-between breservation-bottom m-0 py-3">
            <span>@lang('main.reservations.total_cart') </span>
            <span id="productsPrice">{{$reservation->total}} @lang('main.egp')</span>
        </div>
        
      
    </div>
</div>
<script type="text/javascript">
      function calculateDiscount() {
        let discountPercentage = parseFloat(document.getElementById("discountInput").value) || 0;
        let originalTotal = parseFloat({{$reservation->grand_total}}); 
        let discountAmount = (discountPercentage / 100) * originalTotal;
        let finalTotal = originalTotal - discountAmount;

        document.getElementById("price_after_discount").value = finalTotal.toFixed(2);
        document.getElementById("finalPrice").innerText = finalTotal.toFixed(2) + " @lang('main.egp')";
    }
</script>