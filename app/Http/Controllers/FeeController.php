<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\Fee;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FeeController extends BaseController
{
    public function index(Request $request)
    {
        $school = Auth::user()->school;
        AcademicTerm::syncExpiredTermsForSchool($school->id);

        $terms = AcademicTerm::where('school_id', $school->id)
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->get();

        $activeTerm = $terms->firstWhere('is_active', true) ?? $terms->first();
        $selectedTermId = $request->get('term_id', $activeTerm?->id);

        $students = Student::where('school_id', $school->id)->orderBy('name')->get();

        $feesQuery = Fee::with(['student', 'term'])
            ->where('school_id', $school->id)
            ->latest();

        if ($selectedTermId && $selectedTermId !== 'all') {
            $feesQuery->where('academic_term_id', $selectedTermId);
        }

        $fees = $feesQuery->get();

        $totalBilled = $fees->sum('amount');
        $totalCollected = $fees->sum('amount_paid');
        $totalBalance = $fees->sum(fn ($f) => max(0, (float) $f->amount - (float) $f->amount_paid));

        return view('fees', compact(
            'school',
            'terms',
            'activeTerm',
            'selectedTermId',
            'students',
            'fees',
            'totalBilled',
            'totalCollected',
            'totalBalance'
        ));
    }

    public function store(Request $request)
    {
        $school = Auth::user()->school;
        AcademicTerm::syncExpiredTermsForSchool($school->id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_term_id' => 'nullable|exists:academic_terms,id',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'required|date',
        ]);

        $student = Student::where('id', $validated['student_id'])
            ->where('school_id', $school->id)
            ->firstOrFail();

        $term = isset($validated['academic_term_id'])
            ? AcademicTerm::where('id', $validated['academic_term_id'])->where('school_id', $school->id)->first()
            : AcademicTerm::where('school_id', $school->id)->where('is_active', true)->first();

        if (!$term) {
            return back()->withInput()->withErrors(['term' => 'No academic term available. Please create a term first.']);
        }

        if ($term->isExpired()) {
            return back()->withInput()->withErrors(['term' => "Term {$term->name} ({$term->year}) has already expired. Select an active/unexpired term."]);
        }

        Fee::create([
            'school_id' => $school->id,
            'student_id' => $student->id,
            'academic_term_id' => $term->id,
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'amount_paid' => 0,
            'status' => 'pending',
            'due_date' => $validated['due_date'],
        ]);

        return back()->with('success', "Invoice issued under {$term->name} ({$term->year})!");
    }

    public function update(Request $request, Fee $fee)
    {
        $school = Auth::user()->school;
        if ($fee->school_id !== $school->id) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_amount' => 'required|numeric|min:0.01',
        ]);

        $carryoverMessage = null;

        DB::transaction(function () use ($fee, $school, $validated, &$carryoverMessage) {
            $newTotalPaid = (float) $fee->amount_paid + (float) $validated['payment_amount'];
            $feeAmount = (float) $fee->amount;

            $overpayment = 0.0;
            if ($newTotalPaid > $feeAmount) {
                $overpayment = round($newTotalPaid - $feeAmount, 2);
                $newTotalPaid = $feeAmount;
            }

            $status = match (true) {
                $newTotalPaid >= $feeAmount => 'paid',
                $newTotalPaid > 0 => 'partial',
                default => 'pending',
            };

            $fee->update([
                'amount_paid' => $newTotalPaid,
                'status' => $status,
            ]);

            if ($overpayment > 0) {
                $nextTerm = AcademicTerm::where('school_id', $school->id)
                    ->where('id', '>', $fee->academic_term_id)
                    ->orderBy('id')
                    ->first();

                if ($nextTerm) {
                    $nextInvoice = Fee::where('school_id', $school->id)
                        ->where('student_id', $fee->student_id)
                        ->where('academic_term_id', $nextTerm->id)
                        ->orderBy('id')
                        ->first();

                    if ($nextInvoice) {
                        $updatedNextPaid = (float) $nextInvoice->amount_paid + $overpayment;
                        $nextStatus = $updatedNextPaid >= (float) $nextInvoice->amount ? 'paid' : 'partial';
                        $nextInvoice->update([
                            'amount_paid' => $updatedNextPaid,
                            'status' => $nextStatus,
                        ]);
                        $carryoverMessage = " Excess " . number_format($overpayment, 2) . " topped up into {$nextTerm->name} ({$nextTerm->year})!";
                    } else {
                        Fee::create([
                            'school_id' => $school->id,
                            'student_id' => $fee->student_id,
                            'academic_term_id' => $nextTerm->id,
                            'title' => "Advance Top-Up from {$fee->title}",
                            'amount' => $overpayment,
                            'amount_paid' => $overpayment,
                            'status' => 'paid',
                            'due_date' => $nextTerm->starts_at ?? now()->addMonth()->toDateString(),
                        ]);
                        $carryoverMessage = " Excess " . number_format($overpayment, 2) . " credited to {$nextTerm->name} ({$nextTerm->year})!";
                    }
                } else {
                    $carryoverMessage = " Excess " . number_format($overpayment, 2) . " recorded as advance credit (create the next term to link it).";
                }
            }
        });

        return back()->with('success', 'Payment recorded!' . ($carryoverMessage ?? ''));
    }

    public function receipt(Fee $fee)
    {
        $school = Auth::user()->school;
        if ($fee->school_id !== $school->id) {
            abort(403);
        }

        $fee->load(['student', 'term']);
        $pdf = Pdf::loadView('pdf.fee-receipt', compact('school', 'fee'));

        return $pdf->download("receipt_{$fee->id}.pdf");
    }
}