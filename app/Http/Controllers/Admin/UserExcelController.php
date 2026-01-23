<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\UsersExport;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class UserExcelController extends Controller
{
    public function export(Request $request)
    {
        $role   = $request->query('role');
        $kelas  = $request->query('kelas');
        $search = $request->query('search');

        return Excel::download(
            new UsersExport($role, $kelas, $search),
            'users.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        try {
            Excel::import(new UsersImport, $request->file('file'));
            return back()->with('success', 'Import berhasil');
        } catch (ValidationException $e) {
            $messages = collect($e->failures())->map(function ($f) {
                return "Baris {$f->row()}: " . implode(', ', $f->errors());
            });

            return back()
                ->with('error', 'Import gagal')
                ->with('import_errors', $messages);
        }
    }
}
