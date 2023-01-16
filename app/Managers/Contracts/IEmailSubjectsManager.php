<?php

namespace App\Managers\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface IEmailSubjectsManager
{
    /**
     * returns a collection
     * @return Collection
     */
    public function getAll(): Collection ;
}
