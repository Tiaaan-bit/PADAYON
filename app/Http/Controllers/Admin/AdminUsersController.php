<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\User\ToggleUserStatus;
use App\Actions\Admin\User\UpdateUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Requests\Admin\UserFilterRequest;
use App\Models\User;
use App\Repositories\Admin\User\UserRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use App\Actions\Admin\User\ArchiveUser;
use App\Actions\Admin\User\RestoreUser;
use App\Enums\Admin\User\UserRole;

class AdminUsersController extends Controller
{
    public function __construct(protected UserRepositoryInterface $userRepository) {}

    public function users(UserFilterRequest $request): View
    {
        $data = $this->userRepository->getUsersPageData($request->validated());

        return view('admin.users', $data);
    }

    public function toggleStatus(User $user, ToggleUserStatus $toggleUserStatus): RedirectResponse
    {
        Gate::authorize('toggleStatus', $user);

        $toggleUserStatus->execute($user);

        return back()->with('success', "User status updated to {$user->status->value}.");
    }


    public function update(UpdateUserRequest $request, User $user, UpdateUser $updateUser): RedirectResponse
    {
        Gate::authorize('update', $user);

        $updateUser->execute($user, $request->validated());

        return redirect()->route('admin.users')->with('success', 'Customer information updated successfully.');
    }
    public function appointments(int $user, UserRepositoryInterface $userRepository)
    {
        $data = $userRepository->getCustomerAppointmentData($user);

        return response()->json($data);
    }

    public function archive(User $user, ArchiveUser $archiveUser): RedirectResponse
    {
        Gate::authorize('archive', $user);

        $archiveUser->execute($user);

        return redirect()->route('admin.users')->with('success', 'Customer account archived successfully.');
    }

    public function archived(): View
    {
        $users = User::onlyTrashed()->where('role', UserRole::USER->value)->with('archivedBy')->latest('deleted_at')->paginate(10);

        return view('admin.users.archived', compact('users'));
    }

    public function restore(int $id, RestoreUser $restoreUser): RedirectResponse
    {
        $user = User::onlyTrashed()->where('role', UserRole::USER->value)->findOrFail($id);

        Gate::authorize('restore', $user);

        $restoreUser->execute($user);

        return redirect()->route('admin.users.archived')->with('success', 'Customer account restored successfully. The customer must verify their email again.');
    }
}
