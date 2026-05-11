<?php

namespace App\Services;

use App\Models\School;
use Illuminate\Support\Facades\Http;

class StudentMatchService
{
    /**
     * Given a school and a freeform reference string like "John Doe ADM123",
     * call the school's matching endpoint and return [percentage, reason|null].
     *
     * On any failure, this method THROWS an exception.
     *
     * @throws \RuntimeException|\InvalidArgumentException
     */
    public static function computeMatching(School $school, ?string $reference): array
    {
        try {
            if (empty($reference) || trim((string) $reference) === '') {
                throw new \InvalidArgumentException('reference is empty');
            }

            if (empty($school->base_url)) {
                throw new \InvalidArgumentException('school base_url is empty');
            }

            // Split and drop extra whitespace-only parts
            $parts = preg_split('/\s+/', trim($reference), -1, PREG_SPLIT_NO_EMPTY);
            if (!$parts || count($parts) < 2) {
                throw new \InvalidArgumentException('reference must include at least first_name and admission_no');
            }

            $firstName   = $parts[0] ?? null;
            $lastName    = $parts[1] ?? null;
            $admissionNo = $parts[2] ?? ($parts[1] ?? null);

            $endpoint = rtrim($school->base_url, '/') . '/Api/matchingstudent';

            $response = Http::asForm()->post($endpoint, [
                'first_name'   => $firstName,
                'last_name'    => (count($parts) >= 3) ? $lastName : null,
                'admission_no' => $admissionNo,
            ]);

            if (!$response->ok()) {
                throw new \RuntimeException('matching endpoint returned status ' . $response->status());
            }

            $json = $response->json();
            if (!is_array($json)) {
                throw new \RuntimeException('invalid JSON response from matching endpoint');
            }

            $trueCount  = 0;
            $trueCount += !empty($json['is_first_name']) ? 1 : 0;
            $trueCount += !empty($json['is_last_name']) ? 1 : 0;
            $trueCount += !empty($json['is_admission_no']) ? 1 : 0;
            $percentage = (int) round(($trueCount / 3) * 100);
            return [$percentage, null];

            }
         catch (\Throwable $e) {
             return [null, $e->getMessage()];
         }
    }
}
