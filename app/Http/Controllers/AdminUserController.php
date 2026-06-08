<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    protected function ensureAdminAccount(User $user): void
    {
        abort_unless($user->role === 'admin', 404);
    }

    protected function adminRoleOptionsForForm(): array
    {
        $all = User::adminRoleLabels();
        if (! auth()->user()->isSuperAdmin()) {
            unset($all['super_admin']);
        }

        return $all;
    }

    public function index()
    {
        $admins = User::query()
            ->where('role', 'admin')
            ->orderBy('nom')
            ->paginate(15);

        $stats = [
            'total' => User::where('role', 'admin')->count(),
            'actifs' => User::where('role', 'admin')->where('statut', 'actif')->count(),
            'bloques' => User::where('role', 'admin')->where('statut', 'bloque')->count(),
        ];

        return view('admin.admins.index', compact('admins', 'stats'));
    }

    public function create()
    {
        return view('admin.admins.create', [
            'adminRoleOptions' => $this->adminRoleOptionsForForm(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'numero' => ['required', 'string', 'max:50'],
            'adresse' => ['nullable', 'string', 'max:5000'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'admin_role' => ['required', Rule::in(User::ADMIN_ROLES)],
        ]);

        if ($validated['admin_role'] === 'super_admin' && ! auth()->user()->isSuperAdmin()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['admin_role' => 'Seul un super-administrateur peut attribuer ce rôle.']);
        }

        User::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'numero' => $validated['numero'],
            'adresse' => $validated['adresse'] ?? null,
            'password' => $validated['password'],
            'role' => 'admin',
            'admin_role' => $validated['admin_role'],
            'statut' => 'actif',
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'Administrateur créé avec succès.');
    }

    public function edit(User $admin)
    {
        $this->ensureAdminAccount($admin);
        $this->ensureCanManageAdminUser($admin);

        return view('admin.admins.edit', [
            'admin' => $admin,
            'adminRoleOptions' => $this->adminRoleOptionsForForm(),
        ]);
    }

    public function update(Request $request, User $admin)
    {
        $this->ensureAdminAccount($admin);
        $this->ensureCanManageAdminUser($admin);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
            'numero' => ['required', 'string', 'max:50'],
            'adresse' => ['nullable', 'string', 'max:5000'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'admin_role' => ['required', Rule::in(User::ADMIN_ROLES)],
        ]);

        if ($validated['admin_role'] === 'super_admin' && ! auth()->user()->isSuperAdmin()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['admin_role' => 'Seul un super-administrateur peut attribuer ce rôle.']);
        }

        if ($admin->id === auth()->id() && ($admin->admin_role === 'super_admin') && $validated['admin_role'] !== 'super_admin') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['admin_role' => 'Vous ne pouvez pas retirer votre propre rôle super-administrateur.']);
        }

        $admin->nom = $validated['nom'];
        $admin->email = $validated['email'];
        $admin->numero = $validated['numero'];
        $admin->adresse = $validated['adresse'] ?? null;
        $admin->admin_role = $validated['admin_role'];
        if (! empty($validated['password'])) {
            $admin->password = $validated['password'];
        }
        $admin->save();

        return redirect()->route('admin.admins.index')->with('success', 'Administrateur mis à jour.');
    }

    public function destroy(User $admin)
    {
        $this->ensureAdminAccount($admin);
        $this->ensureCanManageAdminUser($admin);

        if ($admin->id === auth()->id()) {
            return redirect()->route('admin.admins.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        if (User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin.admins.index')->with('error', 'Impossible de supprimer le dernier administrateur.');
        }

        $admin->tokens()->delete();
        $admin->delete();

        return redirect()->route('admin.admins.index')->with('success', 'Administrateur supprimé.');
    }

    public function toggleStatut(User $admin)
    {
        $this->ensureAdminAccount($admin);
        $this->ensureCanManageAdminUser($admin);

        if ($admin->id === auth()->id()) {
            return redirect()->route('admin.admins.index')->with('error', 'Vous ne pouvez pas bloquer ou débloquer votre propre compte depuis cette liste.');
        }

        $willBlock = $admin->statut === 'actif';

        if ($willBlock) {
            $otherActive = User::where('role', 'admin')
                ->where('statut', 'actif')
                ->where('id', '!=', $admin->id)
                ->exists();
            if (! $otherActive) {
                return redirect()->route('admin.admins.index')->with('error', 'Au moins un administrateur actif doit rester.');
            }
        }

        $admin->statut = $willBlock ? 'bloque' : 'actif';
        $admin->save();

        if ($willBlock) {
            $admin->tokens()->delete();
        }

        return redirect()->route('admin.admins.index')->with('success', $willBlock ? 'Compte bloqué.' : 'Compte débloqué.');
    }

    /**
     * Les comptes super-administrateur ne peuvent être modifiés / bloqués / supprimés que par un super-administrateur.
     */
    protected function ensureCanManageAdminUser(User $admin): void
    {
        if ($admin->isSuperAdmin() && ! auth()->user()->isSuperAdmin()) {
            abort(403, 'Action réservée aux super-administrateurs.');
        }
    }
}
