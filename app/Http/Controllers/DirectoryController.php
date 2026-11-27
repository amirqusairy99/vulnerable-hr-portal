<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DirectoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->where('role', '!=', 'admin');

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($department = $request->string('department')->trim()->toString()) {
            $query->where('department', $department);
        }

        $allowedSorts = ['name', 'email', 'department', 'position', 'hire_date'];
        $sort = $request->string('sort')->toString();
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'name';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';

        $users = $query->orderBy($sort, $direction)->paginate(15)->withQueryString();

        return view('directory.index', [
            'users' => $users,
            'departments' => User::where('role', '!=', 'admin')->distinct('department')->pluck('department')->filter()->sort()->values(),
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function show(User $user): View
    {
        return view('directory.show', ['profile' => $user]);
    }
}
