@extends('layouts.movim', ['title' => 'Servers list'])

@section('content')

<div class="container large">

<ul class="list thick info">
    <li>
        <span class="primary icon gray">
            <i class="material-symbols">info</i>
        </span>
        <div>
            <a class="button oppose flat gray" href="{{ route('servers.add') }}">
                <i class="material-symbols">add</i>
                Add your server
            </a>
            <p></p>
            <p class="all">Movim is a federated network consisting of multiple servers.<br /> Choose whichever server you like. You can still share and interact with users on all the others.</p>
        </div>
    </li>
</ul>

<hr />

<ul class="list thick">
    <li>
        <div>
            <p></p>
            <p class="all">
                <i class="material-symbols icon-text icon green">check</i> Open servers can be joined using any XMPP account,
                <i class="material-symbols icon-text icon red">check</i> Restricted servers requires a specific XMPP account to join
            </p>
        </div>
    </li>
</ul>

@php($restrictedSection = false)
@php($outdatedSection = false)
<ul id="servers" class="list card shadow active middle flex third servers">
    @foreach ($servers as $server)
        @if ($server->whitelist_count > 0 && $restrictedSection == false)
            <br />
            <li class="subheader">
                <div>
                    <h3><i class="material-symbols icon-text icon red">check</i> Restricted</h3>
                </div>
            </li>
            @php($restrictedSection = true)
        @endif
        @if ($server->outdated && $outdatedSection == false)
            <br />
            <li class="subheader">
                <div>
                    <h3><i class="material-symbols icon-text icon blue">history</i> Outdated</h3>
                </div>
            </li>
            @php($outdatedSection = true)
        @endif
        <li class="block @if ($server->outdated) outdated @endif">
            @if ($server->banner)
                <img src="{{ $server->banner }}"/>
            @else
                <img class="empty" src="{{ asset('/img/logo.svg') }}">
            @endif
            <div>
                <p class="line">
                    <span class="info">{{ $server->version }}</span>
                    @if ($server->country)
                        <span class="info">{{ $server->country }}</span>
                    @endif
                    <a href="https://{{ $server->domain }}" target="_blank">{{ $server->domain }}</a>
                </p>
                <p class="line two">{{ $server->description}}</p>

                <p title="Connected / Total population">
                    @if ($server->connected > 0)
                    <i class="material-symbols icon-text icon green fill">circle</i> {{ $server->connected }} online
                    @endif
                    <i class="material-symbols icon-text icon fill">circle</i> {{ $server->abbreviatedPopulation }} members

                    <span class="status">
                        @if ($server->whitelist()->count() > 0)
                            <i class="material-symbols icon-text icon red">check</i> Restricted
                        @else
                            <i class="material-symbols icon-text icon green">check</i> Open
                        @endif

                        @if ($server->outdated)
                            • <i class="material-symbols icon-text icon blue">history</i> Outdated
                        @endif
                    </span>

                </p>
            </div>
        </li>
    @endforeach
</ul>

<ul class="list">
    <li>
        <div>
            <p></p>
            <p>The servers list is refreshed every hour</p>
        </div>
    </li>
</ul>

</div>

@endsection