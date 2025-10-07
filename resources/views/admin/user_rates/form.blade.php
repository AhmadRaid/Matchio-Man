<div class="row g-3"> 
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.user_rates.name') <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name', $item->name) }}" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="" required>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.user_rates.star') <span class="text-danger">*</span></label>
            <select class="form-control" name="star">
                <option value="">@lang('main.choose')</option>
                <option value="1" @if(1 == $item->star) selected @endif>1</option>
                <option value="2" @if(2 == $item->star) selected @endif>2</option>
                <option value="3" @if(3 == $item->star) selected @endif>3</option>
                <option value="4" @if(4 == $item->star) selected @endif>4</option>
                <option value="5" @if(5 == $item->star) selected @endif>5</option>
            </select>
            <div class="help-block with-errors"></div>
        </div>
    </div>
    <div class="col-md-6">                      
        <div class="form-group">
            <label class="float-start">@lang('main.user_rates.note') <span class="text-danger">*</span></label>
            <textarea name="note" class="form-control @error('note') is-invalid @enderror" id="note" placeholder="" required>{{ old('note', $item->note) }}</textarea>
            <div class="help-block with-errors"></div>
        </div>
    </div>
</div>                            
<div class="order-action mt-4 d-flex gap-3">                
    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm"><i class="fa-regular fa-floppy-disk"></i> @lang('main.save')</button>
    <button type="reset" class="btn btn-danger px-5 rounded-pill shadow-sm"><i class="fa-solid fa-rotate-left"></i> @lang('main.reset')</button>
</div>