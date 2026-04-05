<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function index()
    {
        return view('account_form');
    }

    public function viewData()
    {
        $db1 = DB::connection('mysql')->table('account_code')->get();
        $db2 = DB::connection('mysql2')->table('account_code')->get();

        return view('account_view', compact('db1', 'db2'));
    }
    
    public function store(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'mcode' => 'required|integer',
            'ccode' => 'required|integer',
            'acode' => 'required|integer',
            'name'  => 'required'
        ]);

        $data = $request->only([
            'mcode','ccode','acode','name','cnic','phno','status'
        ]);

        try {
            // 🔥 START TRANSACTION (ADVANCED LEVEL)
            DB::connection('mysql')->beginTransaction();
            DB::connection('mysql2')->beginTransaction();

            // Insert into DB1
            DB::connection('mysql')->table('account_code')->insert($data);

            // Insert into DB2
            DB::connection('mysql2')->table('account_code')->insert($data);

            // Commit both
            DB::connection('mysql')->commit();
            DB::connection('mysql2')->commit();

            return redirect()->back()->with('success', 'Data inserted in both databases');

        } catch (\Exception $e) {

            // Rollback both
            DB::connection('mysql')->rollBack();
            DB::connection('mysql2')->rollBack();

            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}