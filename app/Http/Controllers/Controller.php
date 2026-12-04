<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function responseReturn(string $type, string $flashType = '', mixed $res = null, string $route = '', mixed $data = null, ?int $delay = null, bool $extraUpdate = false, bool $customMessage = false, ?string $slug = null): JsonResponse
    {
        $response = [
            'status' => (bool) $res,
            'type' => $type,
            'flash_type' => $flashType,
            'message' => '',
            'description' => '',
            'data' => $data,
            'id' => (! is_array($data) && $data !== '' ? $data : 0),
            'slug' => $slug,
            'redirect_to' => $route,
            'redirect_class' => $flashType,
            'delay' => $delay ?? 2000, // default 2 seconds,
        ];

        switch ($type) {
            case 'create':
                if ($res) {
                    if ($customMessage === true) {
                        $response['message'] = $res;
                    } elseif ($customMessage === false) {
                        $response['message'] = generateCrudTitle('save', 'successfully');
                    } else {
                        $response['message'] = generateCrudTitle('save', 'unsuccessfully');
                    }
                } else {
                    $response['message'] = generateCrudTitle('save', 'unsuccessfully');
                }
                break;
            case 'update':
                $updated = false;
                if ($res instanceof Model) {
                    $updated = $res->wasChanged() || $extraUpdate === true;
                } elseif (is_bool($res)) {
                    $updated = $res === true;
                }
                if ($updated) {
                    $response['status'] = true;
                    $response['message'] = generateCrudTitle('update', 'successfully');
                } else {
                    $response['status'] = true;
                    $response['flash_type'] = 'info';
                    $response['message'] = __('no_data_updated');
                }
                break;
            case 'delete':
                $response['message'] = $res ? generateCrudTitle('delete', 'successfully') : generateCrudTitle('delete', 'unsuccessfully');
                break;
            case 'change':
                $response['message'] = $res ? generateCrudTitle('Status Change', 'successfully') : generateCrudTitle('status_change', 'unsuccessfully');
                break;
            case 'error':
                $response['status'] = false;
                $response['message'] = is_string($res) ? $res : __('Something went wrong');
                break;
            default:
                // fallback (custom messages like login, validation, etc.)
                $response['status'] = (bool) $res;
                $response['message'] = is_string($res) ? $res : ($res ? 'Successfull' : 'Failed');
                break;
        }
        $response['description'] = $response['message'];

        return response()->json($response);
    }

    public function responseWithSuccess(mixed $data, int $status = 200): JsonResponse
    {
        return response()->json(
            [
                'data' => $data,
                'success' => 1,
                'error' => 0,
                'status' => $status,
            ]
        );
    }

    public function responseWithError(string $message, int $status = 422): JsonResponse
    {
        return response()->json(
            [
                'data' => [],
                'success' => 0,
                'error' => 1,
                'error_message' => [$message],
                'status' => $status,
            ]
        );
    }
}
