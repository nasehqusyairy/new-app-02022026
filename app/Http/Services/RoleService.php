<?php

namespace App\Http\Services;

use App\Http\Requests\StoreRoleRequest;
use App\Models\Role;

class RoleService
{
    public function index()
    {
        return Role::paginate(2)->withQueryString();
    }

    public function store(StoreRoleRequest $request)
    {
        Role::create($request->validated());
        session()->flash('success', 'Role baru ditambahkan!');
        return redirect()->route('roles.index');
    }
}
