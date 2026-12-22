<?php

namespace Kompo\Tests\Feature\Authorization;

use Illuminate\Auth\Access\AuthorizationException;
use Kompo\Core\KompoInfo;
use Kompo\Exceptions\NotFoundKompoActionException;
use Kompo\Http\Requests\KompoFormRequest;
use Kompo\Tests\EnvironmentBoot;

class SubmitAuthorizationTest extends EnvironmentBoot
{
    /** @test */
    public function submit_is_unauthorized_for_eloquent_forms()
    {
        $this->assert_unauthorized_submit(_SubmitUnauthorizedEloquentForm::boot());
    }

    /** @test */
    public function submit_is_unauthorized_for_handle_forms()
    {
        $this->assert_unauthorized_submit(_SubmitUnauthorizedHandleForm::boot());
    }

    /** @test */
    public function a_forged_eloquent_submit_is_refused_on_a_form_with_a_handle_method()
    {
        // A form that defines handle() always renders a 'handle-submit' button, so an
        // 'eloquent-submit' aimed at it is forged and must never reach eloquentSave().
        $this->expectException(AuthorizationException::class);

        $this->withoutExceptionHandling()
            ->kompoAction(_ForgedEloquentSubmitHandleForm::boot(), 'eloquent-submit', ['name' => 'forged']);
    }

    /** @test */
    public function submit_cannot_be_handled_for_traditional_forms()
    {
        $this->expectException(NotFoundKompoActionException::class);

        $this->withoutExceptionHandling()->submit(_SubmitUnauthorizedSubmitToForm::boot());
    }

    /** @test */
    public function submit_unauthorized_in_controller_for_traditional_forms()
    {
        \Route::post('submit-route', function (KompoFormRequest $request) {});

        $this->expectException(AuthorizationException::class);

        $this->withoutExceptionHandling()->withHeaders(
            KompoInfo::arrayFromElement(_SubmitUnauthorizedSubmitToForm::boot())
        )->post('submit-route');
    }

    /** ------------------ PRIVATE --------------------------- */
    private function assert_unauthorized_submit($objClass)
    {
        $this->expectException(AuthorizationException::class);

        $this->withoutExceptionHandling()->submit($objClass);
    }
}
