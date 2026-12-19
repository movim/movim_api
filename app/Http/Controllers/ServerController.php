<?php

namespace App\Http\Controllers;

use App\AddServerToken;
use App\Libraries\EjabberdAPI;
use App\Rules\Domain;
use App\Server;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ServerController extends Controller
{
    public function index(Request $request)
    {
        $versions = Server::pluck('version');
        $currentVersion = '0.1';
        $versions->each(function ($version) use (&$currentVersion) {
            $version = substr($version, 1);
            if (version_compare($version, $currentVersion, '>=')) {
                $currentVersion = $version;
            }
        });

        $servers = Server::whereDate('updated_at', '>=', Carbon::today()->subHours(2))->withCount('whitelist')->get();

        $servers->each(function ($server) use ($currentVersion) {
            $server->outdated = substr($server->version, 1) != $currentVersion;
        });

        return view('servers.index', ['servers' => $servers->sortBy('whitelist_count')->sortBy('outdated')]);
    }

    public function add(Request $request)
    {
        return view('servers.add');
    }

    public function create(Request $request)
    {
        $this->validate($request, [
            'domain' => [
                'required',
                new Domain,
            ],
            'h-captcha-response' => 'required|HCaptcha',
        ]);

        // Validation
        try {
            $response = Http::timeout(5)->get('https://' . $request->input('domain') . '/infos');
        } catch (\Throwable $th) {
            return redirect()->back()->withErrors(['server_unreachable' => 'The server cannot be reached']);
        }

        $json = $response->json();

        if (! version_compare(substr($json['version'], 1), '0.22.1', '>=')) {
            return redirect()->back()->withErrors(['bad_version' => 'You need to have Movim v0.21.1 minimum']);
        }

        if (! is_array($json)) {
            return redirect()->back()->withErrors(['not_a_server' => 'The domain doesn\'t host a valid Movim server']);
        }

        if (empty($json['description'])) {
            return redirect()->back()->withErrors(['empty_description' => 'You must fill the description field of your server']);
        }

        $addServerToken = new AddServerToken;
        $addServerToken->domain = $request->input('domain');
        $addServerToken->token = Str::random(10);
        $addServerToken->save();

        foreach ($json['admins'] as $adminJid) {
            $api = new EjabberdAPI;
            $api->sendMessage(
                $adminJid,
                'Join Movim Server registration validation',
                'You are currently registering your server on ' . route('servers.index') . ', here is the unique link to confirm your registration: ' . route('servers.create_confirmation', $addServerToken->token)
            );
        }

        return view('servers.create', [
            'json' => $json,
            'domain' => $request->input('domain'),
        ]);
    }

    public function createConfirmation(string $token)
    {
        $addServerToken = AddServerToken::where('token', $token)->firstOrFail();

        if (Server::where('domain', $addServerToken->domain)->first()) {
            return abort(404, 'The server already exists');
        }

        $server = new Server;
        $result = $server->requestRefresh($addServerToken->domain);

        if ($result != null) {
            abort(404, $result);
        }

        $addServerToken->used = true;
        $addServerToken->save();

        return view('servers.create_confirmation', [
            'server' => $server,
        ]);
    }
}
