<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;
use App\Models\Payslip;
use Illuminate\Http\Request;

// Test route
Route::get('/test', function () {
    return 'Laravel is working!';
});

// Employee routes
Route::get('/employees', function () {
    $employees = Employee::all();
    return view('employees.index', compact('employees'));
});

Route::get('/employees/create', function () {
    return view('employees.create');
});

Route::post('/employees', function (Request $request) {
    $employee = new Employee();
    $employee->employee_id = $request->employee_id;
    $employee->name = $request->name;
    $employee->address = $request->address;
    $employee->bank_account = $request->bank_account;
    $employee->designation = $request->designation;
    $employee->tax_code = $request->tax_code;
    $employee->save();
    return redirect('/employees')->with('success', 'Employee created!');
});

Route::get('/employees/{id}/edit', function ($id) {
    $employee = Employee::findOrFail($id);
    return view('employees.edit', compact('employee'));
});

Route::put('/employees/{id}', function (Request $request, $id) {
    $employee = Employee::findOrFail($id);
    $employee->employee_id = $request->employee_id;
    $employee->name = $request->name;
    $employee->address = $request->address;
    $employee->bank_account = $request->bank_account;
    $employee->designation = $request->designation;
    $employee->tax_code = $request->tax_code;
    $employee->save();
    return redirect('/employees')->with('success', 'Employee updated!');
});

Route::delete('/employees/{id}', function ($id) {
    $employee = Employee::findOrFail($id);
    $employee->delete();
    return redirect('/employees')->with('success', 'Employee deleted!');
});

// Payslip routes
Route::get('/payslips', function () {
    $payslips = Payslip::with('employee')->get();
    return view('payslips.index', compact('payslips'));
});

Route::get('/payslips/create', function (Request $request) {
    $employees = Employee::all();
    $selectedEmployee = null;
    if ($request->has('employee_id')) {
        $selectedEmployee = Employee::find($request->employee_id);
    }
    return view('payslips.create', compact('employees', 'selectedEmployee'));
});

Route::post('/payslips', function (Request $request) {
    $payslip = new Payslip();
    $payslip->employee_id = $request->employee_id;
    $payslip->period_end = $request->period_end;
    $payslip->payment_type = $request->payment_type;
    $payslip->rate = $request->rate;
    $payslip->hours = $request->hours;
    $payslip->ordinary_pay = $request->ordinary_pay;
    $payslip->total_amount = $request->ordinary_pay;
    $payslip->notes = $request->notes;
    $payslip->save();
    return redirect('/payslips')->with('success', 'Payslip generated!');
});

Route::get('/payslips/{id}', function ($id) {
    $payslip = Payslip::with('employee')->findOrFail($id);
    return view('payslips.show', compact('payslip'));
});

Route::get('/payslips/{id}/print', function ($id) {
    $payslip = Payslip::with('employee')->findOrFail($id);
    return view('payslips.print', compact('payslip'));
});

Route::delete('/payslips/{id}', function ($id) {
    $payslip = Payslip::findOrFail($id);
    $payslip->delete();
    return redirect('/payslips')->with('success', 'Payslip deleted!');
});
