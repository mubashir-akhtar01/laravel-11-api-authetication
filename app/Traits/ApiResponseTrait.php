<?php
namespace App\Traits;

trait ApiResponseTrait
{
    public function sendResponse($result, $message)
    {
        $response = [
            'success'  => true,
            'message' => $message,
        ];

        if(!empty($result)){
            $response['data'] = $result;
        }

        return response()->json($response,200);
    }

    public function sendError($error, $errorMessage=[], $code='404')
    {
        $response=[
            'success'  => false,
            'message'    => $error,
        ];

        if(!empty($errorMessage)){
            $response['errors'] = $errorMessage;
        }

        return response()->json($response,$code);
    }
}
