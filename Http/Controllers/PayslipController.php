<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payslip;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    public function index()
    {
        $payslips = Payslip::with('employee')->latest()->get();
        return view('payslips.index', compact('payslips'));
    }

    public function create(Request $request)
    {
        $employees = Employee::all();
        $selectedEmployee = null;
        if ($request->has('employee_id')) {
            $selectedEmployee = Employee::find($request->employee_id);
        }
        return view('payslips.create', compact('employees', 'selectedEmployee'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period_end' => 'required|date',
            'payment_type' => 'required',
            'rate' => 'required|numeric',
            'hours' => 'required|numeric',
            'ordinary_pay' => 'required|numeric',
        ]);

        $data = $request->all();
        $data['total_amount'] = $request->ordinary_pay;
        
        Payslip::create($data);
        return redirect()->route('payslips.index')->with('success', 'Payslip generated successfully!');
    }

    public function show(Payslip $payslip)
    {
        return view('payslips.show', compact('payslip'));
    }

    public function print(Payslip $payslip)
    {
        return view('payslips.print', compact('payslip'));
    }

    public function destroy(Payslip $payslip)
    {
        $payslip->delete();
        return redirect()->route('payslips.index')->with('success', 'Payslip deleted successfully!');
    }
}