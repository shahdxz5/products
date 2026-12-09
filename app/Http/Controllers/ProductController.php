<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService= $productService;
    }

    public function index(): JsonResponse
    {
        return response()->json(
            $this->productService->getAll()
        );
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(
            $this->productService->getById($id)
        );
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product=$this->productService->create($request->validated());

        return response()->json([
            'message'=> 'Product created',
            'data'=> $product,
        ], 201);
    }

    public function update(UpdateProductRequest $request,int $id): JsonResponse
    {
        $product=$this->productService->update($id,$request->validated());

        return response()->json([
            'message'=> 'Product updated',
            'data' => $product,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->productService->delete($id);

        return response()->json([
            'message'=>'Product deleted',
        ]);
    }
}
