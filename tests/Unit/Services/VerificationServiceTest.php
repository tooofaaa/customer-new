<?php

/*
|--------------------------------------------------------------------------
| VerificationServiceTest — pure state-machine logic
|--------------------------------------------------------------------------
| getVerificationState() only reads properties of the passed entity object.
| No DB access, no Laravel application needed — plain Pest tests.
|
| Entity model is simulated with an anonymous class that exposes the three
| relevant properties: status, deleted_at, onboarding_status.
|--------------------------------------------------------------------------
*/

use SpWms\Core\Services\VerificationService;

/** Build a simple entity stub with the given property values. */
function entityWith(string $status, ?string $deletedAt, string $onboardingStatus): object
{
    return new class ($status, $deletedAt, $onboardingStatus) {
        public string  $status;
        public ?string $deleted_at;
        public string  $onboarding_status;

        public function __construct(string $status, ?string $deletedAt, string $onboardingStatus)
        {
            $this->status            = $status;
            $this->deleted_at        = $deletedAt;
            $this->onboarding_status = $onboardingStatus;
        }
    };
}

// ── Priority 1: suspended — overrides everything else ────────────────────

test('suspended status returns "suspended" regardless of onboarding_status', function () {
    $entity = entityWith('Suspended', null, 'approved');

    expect(VerificationService::getVerificationState($entity))->toBe('suspended');
});

test('soft-deleted entity (deleted_at set) returns "suspended"', function () {
    $entity = entityWith('Active', '2024-01-01 00:00:00', 'approved');

    expect(VerificationService::getVerificationState($entity))->toBe('suspended');
});

test('suspended + deleted_at both set still returns "suspended"', function () {
    $entity = entityWith('Suspended', '2024-01-01', 'declined');

    expect(VerificationService::getVerificationState($entity))->toBe('suspended');
});

// ── Priority 2: approved onboarding → "verified" ─────────────────────────

test('approved onboarding_status returns "verified"', function () {
    $entity = entityWith('Active', null, 'approved');

    expect(VerificationService::getVerificationState($entity))->toBe('verified');
});

// ── Priority 3: submitted → "submitted" ──────────────────────────────────

test('submitted onboarding_status returns "submitted"', function () {
    $entity = entityWith('Active', null, 'submitted');

    expect(VerificationService::getVerificationState($entity))->toBe('submitted');
});

// ── Priority 4: declined → "declined" ────────────────────────────────────

test('declined onboarding_status returns "declined"', function () {
    $entity = entityWith('Active', null, 'declined');

    expect(VerificationService::getVerificationState($entity))->toBe('declined');
});

// ── Priority 5: anything else → "pending" (incomplete default) ───────────

test('incomplete onboarding_status returns "pending"', function () {
    $entity = entityWith('Active', null, 'incomplete');

    expect(VerificationService::getVerificationState($entity))->toBe('pending');
});

test('unknown/empty onboarding_status falls through to "pending"', function () {
    $entity = entityWith('Active', null, '');

    expect(VerificationService::getVerificationState($entity))->toBe('pending');
});

// ── Helper methods ────────────────────────────────────────────────────────

test('isVerified returns true only for approved entities', function () {
    $approved  = entityWith('Active', null, 'approved');
    $submitted = entityWith('Active', null, 'submitted');

    expect(VerificationService::isVerified($approved))->toBeTrue()
        ->and(VerificationService::isVerified($submitted))->toBeFalse();
});

test('states() returns all five states in priority order', function () {
    expect(VerificationService::states())->toBe([
        'suspended',
        'verified',
        'submitted',
        'declined',
        'pending',
    ]);
});

// ── Case sensitivity guards ───────────────────────────────────────────────

test('status check is case-sensitive: "suspended" (lowercase) is NOT suspended', function () {
    // getVerificationState compares === 'Suspended' (capital S)
    $entity = entityWith('suspended', null, 'incomplete');

    expect(VerificationService::getVerificationState($entity))->toBe('pending');
});
