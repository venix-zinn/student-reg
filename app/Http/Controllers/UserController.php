<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserUpdateRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request) // 💡 $request parameter ကို ထည့်ပေးရပါမယ်
    {
        // Query Builder ကို အရင်တည်ဆောက်မယ်
        $query = User::with('role');

        // နာမည်ကို အပြည့်အစုံမဟုတ်ဘဲ တစ်စိတ်တစ်ပိုင်းရိုက်လည်း ရှာပေးမယ့်အပိုင်း
        if ($request->has('search') && ! empty($request->search)) {
            $searchTerm = $request->search;
            $query->where('name', 'LIKE', '%'.$searchTerm.'%');
        }

        // 💡 နောက်ဆုံးရလာတဲ့ Query ကိုမှ paginate(4) လုပ်မယ်
        // appends(request()->query()) ထည့်ပေးခြင်းဖြင့် Page 2, 3 ကိုနှိပ်ရင် ရှာထားတဲ့စာသား ပျောက်မသွားတော့ပါဘူး
        $users = $query->paginate(4)->appends($request->query());

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('users.create', compact('roles'));
    }

    public function store(UserUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'password' => Hash::make('123456'), // default password
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        // Form Request ထဲကနေ အောင်မြင်ပြီးသား ဒေတာတွေကို လှမ်းယူမယ်
        $validated = $request->validated();

        // ပြောင်းလဲမယ့် ဒေတာများကို အရင်စုစည်းမယ်
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
        ];

        // 💡 အကယ်၍ User က Form ထဲမှာ Password အသစ် ရိုက်ထည့်ခဲ့ရင် စကားဝှက်ကိုပါ Hash လုပ်ပြီး ထည့်ပေးမယ်
        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        // ဒေတာဘေ့စ်ထဲသို့ Update လုပ်ခြင်း
        $user->update($updateData);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
