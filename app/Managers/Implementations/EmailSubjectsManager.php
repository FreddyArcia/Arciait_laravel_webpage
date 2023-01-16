<?php

namespace App\Managers\Implementations;

use App\Managers\Contracts\IEmailSubjectsManager;
use App\Models\ContactFormSubmitSubject;
use Illuminate\Database\Eloquent\Collection;

class EmailSubjectsManager implements IEmailSubjectsManager
{

    /**
     * @inheritDoc
     */
    public function getAll(): Collection
    {
        return ContactFormSubmitSubject::all();
    }
}
