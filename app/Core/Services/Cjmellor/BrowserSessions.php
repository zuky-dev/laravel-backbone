<?php

namespace App\Core\Services\Cjmellor;

use Cjmellor\BrowserSessions\BrowserSessions as CjmellorBrowsersessions;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Jenssegers\Agent\Agent;

class BrowserSessions extends CjmellorBrowsersessions
{
    public function sessions(): Collection
    {
        if (config(key: 'session.driver') !== 'database') {
            return collect();
        }

        return collect(
            DB::connection(config('session.connection'))
                ->table(config('session.table', 'sessions'))
                ->where('user_id', Auth::user()->getAuthIdentifier())
                ->latest('last_activity')
                ->get()
        )->map(function ($session): object {
            $agent = $this->createAgent($session);

            return (object) [
                'device' => [
                    'browser' => $agent->browser(),
                    'desktop' => $agent->isDesktop(),
                    'mobile' => $agent->isMobile(),
                    'tablet' => $agent->isTablet(),
                    'platform' => $agent->platform(),
                    'icons' => [
                        'device' => $this->getDeviceIcon($agent->isMobile(), $agent->isTablet()),
                        'browser' => $this->getBrowserIcon($agent->browser()),
                        'system' => $this->getSystemIcon($agent->platform())
                    ]
                ],
                'ip_address' => $session->ip_address,
                'is_current_device' => $session->id === request()->session()->getId(),
                'last_active' => Carbon::createFromTimestamp($session->last_activity)->diffForHumans(),
            ];
        });
    }

    public function logoutOtherSessions(string $password): void
    {
        Auth::guard()->logoutOtherDevices($password);

        $this->deleteOtherSessionRecords();
    }

    private function getDeviceIcon(bool $mobile, bool $tablet): string
    {
        return match (true) {
            $mobile => 'phone',
            $tablet => 'tablet',
            default => 'laptop'
        };
    }

    private function getBrowserIcon(string $browser): string
    {
        return match (true) {
            preg_match(
                '/.*(firefox|mozilla|palemoon).*/i',
                $browser
            ) > 0 => 'browser-firefox',
            preg_match(
                '/.*(chrome|google|opera|vivaldi).*/i',
                $browser
            ) > 0 => 'browser-chrome',
            preg_match(
                '/.*(edge|ie|opera|vivaldi).*/i',
                $browser
            ) > 0 => 'browser-edge',
            preg_match(
                '/.*(safari).*/i',
                $browser
            ) > 0 => 'browser-safari',
            default => 'globe'
        };
    }

    private function getSystemIcon(string $platform): string
    {
        return match (true) {
            preg_match(
                '/.*(microsoft|windows).*/i',
                $platform
            ) > 0 => 'microsoft',
            preg_match(
                '/.*(apple|ios|ipad|macintosh|os x).*/i',
                $platform
            ) > 0 => 'apple',
            preg_match(
                '/.*(android|chrome).*/i',
                $platform
            ) > 0 => 'android2',
            default => 'ubuntu'
        };
    }
}
