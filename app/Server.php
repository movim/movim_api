<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Number;

class Server extends Model
{
    protected $with = ['admins', 'whitelist'];

    public function admins()
    {
        return $this->hasMany(ServerAdmin::class);
    }

    public function whitelist()
    {
        return $this->hasMany(ServerWhitelist::class);
    }

    public function requestRefresh(string $domain): ?string
    {
        try {
            $response = Http::timeout(5)->get('https://' . $domain . '/infos');
        } catch (\Throwable $th) {
            return 'Invalid server ' . $domain;
        }

        $json = $response->json();

        if (! is_array($json)) {
            return 'Invalid JSON ' . $domain;
        }

        $this->domain = $domain;
        $this->description = (string) $json['description'];
        $this->population = (int) $json['population'];
        $this->connected = (int) $json['connected'];

        if (array_key_exists('maxsessions', $json)) {
            $this->maxsessions = (int) $json['maxsessions'];
        }

        if (array_key_exists('detabase', $json)) {
            $this->database = (string) $json['database'];
        }

        $this->banner = $json['banner'];
        $this->version = $json['version'];
        $this->updated_at = Carbon::now();

        $this->save();

        $this->admins()->delete();
        $this->whitelist()->delete();

        foreach ($json['admins'] as $admin) {
            $serverAdmin = new ServerAdmin;
            $serverAdmin->jid = $admin;
            $serverAdmin->server_id = $this->id;
            $serverAdmin->save();
        }

        foreach ($json['whitelist'] as $whitelist) {
            $serverWhitelist = new ServerWhitelist;
            $serverWhitelist->xmpp_domain = $whitelist;
            $serverWhitelist->server_id = $this->id;
            $serverWhitelist->save();
        }

        return null;
    }

    public function getAbbreviatedPopulationAttribute(): string
    {
        return Number::abbreviate($this->attributes['population']);
    }
}
