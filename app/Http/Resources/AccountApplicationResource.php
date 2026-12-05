<?php

namespace App\Http\Resources;

use App\Models\AccountApplication;
use App\Models\ApplicationDocument;
use App\Support\ApplicationForm;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The customer's own application, answers included. Only ever returned to its owner.
 *
 * @mixin AccountApplication
 */
class AccountApplicationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'editable' => $this->isDraft(),
            'steps' => ApplicationForm::steps($this->type),
            'current_step' => $this->current_step,
            'data' => (object) ($this->data ?? []),
            'documents' => $this->documents->map(fn (ApplicationDocument $document): array => [
                'id' => $document->id,
                'document_type' => $document->document_type->value,
                'label' => $document->document_type->label(),
                'status' => $document->status->value,
                'status_label' => $document->status->label(),
                'name' => $document->media?->original_file,
                'size' => (int) $document->media?->size,
                'mime' => $document->media?->variants['mime'] ?? null,
                'uploaded_at' => $document->created_at?->toIso8601String(),
            ])->values(),
            'required_documents' => array_map(fn ($type): array => ['type' => $type->value, 'label' => $type->label()], ApplicationForm::requiredDocuments($this->resource)),
            'missing' => $this->isDraft() ? ApplicationForm::missing($this->resource) : [],
            'signature' => $this->signature ? [
                'signer_name' => $this->signature->signer_name,
                'signed_at' => $this->signature->signed_at->toIso8601String(),
                'agreement_version' => $this->signature->agreement_version,
                'has_pdf' => $this->signature->pdf_media_id !== null,
            ] : null,
            'submitted_at' => $this->submitted_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
