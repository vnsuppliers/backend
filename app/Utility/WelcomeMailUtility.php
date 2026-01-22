<?php

namespace App\Utility;

use App\Models\User;
use App\Notifications\WelcomeNotification;
use Exception;
use Illuminate\Support\Facades\Notification;

class WelcomeMailUtility
{
    public static function account_opening_email($user_id, $password, $account_type = 'Member')
    {
        $user = User::find($user_id);
        if (!$user || !$user->email) {
            return;
        }

        $subject = get_email_template('account_opening_email', 'subject') ?? 'Welcome to VN-Suppliers';
        $email_body = get_email_template('account_opening_email', 'body') ?? '';

        // Replace placeholders
        $email_body = str_replace('[[sitename]]', config('app.name'), $email_body);
        // $email_body = str_replace('[[account_type]]', $account_type, $email_body);
        $email_body = str_replace('[[email]]', $user->email, $email_body);
        $email_body = str_replace('[[password]]', $password, $email_body);
        $email_body = str_replace('[[url]]', url('/login'), $email_body);

        try {
            Notification::send($user, new WelcomeNotification($subject, $email_body));
        } catch (Exception $e) {
            \Log::error('WelcomeMailUtility error: ' . $e->getMessage());
        }
    }
}
