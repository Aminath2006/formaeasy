<?php

namespace App\Http\Controllers\dashboard;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('dashboard.role.index', compact('roles'));
    }


    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles,name|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->route('roles.index')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create the role
            $role = Role::create(['name' => $request->input('name')]);
            return redirect()->route('roles.index')->with('success', 'Role created successfully.');
        } catch (\Exception $e) {
            // Log the error or handle it as needed
            return redirect()->route('roles.index')->with('error', 'An error occurred while creating the role.');
        }
    }

    public function show(Role $role)
    {
        // Charger les permissions associées au rôle
        $role->load('permissions');

        // Récupérer toutes les permissions
        $all_permissions = Permission::all();

        // Mapper les permissions en ajoutant une propriété 'existe'
        $permissions = $all_permissions->map(function ($permission) use ($role) {
            // Ajouter une propriété 'existe' qui est true si la permission est attachée au rôle
            $permission->existe = $role->hasPermissionTo($permission);

            return $permission;
        });

        // Passer les données à la vue
        return view('dashboard.role.show', compact('role', 'permissions'));
    }



    public function togglePermission(Request $request, Role $role)
    {
        $permission = Permission::find($request->input('permission'));

        // Vérifie si le rôle a déjà cette permission
        if ($role->hasPermissionTo($permission)) {
            // Retirer la permission
            $role->revokePermissionTo($permission);
            $action = 'retirée';
        } else {
            // Ajouter la permission
            $role->givePermissionTo($permission);
            $action = 'ajoutée';
        }

        return response()->json([
            'success' => true,
            'message' => "Permission $action avec succès",
            'permission' => $permission->id,
            'exists' => $role->hasPermissionTo($permission)  // Retourne l'état actuel de la permission
        ]);
    }

    public function getPermissions(Role $role)
    {
        $role->load('permissions');

        // Retourner les permissions en format JSON
        return response()->json($role->permissions);
    }

    public function toggleRoleStatus(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id'
        ]);

        $role = Role::findOrFail($request->role_id);

        $role->is_delete = !$role->is_delete;
        $role->save();

        return response()->json([
            'success' => true,
            'is_delete' => $role->is_delete,
            'message' => 'Statut du rôle mis à jour avec succès.'
        ]);
    }
}
