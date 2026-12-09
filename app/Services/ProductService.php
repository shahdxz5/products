<?php

namespace App\Services;

use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    protected ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository){
        $this->productRepository=$productRepository;
    }

    public function getAll(){
        return $this->productRepository->paginate();
    }

    public function getById(int $id){
        return $this->productRepository->findById($id);
    }

    public function create(array $data){
        if (isset($data['image'])) {
            $data['image']=$data['image']->store('products', 'public');
        }

        return $this->productRepository->create($data);
    }

    public function update(int $id, array $data){
        if (isset($data['image'])) {
            $product =$this->productRepository->findById($id);

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image']=$data['image']->store('products','public');
        }

        return $this->productRepository->update($id,$data);
    }

    public function delete(int $id): void{
        $product= $this->productRepository->findById($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $this->productRepository->delete($id);
    }
}