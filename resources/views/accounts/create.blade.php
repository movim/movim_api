@extends('layouts.movim', ['title' => 'Create an account'])

@section('content')

<header>
    <ul class="list middle">
        <li>
            <div>
                <p class="center">Create a Movim account</p>
                <p class="center">An unique XMPP account for all your devices</p>
            </div>
        </li>
    </ul>
</header>

<div class="block container">
    @if (!$registration)
        <h2>Registrations currently closed</h2>
    @else
        @include('parts.errors')

        <form method="POST" action="{{ route('accounts.store') }}" accept-charset="UTF-8" id="registration_form" class="padded_top_bottom">
            @csrf
            <input name="referer" type="hidden" value="{{ $referer }}">
            <ul class="list">
                <li>
                    <span class="primary icon gray">
                        <i class="material-symbols">id_card</i>
                    </span>
                    <div class="username">
                        <label for="username">Username</label>
                        <input placeholder="username" value="{{ old('username') }}" oninput="checkUsername()" required="" pattern="^[^\u0000-\u001f\u0020\u0022\u0026\u0027\u002f\u003a\u003c\u003e\u0040\u007f\u0080-\u009f\u00a0]+$" name="username" type="text" id="username">
                    </div>
                    <div class="at">
                        <span style="color: gray;
                            font-weight: bold;
                            font-size: 2rem;
                            box-sizing: border-box;">
                            @
                        </span>
                    </div>
                    <div class="domain">
                        <div class="select">
                            <label for="domain">Domain</label>
                            <select name="domain" onchange="checkUsername()">
                                @foreach($domains as $domain)
                                    <option value="{{ $domain }}"
                                    {{ old('domain') == $domain ? 'selected' : '' }}
                                    >
                                        {{ $domain }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </li>
            </ul>
            <ul class="list hide" id="resolved_username_block">
                <li>
                    <div>
                        <p class="center">Your account will be</p>
                        <p class="center" id="resolved_username"></p>
                    </div>
                </li>
            </ul>
            <ul class="list">
                <li>
                    <span class="primary icon gray">
                        <i class="material-symbols">password</i>
                    </span>
                    <div>
                        <label for="password">Password</label>
                        <input required="" placeholder="Your password" name="password" type="password" value="" id="password">
                    </div>
                </li>
                <li>
                    <span class="primary"></span>
                    <div>
                        <label for="password_confirmation">Confirm your password</label>
                        <input required="" placeholder="Confirm your password" name="password_confirmation" type="password" value="" id="password_confirmation">
                    </div>
                </li>
                <li>
                    <span class="primary icon gray">
                        <i class="material-symbols">email</i>
                    </span>
                    <div>
                        <label for="email">Email (optional)</label>
                        <input placeholder="username@server.com" name="email" type="text" id="email" value="{{ old('email') }}">
                        <span class="supporting"><i class="material-symbols">lightbulb</i> Set your email could allow you to recover your password. It can also be set or removed later.</span>
                    </div>
                </li>
            </ul>

            <ul class="list">
                <li>
                    <span class="primary icon gray">
                        <i class="material-symbols">contract</i>
                    </span>
                    <span class="control">
                        <div class="checkbox">
                            <input id="legals" name="legals" type="checkbox" value="agreed">
                            <label for="legals"></label>
                        </div>
                    </span>
                    <div>
                        <p class="line">Terms and Conditions</p>
                        <p>I agree that my IP and detected location will be logged during the registration process.</p>
                        <p>I agree with the <a href="{{ route('legals') }}" target="_blank">Terms and Conditions</a></p>
                    </div>
                </li>

                <li>
                    <span class="primary icon gray">
                        <i class="material-symbols">robot_2</i>
                    </span>
                    <div>
                        <br />
                        {!! HCaptcha::renderJs() !!}
                        {!! HCaptcha::display() !!}
                    </div>
                </li>

                <li>
                    <div>
                        <p>
                            <input class="button color oppose" type="submit" value="Create my account">
                        </p>
                    </div>
                </li>
            </ul>

        </form>
    @endif
</div>

@endsection
