<?php

namespace App\Services\Admin\Cms;

use App\Repositories\ContactMessageRepository;
use Illuminate\Database\Eloquent\Model;

class ContactMessageService
{
    public function find(int $id): Model
    {
        return ContactMessageRepository::findWithHandler($id);
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function markHandled(int $id): array
    {
        $contactMessage = ContactMessageRepository::findOrFail($id);

        ContactMessageRepository::markHandled($contactMessage, (int) auth('admin')->id());

        return ['type' => 'change', 'flashType' => 'success', 'message' => __('Message marked as handled'), 'route' => route('admin.contact-message.show', $contactMessage->id), 'data' => null, 'delay' => 1000];
    }
}
