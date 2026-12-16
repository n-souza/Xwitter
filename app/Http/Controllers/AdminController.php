<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private UserService $userService,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        return view('admin', [
            'users' => $this->userRepository->all(),
        ]);
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $this->authorize('toggleActive', $user);

        $this->userService->toggleActive($user);

        return back()->with('status', $user->active
            ? 'Usuário ativado.'
            : 'Usuário inativado.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('admin-edit', [
            'user' => $user,
            'roles' => UserRole::cases(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $this->userService->update($user, $request->toDto());

        return redirect()->route('admin')->with('status', 'Usuário atualizado.');
    }
}
