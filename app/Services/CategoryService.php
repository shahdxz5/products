<?php

namespace App\Services;

use App\Repositories\Contracts\CategoryRepositoryInterface;

class CategoryService
{
    protected CategoryRepositoryInterface $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository){
        $this->categoryRepository = $categoryRepository;
    }

    public function getAll(){
        return $this->categoryRepository->paginate();
    }

    public function getById(int $id){
        return $this->categoryRepository->findById($id);
    }

    public function create(array $data){
        return $this->categoryRepository->create($data);
    }

    public function update(int $id, array $data){
        return $this->categoryRepository->update($id, $data);
    }

   public function delete(int $id): void{
    $category = $this->categoryRepository->findById($id);

    if ($category->products()->exists()) {
        throw new \InvalidArgumentException('Cannot delete a category that still has products');
    }

    $this->categoryRepository->delete($id);
}
}