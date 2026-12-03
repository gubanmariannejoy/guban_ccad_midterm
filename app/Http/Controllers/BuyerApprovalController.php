<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;

class BuyerApprovalController extends Controller
{
    public function approve(User $buyer): RedirectResponse
    {
        $buyer = User::query()
            ->where('role', 'buyer')
            ->findOrFail($buyer->getKey());

        $buyer->update(['is_approved' => true]);

        return to_route('buyers.index')
            ->with('success', "{$buyer->name}'s account has been approved.");
    }
}
