<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\FlatshareInvitationMail;
use App\Models\Flatshare;
use App\Models\Invitation;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class InvitationController extends Controller
{
    public function store(Request $request, Flatshare $flatshare)
    {
        $userId = auth()->id();
        $isOwner = (int) $flatshare->owner_id === (int) $userId;

        if (! $isOwner) {
            abort(403, 'unauthorized');
        }
        if ($flatshare->status !== 'active') {
            return back()->with('error', 'You cannot invite members to a cancelled flatshare.');
        }

        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $alreadyMember = $flatshare->members()
            ->where('users.email', $validated['email'])
            ->whereNull('memberships.left_at')
            ->exists();

        if ($alreadyMember) {
            return back()->withErrors(['email' => 'This user is already an active member of this flatshare.']);
        }

        $token = Str::random(40);

        Invitation::updateOrCreate(
            [
                'flatshare_id' => $flatshare->id,
                'email' => $validated['email'],
                'status' => 'pending',
            ],
            [
                'token' => $token,
            ]
        );

        $link = route('invitation.accept', $token);

        try {
            Mail::to($validated['email'])->send(
                new FlatshareInvitationMail(
                    inviterName: auth()->user()->name,
                    flatshareName: $flatshare->name,
                    inviteLink: $link,
                )
            );
        } catch (\Throwable $e) {
            Log::error('Invitation email failed to send', [
                'flatshare_id' => $flatshare->id,
                'email' => $validated['email'],
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Invitation saved but email could not be sent. Configure mail settings and try again. Link: ' . $link
            );
        }

        return back()->with('success', 'Invitation sent to ' . $validated['email'] . '.');
    }

    public function accept(string $token)
    {
        $invite = Invitation::where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();
        if ($invite->flatshare && $invite->flatshare->status !== 'active') {
            return redirect()->route('dashboard')
                ->with('error', 'This invitation is no longer valid because the flatshare was cancelled.');
        }

        $user = auth()->user();
        if (strcasecmp($user->email, $invite->email) !== 0) {
            return redirect()->route('dashboard')
                ->with('error', 'This invitation is for another email address.');
        }

        DB::transaction(function () use ($invite, $user) {
            $membership = Membership::where('flatshare_id', $invite->flatshare_id)
                ->where('user_id', $user->id)
                ->first();

            if ($membership) {
                $membership->update([
                    'role' => $membership->role ?? 'member',
                    'joined_at' => $membership->joined_at ?? now(),
                    'left_at' => null,
                ]);
            } else {
                Membership::create([
                    'flatshare_id' => $invite->flatshare_id,
                    'user_id' => $user->id,
                    'role' => 'member',
                    'joined_at' => now(),
                    'left_at' => null,
                ]);
            }

            $invite->update(['status' => 'accepted']);
        });

        return redirect()
            ->route('flatshare.show', $invite->flatshare_id)
            ->with('success', 'Invitation accepted. Welcome to the flatshare.');
    }
}
