<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IpFinderController extends Controller
{
    public function index()
    {
        $network = $this->getLocalNetwork();

        return view("network.ipfinder", [
            'network' => $network,
            'available' => session('available_ips', []),
            'used' => session('used_ips', []),
            'lastScan' => session('last_scan')
        ]);
    }

    private function getLocalNetwork()
    {
        if (session()->has('cached_network')) {
            return session('cached_network');
        }

        $output = [];
        exec("ipconfig", $output);
        $text = implode("\n", $output);

        if (preg_match('/IPv4.*?:\s*([0-9\.]+)/i', $text, $match)) {
            $ip = trim($match[1]);

            if (!str_starts_with($ip, "169.254.") && !str_starts_with($ip, "192.168.56.")) {
                $p = explode('.', $ip);

                if (count($p) === 4) {
                    $network = "{$p[0]}.{$p[1]}.{$p[2]}.";
                    session(['cached_network' => $network]);
                    return $network;
                }
            }
        }

        session(['cached_network' => "192.168.0."]);
        return "192.168.0.";
    }

    /** SCAN NMAP (super akurat) */
    private function scanNmap($network)
    {
        $nmapPath = '"C:\nmap\\nmap.exe"';

        $cmd = $nmapPath . " -sn {$network}0/24";

        $output = shell_exec($cmd);

        $found = [];

        if ($output) {
            preg_match_all('/Nmap scan report for ([0-9\.]+)/', $output, $matches);
            if (!empty($matches[1])) {
                $found = $matches[1];
            }
        }

        return $found;
    }

    /** ARP SCAN */
    private function scanARP()
    {
        $arp = shell_exec('arp -a');
        $lines = explode("\n", $arp);

        $found = [];

        foreach ($lines as $line) {
            if (preg_match('/(\d+\.\d+\.\d+\.\d+)\s+([0-9a-f\-]+)/i', $line, $match)) {
                $found[] = $match[1];
            }
        }

        return $found;
    }

    /** MAIN SCAN */
    public function scan()
    {
        ini_set('max_execution_time', 0);

        $network = $this->getLocalNetwork();
        $available = [];
        $used = [];

        // 1. Nmap → super akurat
        $nmapAlive = $this->scanNmap($network);

        // 2. ARP → device no-ping / hidden
        $arpAlive = $this->scanARP();

        // Gabungkan
        $alive = array_unique(array_merge($nmapAlive, $arpAlive));

        for ($i = 1; $i <= 254; $i++) {

            $ip = $network . $i;

            // Jika IP hidup (nmap atau arp)
            if (in_array($ip, $alive)) {
                $used[] = $ip;
                continue;
            }

            // Ping fallback
            $cmd = "ping -n 1 -w 50 $ip";
            $result = shell_exec($cmd);

            if (strpos($result, "TTL=") !== false) {
                $used[] = $ip;
                continue;
            }

            // Port scan fallback
            $fp = @fsockopen($ip, 80, $errno, $errstr, 0.05);
            if ($fp) {
                fclose($fp);
                $used[] = $ip;
                continue;
            }

            $available[] = $ip;
        }

        session([
            'available_ips' => $available,
            'used_ips' => $used,
            'last_scan' => now(),
        ]);

        return redirect()->route('ip.scan.results');
    }

    public function scanResults()
    {
        if (!session()->has('available_ips')) {
            return redirect()->route('ip.scan');
        }

        return $this->index();
    }
}
