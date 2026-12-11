<?php

namespace App\Services;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BillingService
{
    public function createInvoice(array $data, User $actor): Invoice
    {
        $student = Student::query()->findOrFail($data['student_id']);

        return DB::transaction(function () use ($student, $data, $actor): Invoice {
            $invoice = Invoice::query()->create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'student_id' => $student->id,
                'classroom_id' => ! empty($data['classroom_id']) ? (int) $data['classroom_id'] : null,
                'bill_type' => $data['bill_type'],
                'title' => $data['title'],
                'billing_period' => $data['billing_period'] ?? null,
                'amount' => (int) $data['amount'],
                'paid_amount' => 0,
                'due_date' => $data['due_date'],
                'status' => InvoiceStatus::Unpaid->value,
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            activity()
                ->causedBy($actor)
                ->performedOn($invoice)
                ->withProperties(['invoice_number' => $invoice->invoice_number, 'amount' => $invoice->amount])
                ->log("Membuat tagihan {$invoice->invoice_number}");

            return $invoice->fresh(['student.user', 'classroom']);
        });
    }

    public function recordPayment(Invoice $invoice, array $data, User $actor): Payment
    {
        return DB::transaction(function () use ($invoice, $data, $actor): Payment {

            $locked = Invoice::query()->lockForUpdate()->findOrFail($invoice->id);

            if ($locked->status === InvoiceStatus::Paid || $locked->status === InvoiceStatus::Cancelled) {
                throw ValidationException::withMessages([
                    'amount' => 'Tagihan ini sudah berstatus lunas atau dibatalkan.',
                ]);
            }

            $payAmount = (int) $data['amount'];
            $remaining = $locked->remainingAmount();

            if ($payAmount <= 0 || $payAmount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pembayaran harus di antara Rp 1 dan sisa tagihan (Rp '.number_format($remaining, 0, ',', '.').').',
                ]);
            }

            $payment = Payment::query()->create([
                'receipt_number' => $this->generateReceiptNumber(),
                'invoice_id' => $locked->id,
                'amount' => $payAmount,
                'payment_method' => $data['payment_method'],
                'paid_at' => $data['paid_at'] ?? now('Asia/Jakarta'),
                'reference_number' => $data['reference_number'] ?? null,
                'notes' => $data['notes'] ?? null,
                'received_by' => $actor->id,
            ]);

            $newPaidTotal = (int) $locked->paid_amount + $payAmount;
            $newStatus = $newPaidTotal >= (int) $locked->amount
                ? InvoiceStatus::Paid
                : InvoiceStatus::Partial;

            $locked->update([
                'paid_amount' => $newPaidTotal,
                'status' => $newStatus->value,
            ]);

            activity()
                ->causedBy($actor)
                ->performedOn($payment)
                ->withProperties(['receipt_number' => $payment->receipt_number, 'amount' => $payAmount])
                ->log("Menerima pembayaran {$payment->receipt_number} untuk {$locked->invoice_number}");

            return $payment->fresh(['invoice.student.user', 'receiver']);
        });
    }

    public function cancelInvoice(Invoice $invoice, User $actor): Invoice
    {
        return DB::transaction(function () use ($invoice, $actor): Invoice {

            $locked = Invoice::query()->lockForUpdate()->findOrFail($invoice->id);

            if ((int) $locked->paid_amount > 0) {
                throw ValidationException::withMessages([
                    'invoice' => 'Tagihan yang sudah memiliki pembayaran tidak dapat dibatalkan.',
                ]);
            }

            $locked->update(['status' => InvoiceStatus::Cancelled->value]);

            activity()
                ->causedBy($actor)
                ->performedOn($locked)
                ->log("Membatalkan tagihan {$locked->invoice_number}");

            return $locked->fresh();
        });
    }

    private function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.now('Asia/Jakarta')->format('Ym').'-';
        $next = Invoice::query()->count() + 1;

        do {
            $number = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (Invoice::query()->where('invoice_number', $number)->exists());

        return $number;
    }

    private function generateReceiptNumber(): string
    {
        $prefix = 'KWT-'.now('Asia/Jakarta')->format('Ym').'-';
        $next = Payment::query()->count() + 1;

        do {
            $number = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (Payment::query()->where('receipt_number', $number)->exists());

        return $number;
    }
}
