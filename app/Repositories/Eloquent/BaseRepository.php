<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class BaseRepository implements BaseRepositoryInterface
{
    protected $model;

    public function __construct(Model $model){
        $this->model = $model;
    }

    public function paginate(int $perPage = 10){
        return $this->model->latest()->paginate($perPage);
    }

    public function findById($id){
        return $this->model->findOrFail($id);
    }

    public function create(array $data){
        return $this->model->create($data);
    }

    public function update($id, array $data){
        $record = $this->findById($id);
        $record->update($data);

        return $record;
    }

    public function delete($id){
        return $this->findById($id)->delete();
    }
}