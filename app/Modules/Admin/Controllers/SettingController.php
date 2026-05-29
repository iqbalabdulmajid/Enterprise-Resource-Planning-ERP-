<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    /**
     * Update generic key-value settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $tab = $request->input('tab', 'company_profile');
        
        $keys = $request->except(['_token', '_method', 'tab']);
        
        foreach ($keys as $key => $value) {
            Setting::set($key, $value);
        }
        
        // Log activity
        AuditLog::create([
            'user_id' => auth()->id(),
            'event' => 'UPDATE_SETTINGS',
            'description' => 'Memperbarui pengaturan sistem pada tab: ' . str_replace('_', ' ', $tab) . '.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.ui', ['feature' => 'settings', 'tab' => $tab])
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * Add a branch to the company_branches JSON list.
     */
    public function addBranch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:100',
            'address' => 'required|string|max:255',
        ]);

        $branches = Setting::get('company_branches', []);
        
        foreach ($branches as $branch) {
            if (strtoupper($branch['code']) === strtoupper($validated['code'])) {
                return redirect()->back()->with('error', 'Kode cabang sudah terdaftar.');
            }
        }

        $branches[] = [
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'address' => $validated['address'],
            'status' => 'active'
        ];

        Setting::set('company_branches', $branches);

        AuditLog::create([
            'user_id' => auth()->id(),
            'event' => 'ADD_BRANCH',
            'description' => 'Menambahkan cabang baru: ' . $validated['name'] . ' (' . strtoupper($validated['code']) . ').',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.ui', ['feature' => 'settings', 'tab' => 'branches'])
            ->with('success', 'Cabang baru berhasil ditambahkan.');
    }

    /**
     * Delete a branch from the company_branches JSON list.
     */
    public function deleteBranch(Request $request, string $code): RedirectResponse
    {
        $branches = Setting::get('company_branches', []);
        $filtered = array_values(array_filter($branches, function ($branch) use ($code) {
            return strtoupper($branch['code']) !== strtoupper($code);
        }));

        Setting::set('company_branches', $filtered);

        AuditLog::create([
            'user_id' => auth()->id(),
            'event' => 'DELETE_BRANCH',
            'description' => 'Menghapus cabang dengan kode: ' . strtoupper($code) . '.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.ui', ['feature' => 'settings', 'tab' => 'branches'])
            ->with('success', 'Cabang berhasil dihapus.');
    }

    /**
     * Add a department to the company_departments JSON list.
     */
    public function addDepartment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:100',
        ]);

        $departments = Setting::get('company_departments', []);
        
        foreach ($departments as $dept) {
            if (strtoupper($dept['code']) === strtoupper($validated['code'])) {
                return redirect()->back()->with('error', 'Kode departemen sudah terdaftar.');
            }
        }

        $departments[] = [
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'staff_count' => 0
        ];

        Setting::set('company_departments', $departments);

        AuditLog::create([
            'user_id' => auth()->id(),
            'event' => 'ADD_DEPARTMENT',
            'description' => 'Menambahkan departemen baru: ' . $validated['name'] . ' (' . strtoupper($validated['code']) . ').',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.ui', ['feature' => 'settings', 'tab' => 'departments'])
            ->with('success', 'Departemen baru berhasil ditambahkan.');
    }

    /**
     * Delete a department from the company_departments JSON list.
     */
    public function deleteDepartment(Request $request, string $code): RedirectResponse
    {
        $departments = Setting::get('company_departments', []);
        $filtered = array_values(array_filter($departments, function ($dept) use ($code) {
            return strtoupper($dept['code']) !== strtoupper($code);
        }));

        Setting::set('company_departments', $filtered);

        AuditLog::create([
            'user_id' => auth()->id(),
            'event' => 'DELETE_DEPARTMENT',
            'description' => 'Menghapus departemen dengan kode: ' . strtoupper($code) . '.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.ui', ['feature' => 'settings', 'tab' => 'departments'])
            ->with('success', 'Departemen berhasil dihapus.');
    }
}
