<?php

namespace App\Observers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($product)
            ->withProperties([
                'product_id' => $product->id,
                'name'       => $product->product_name,
            ])
            ->log('create_product');
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($product)
            ->withProperties([
                'old' => $product->getOriginal(),
                'new' => $product->getChanges(),
            ])
            ->log('update_product');
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($product)
            ->withProperties([
                'product_id' => $product->id,
                'name'       => $product->product_name,
            ])
            ->log('delete_product');
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Product $product): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($product)
            ->withProperties([
                'product_id' => $product->id,
                'name'       => $product->product_name,
            ])
            ->log('restore_product');
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Product $product): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($product)
            ->withProperties([
                'product_id' => $product->id,
                'name'       => $product->product_name,
            ])
            ->log('force_delete_product');
    }
}
