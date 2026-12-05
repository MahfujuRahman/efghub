<?php

namespace Database\Factories;

use App\Enums\AccountTypeEnum;
use App\Enums\ApplicationStatusEnum;
use App\Models\AccountApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AccountApplication>
 */
class AccountApplicationFactory extends Factory
{
    /**
     * A new individual draft with the pre-check answered.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => AccountTypeEnum::Individual,
            'status' => ApplicationStatusEnum::Draft,
            'data' => ['precheck' => ['country_of_residence' => 'GB', 'nationality' => 'GB', 'is_adult' => true]],
        ];
    }

    public function corporate(): static
    {
        return $this->state(fn (): array => [
            'type' => AccountTypeEnum::Corporate,
            'data' => ['precheck' => ['country_of_incorporation' => 'GB', 'legal_form' => 'limited_company', 'held_by_company' => 'no', 'is_registered' => true]],
        ]);
    }

    /**
     * Every data step of an individual application filled in (documents still to upload).
     */
    public function completed(): static
    {
        return $this->state(fn (): array => [
            'current_step' => 'review',
            'data' => [
                'precheck' => ['country_of_residence' => 'GB', 'nationality' => 'GB', 'is_adult' => true],
                'personal' => ['full_name' => 'Alex Example', 'date_of_birth' => '1990-04-01', 'nationality' => 'GB', 'country_of_residence' => 'GB', 'mobile' => '+44 20 0000 0000', 'occupation' => 'Engineer'],
                'address' => ['line1' => '1 Example Street', 'line2' => null, 'city' => 'London', 'postal_code' => 'EC1A 1AA', 'country' => 'GB'],
                'documents' => ['id_type' => 'passport', 'id_number' => 'X1234567', 'id_issuing_country' => 'GB', 'id_expiry_date' => now()->addYears(5)->toDateString()],
                'declarations' => ['source_of_funds' => 'salary', 'expected_monthly_deposits' => 'under_10k', 'is_pep' => 'no', 'tax_residence' => 'GB', 'confirm_true' => true],
            ],
        ]);
    }

    public function submitted(): static
    {
        return $this->state(fn (): array => [
            'status' => ApplicationStatusEnum::Submitted,
            'reference' => 'APP-'.now()->format('Y').'-'.fake()->unique()->numerify('######'),
            'submitted_at' => now(),
        ]);
    }
}
