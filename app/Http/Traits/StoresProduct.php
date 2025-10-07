<?php
namespace App\Http\Traits;

use App\Models\Product;

trait StoresProduct
{
    public function storeProductLogic($request)
    {
        $data = $request->except('_token','products_image','document','page');

        $product = Product::create($data + [
            'status' => 'shared_onsite',
            'added_by' => auth()->id(), 
        ]);

        if ($request->hasFile('products_image') && $request->file('products_image')->isValid()) {
            $this->convertImageToWebp($request->file('products_image'), $product, 'products_image', 'products');
        }

        if ($request->document) {
            foreach ($request->document as $file) {
                $product->addMedia($file)->toMediaCollection('document', 'products_images');
            }
        }

        return $product;
    }
    
    public function updateProductLogic($product,$request)
    {
          $data = $request->except('_token','products_image','document','page');
        if(request()->hasFile('products_image') && request()->file('products_image')->isValid())
        {
            $product->clearMediaCollection('products_image');
            $this->convertImageToWebp(request('products_image'),$product,'products_image','products');
        }
        if($request->document){
            foreach ($request->document as $file) {
                if (count($media) === 0 || !in_array($file, $media)) {
                    $product->addMedia( $file)->toMediaCollection('document','products_images');
                }
            }
        }
        $product->update($data);
        return $product;
    }
}
