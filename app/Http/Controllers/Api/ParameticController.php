<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Managers\Contracts\IEmailSubjectsManager;
use App\Models\AbstractStatusCode;
use App\Models\ApiJsonResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParameticController extends Controller
{
    private $emailSubjectsManager;
    public function __construct(IEmailSubjectsManager $emailSubjectsManager)
    {
        $this->emailSubjectsManager=$emailSubjectsManager;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function listEmailSubjects (Request $request): \Illuminate\Http\JsonResponse
    {
        $response=new ApiJsonResponse();
        $response->has_error=false;
        $response->data=$this->emailSubjectsManager->getAll();
        $response->status_code=AbstractStatusCode::OK;
        return response()->json($response);
    }
}
