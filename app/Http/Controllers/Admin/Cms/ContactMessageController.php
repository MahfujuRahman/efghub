<?php

namespace App\Http\Controllers\Admin\Cms;

use App\DataTables\Admin\ContactMessageDataTable;
use App\Http\Controllers\Controller;
use App\Services\Admin\Cms\ContactMessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Website contact form submissions: list, read and mark handled.
 */
class ContactMessageController extends Controller
{
    public function __construct(private readonly ContactMessageService $contactMessageService) {}

    public function index(ContactMessageDataTable $dataTable): JsonResponse|View|Response
    {
        return $dataTable->render('admin.cms.contact-message.index', ['title' => 'Contact messages']);
    }

    public function show(int $id): View
    {
        $contactMessage = $this->contactMessageService->find($id);

        return view('admin.cms.contact-message.show', ['title' => 'Contact message', 'contactMessage' => $contactMessage]);
    }

    public function markHandled(int $id): JsonResponse
    {
        $result = $this->contactMessageService->markHandled($id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }
}
