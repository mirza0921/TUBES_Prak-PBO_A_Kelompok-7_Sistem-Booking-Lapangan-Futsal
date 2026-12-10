<?php
namespace App\Services;
abstract class BaseService {
    protected function success(string $message, mixed $data = null, int $status = 200) {
        return response()->json(['success'=>true,'message'=>$message,'data'=>$data],$status);
    }
}
