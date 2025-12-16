<?php

namespace App\Http\Controllers;

use App\Models\SSHKey;
use App\Services\SSHService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class SSHController extends Controller
{
    public function index()
    {
        $keys = SSHKey::all();
        return view('ssh.index', compact('keys'));
    }

    public function store(Request $request, SSHService $sshService)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $keyPair = $sshService->generateKeyPair($request->name);
        
        SSHKey::create([
            'name' => $request->name,
            'public_key' => $keyPair['public_key'],
            'private_key' => $keyPair['private_key'],
        ]);

        return redirect()->route('ssh.index')->with('success', 'SSH key pair generated successfully');
    }

    public function destroy(SSHKey $sshKey)
    {
        $sshKey->delete();
        return redirect()->route('ssh.index')->with('success', 'SSH key deleted successfully');
    }

    public function terminal()
    {
        return view('ssh.terminal');
    }
}
