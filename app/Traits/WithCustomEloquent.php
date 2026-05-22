<?php

namespace App\Traits;

trait WithCustomEloquent
{
    protected $eloquentObjects = [];

    protected $models;
    protected $eloquents = [];

    public function __construct($models, $eloquents)
    {
        $this->models = $models;
        $this->eloquents = $eloquents;
    }

    public function formatEloquent()
    {
        foreach ($this->models as $model) {
            foreach ($this->eloquents as $eloquent) {
                $eloquentObject = $eloquent;
                $eloquentObject->id = $model->id;
                $eloquentObject->name = $model->name;
                $eloquentObject->email = $model->email;
                $eloquentObject->order_count = $model->order_count;
            }
            
            $eloquentObjects[] = $eloquentObject;
        }
    }
}