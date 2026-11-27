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
            $query->whereRaw("(name like '%{$search}%' or email like '%{$search}%' or department like '%{$search}%' or position like '%{$search}%')");
        }

        if ($department = $request->string('department')->trim()->toString()) {
            $query->where('department', $department);
        }

        $sort = $request->string('sort')->toString() ?: 'name';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';

        $users = $query->orderByRaw("{$sort} {$direction}")->paginate(15)->withQueryString();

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
