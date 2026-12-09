<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $product){
        parent::__construct($product);
    }

    public function paginate(int $perPage=10){
        return $this->model->with('category')->latest()->paginate($perPage);
    }

    public function findById($id){
        return $this->model->with('category')->findOrFail($id);
    }
}