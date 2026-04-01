<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::query()
            ->with(['student', 'course'])
            ->latest('due_date')
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create(): View
    {
        return view('payments.create', [
            'payment' => new Payment([
                'status' => 'pending',
            ]),
            'students' => Student::query()->orderBy('last_name')->orderBy('first_name')->get(),
            'courses' => Course::query()->orderBy('name')->get(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $payment = Payment::create($this->validatedData($request));

        return redirect()
            ->route('payments.show', $payment)
            ->with('status', 'Payment created successfully.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['student', 'course']);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        return view('payments.edit', [
            'payment' => $payment,
            'students' => Student::query()->orderBy('last_name')->orderBy('first_name')->get(),
            'courses' => Course::query()->orderBy('name')->get(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $payment->update($this->validatedData($request));

        return redirect()
            ->route('payments.show', $payment)
            ->with('status', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()
            ->route('payments.index')
            ->with('status', 'Payment deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'student_id' => ['required', 'integer', Rule::exists('students', 'id')],
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['required', 'date'],
            'paid_at' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in($this->statuses())],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function statuses(): array
    {
        return ['pending', 'paid', 'overdue'];
    }
}
