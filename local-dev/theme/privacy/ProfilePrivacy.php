<?php

namespace Lookin;

use BookStack\Http\Controller;
use Illuminate\Http\Request;

class ProfilePrivacy extends Controller
{
    public const KEY = 'lookin-profile-activity-visible-to-colleagues';

    public static function visible(): bool
    {
        return user()->hasSystemRole('admin') || setting(self::KEY, false) === true;
    }

    private function requireAdmin(): void
    {
        abort_unless(user()->hasSystemRole('admin'), 403);
    }

    public function edit()
    {
        $this->requireAdmin();
        return view('privacy.settings', ['visible' => setting(self::KEY, false)]);
    }

    public function update(Request $request)
    {
        $this->requireAdmin();
        $data = $request->validate(['show_profile_activity' => ['required', 'in:true,false']]);
        setting()->put(self::KEY, $data['show_profile_activity']);
        return redirect('/settings/lookin-privacy')->with('success', 'Настройка истории сохранена.');
    }
}
