<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Plan;

class UserObserver
{
    /**
     * Handle the User "creating" event.
     */
    public function creating(User $user): void
    {
        // Only assign plans in SaaS mode
        if (isSaas() && $user->type === 'company' && is_null($user->plan_id)) {
            $defaultPlan = Plan::getDefaultPlan();
            if ($defaultPlan) {
                $user->plan_id = $defaultPlan->id;
                $user->plan_expire_date = now()->addMonth();
                $user->plan_is_active = 1;
            }
        }
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        // Generate a unique referral code only in SaaS mode
        if (isSaas() && $user->type === 'company') {

            if (empty($user->referral_code)) {
                do {
                    $code = rand(100000, 999999);
                } while (User::where('referral_code', $code)->exists());
                $user->referral_code = $code;
                $user->save();
            }

            if ($user->plan_id) {
                $data = [
                    'user_id' => $user->id,
                    'plan_id' => $user->plan_id,
                    'payment_method' => 'manual',
                    'coupon_code' => null,
                    'payment_id' => null,
                    'status' => 'approved',
                    'processed_at' => now(),
                ];
                createPlanOrder($data);
            }
        }

        // Create default settings for new users
        if (isSaas() && $user->type === 'superadmin') {
            createDefaultSettings($user->id);
        } elseif ($user->type === 'company') {
            copySettingsFromSuperAdmin($user->id);
        }
    }

    /**
     * Handle the User "deleting" event.
     */
    public function deleting(User $user): void
    {
        // Accounts created by a deleted staff member stay with the company.
        // A deleted company is left as is, so its staff can no longer sign in.
        if (! in_array($user->type, ['superadmin', 'company']) && $user->created_by) {
            User::where('created_by', $user->id)->update(['created_by' => $user->created_by]);
        }
    }
}
