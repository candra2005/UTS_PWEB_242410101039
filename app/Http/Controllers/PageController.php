<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
        $username = $request->input('username');
        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username');
        if (!$username) {
            return redirect()->route('login');
        }
        return view('dashboard', compact('username'));
    }

    public function pengelolaan(Request $request)
    {
        $username = $request->query('username');
        if (!$username) {
            return redirect()->route('login');
        }
        
        $perangkat = [
            [
                'id'       => 1,
                'nama'     => 'MikroTik hAP lite',
                'jenis'    => 'Router',
                'lokasi'   => 'Ruang Server Lantai 1',
                'ip'       => '192.168.1.1',
                'status'   => 'Aktif',
                'image'    => 'haplite.png'
            ],
            [
                'id'       => 2,
                'nama'     => 'TP-Link 8-Port Switch',
                'jenis'    => 'Switch',
                'lokasi'   => 'Ruang Server Lantai 1',
                'ip'       => '192.168.1.2',
                'status'   => 'Aktif',
                'image'    => 'tplink_switch.png'
            ],
            [
                'id'       => 3,
                'nama'     => 'Kabel UTP Cat6',
                'jenis'    => 'Kabel',
                'lokasi'   => 'Gudang IT',
                'ip'       => '-',
                'status'   => 'Aktif',
                'image'    => 'utp_cable.jpg'
            ],
            [
                'id'       => 4,
                'nama'     => 'Ubiquiti UniFi AP',
                'jenis'    => 'Access Point',
                'lokasi'   => 'Ruang Kelas B2',
                'ip'       => '192.168.1.11',
                'status'   => 'Nonaktif',
                'image'    => 'unifi_ap.png'
            ],
            [
                'id'       => 5,
                'nama'     => 'D-Link DGS-1016D',
                'jenis'    => 'Switch',
                'lokasi'   => 'Ruang Lab Komputer',
                'ip'       => '192.168.1.20',
                'status'   => 'Aktif',
                'image'    => 'tplink_switch.png'
            ],
            [
                'id'       => 6,
                'nama'     => 'MikroTik hEX S',
                'jenis'    => 'Router',
                'lokasi'   => 'Ruang IT Lantai 2',
                'ip'       => '192.168.2.1',
                'status'   => 'Aktif',
                'image'    => 'haplite.png'
            ],
        ];

        return view('pengelolaan', compact('perangkat', 'username'));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username');
        if (!$username) {
            return redirect()->route('login');
        }
        return view('profile', compact('username'));
    }
}
