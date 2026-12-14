
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use DeviceDetector\DeviceDetector;

if (!function_exists('parse_user_agent')) {
    function parse_user_agent($userAgent)
    {
        if (empty($userAgent)) {
            return [
                'device' => 'Tidak diketahui',
                'brand' => '-',
                'model' => '-',
                'browser' => 'Tidak diketahui',
                'browser_version' => '',
                'os' => 'Tidak diketahui',
                'os_version' => '',
                'type' => 'Unknown'
            ];
        }

        $detector = new DeviceDetector($userAgent);
        $detector->parse();

        $client = $detector->getClient();
        $os = $detector->getOs();

        return [
            'device' => $detector->getDeviceName() ?: 'Tidak diketahui',
            'brand' => $detector->getBrandName() ?: '-',
            'model' => $detector->getModel() ?: '-',
            'browser' => $client['name'] ?? 'Tidak diketahui',
            'browser_version' => $client['version'] ?? '',
            'os' => $os['name'] ?? 'Tidak diketahui',
            'os_version' => $os['version'] ?? '',
            'type' => $client['type'] ?? 'Unknown'
        ];
    }
}
