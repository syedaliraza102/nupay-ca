<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceStudent;
use App\Models\Student;
use App\Models\SchoolSession;
use App\Models\SchoolClass;
use App\Models\SchoolSection;
use App\Models\StudentSession;
use Illuminate\Support\Facades\DB;
use Exception;

class InvoiceStudentService
{
    /**
     * Create InvoiceStudent records for an invoice based on session/class/section filters
     */
    public function createInvoiceStudents(Invoice $invoice, array $data, int $schoolId): void
    {
        try {
            DB::beginTransaction();

            $query = StudentSession::where('school_id', $schoolId);

            // Filter by session if provided - get external_id from our table
            if (!empty($data['school_session_id'])) {
                $session = SchoolSession::find($data['school_session_id']);
                if ($session) {
                    $query->where('external_session_id', $session->external_id);
                }
            }

            // Filter by class if provided - get external_id from our table
            if (!empty($data['school_class_id'])) {
                $class = SchoolClass::find($data['school_class_id']);
                if ($class) {
                    $query->where('external_class_id', $class->external_id);
                }
            }

            // Filter by section if provided - get external_id from our table
            if (!empty($data['school_section_id'])) {
                $section = SchoolSection::find($data['school_section_id']);
                if ($section) {
                    $query->where('external_section_id', $section->external_id);
                }
            }

            $studentSessions = $query->with('student')->get();

            // Get existing student IDs for this invoice to avoid duplicates
            $existingStudentIds = InvoiceStudent::where('invoice_id', $invoice->id)
                ->pluck('student_id')
                ->toArray();

            // Process in chunks to handle large numbers of students efficiently
            $chunkSize = 100;
            $studentSessions->chunk($chunkSize)->each(function ($chunk) use ($invoice, $schoolId, &$existingStudentIds) {
                $invoiceStudents = [];

                foreach ($chunk as $studentSession) {
                    $student = $studentSession->student;
                    if ($student && !in_array($student->id, $existingStudentIds)) {
                        $studentCode = generateStudentInvoiceCode(
                            $student->first_name,
                            $invoice->id,
                            $student->admission_no
                        );

                        $invoiceStudents[] = [
                            'invoice_id' => $invoice->id,
                            'student_id' => $student->id,
                            'school_id' => $schoolId,
                            'total_amount' => $invoice->total_amount,
                            'total_paid' => 0,
                            'remaining_amount' => $invoice->total_amount,
                            'overpaid_amount' => 0,
                            'payment_status' => InvoiceStudent::STATUS_UNPAID,
                            'code' => $studentCode,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        // Add to existing list to prevent duplicates within the same batch
                        $existingStudentIds[] = $student->id;
                    }
                }

                // Bulk insert for better performance
                if (!empty($invoiceStudents)) {
                    InvoiceStudent::insert($invoiceStudents);
                }
            });

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to create invoice students: ' . $e->getMessage());
        }
    }



    /**
     * Create InvoiceStudent records for specific student IDs
     */
    public function createInvoiceStudentsByIds(Invoice $invoice, array $studentIds, int $schoolId, array $overrides = []): void
    {
        try {
            DB::beginTransaction();

            // Get existing student IDs for this invoice to avoid duplicates
            $existingStudentIds = InvoiceStudent::where('invoice_id', $invoice->id)
                ->pluck('student_id')
                ->toArray();

            // Filter out students that already have this invoice
            $newStudentIds = array_diff($studentIds, $existingStudentIds);

            if (empty($newStudentIds)) {
                DB::commit();
                return; // No new students to add
            }

            // Process students in chunks to avoid large WHERE IN queries
            $chunkSize = 100;
            collect($newStudentIds)->chunk($chunkSize)->each(function ($studentIdChunk) use ($invoice, $schoolId, $overrides) {
                $students = Student::where('school_id', $schoolId)
                    ->whereIn('id', $studentIdChunk->toArray())
                    ->get();

                $invoiceStudents = [];

                foreach ($students as $student) {
                    $studentCode = generateStudentInvoiceCode(
                        $student->first_name,
                        $invoice->id,
                        $student->admission_no
                    );

                    $amount = isset($overrides[$student->id]) ? (float)$overrides[$student->id] : (float)$invoice->total_amount;
                    $amount = max(0, $amount);

                    $invoiceStudents[] = [
                        'invoice_id' => $invoice->id,
                        'student_id' => $student->id,
                        'school_id' => $schoolId,
                        'total_amount' => $amount,
                        'total_paid' => 0,
                        'remaining_amount' => $amount,
                        'overpaid_amount' => 0,
                        'payment_status' => InvoiceStudent::STATUS_UNPAID,
                        'code' => $studentCode,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                // Bulk insert for better performance
                if (!empty($invoiceStudents)) {
                    InvoiceStudent::insert($invoiceStudents);
                }
            });

            if (!empty($newStudentIds) && $invoice->status !== Invoice::STATUS_ACTIVE) {
                $invoice->status = Invoice::STATUS_ACTIVE;
                $invoice->save();
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to create invoice students by IDs: ' . $e->getMessage());
        }
    }

}
