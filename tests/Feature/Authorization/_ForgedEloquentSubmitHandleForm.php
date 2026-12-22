<?php

namespace Kompo\Tests\Feature\Authorization;

use Kompo\Form;
use Kompo\Tests\Models\User;

class _ForgedEloquentSubmitHandleForm extends Form
{
    public $model = User::class;

    public function handle()
    {
    }

    public function render()
    {
        return _Input('Name')->name('name');
    }
}
